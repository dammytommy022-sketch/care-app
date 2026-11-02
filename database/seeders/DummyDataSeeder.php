<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Resident;
use App\Models\StaffAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Replaces every user and resident with dummy data.
 *
 * Existing rows are updated rather than deleted, so tasks, care plans, care
 * logs and activities stay linked. Safe to re-run: rooms and other random
 * values are simply re-rolled.
 *
 * php artisan db:seed --class=DummyDataSeeder
 */
class DummyDataSeeder extends Seeder
{
    private const PASSWORD = 'password';

    private const RESIDENT_COUNT = 10;

    // role => name prefix, email prefix, how many, profile position, departments
    private const STAFF = [
        'admin'       => ['Admin', 'admin', 3, 'admin_staff', ['administration']],
        'manager'     => ['Manager', 'manager', 3, 'manager', ['nursing', 'care', 'therapy']],
        'team_leader' => ['Team_Leader', 'team_leader', 3, 'team_leader', ['nursing', 'care', 'therapy']],
        'worker'      => ['Support', 'support', 5, 'support_worker', ['care', 'nursing', 'therapy', 'maintenance']],
    ];

    // role => option from the Role in Building list on the buildings page
    private const BUILDING_ROLES = [
        'admin'       => 'Building Manager',
        'manager'     => 'Building Manager',
        'team_leader' => 'Team Leader',
        'worker'      => 'Support Worker',
    ];

    private const SHIFTS = [
        'day'   => ['09:00', '21:00'],
        'night' => ['21:00', '09:00'],
    ];

    public function run(): void
    {
        if (! App::isLocal()) {
            throw new RuntimeException('DummyDataSeeder overwrites all user credentials and only runs in the local environment.');
        }

        DB::transaction(function () {
            $this->seedStaff();
            $buildings = $this->seedBuildings();
            $this->seedResidents($buildings);
            $this->seedStaffAssignments($buildings);
            $this->renameStaffInLinkedRecords();

            // Tokens issued to the previous owners of these accounts must not keep working
            DB::table('personal_access_tokens')->delete();
        });
    }

    private function seedStaff(): void
    {
        foreach (self::STAFF as $role => [$name, $emailPrefix, $count, $position, $departments]) {
            $existing = User::where('role', $role)->orderBy('id')->get()->values();

            for ($n = 1; $n <= $count; $n++) {
                $shift = array_rand(self::SHIFTS);

                $user = $existing[$n - 1] ?? new User();
                $user->fill([
                    'name'     => "{$name} {$n}",
                    'email'    => "{$emailPrefix}{$n}@careapp.com",
                    'password' => self::PASSWORD,
                    'role'     => $role,
                    'profile'  => [
                        'phone'              => $this->dummyPhone(),
                        'position'           => $position,
                        'department'         => Arr::random($departments),
                        'shift'              => $shift,
                        'shift_start_time'   => self::SHIFTS[$shift][0],
                        'shift_end_time'     => self::SHIFTS[$shift][1],
                        'start_date'         => fake()->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d'),
                        'bypass_shift_check' => false,
                    ],
                ])->save();
            }
        }
    }

    /**
     * @return array<int, Building>
     */
    private function seedBuildings(): array
    {
        $buildings = [
            ['code' => 'BA', 'name' => 'Building A', 'description' => 'Best Building', 'address' => 'First Building', 'notes' => 'Keep the environment tidy.'],
            ['code' => 'BB', 'name' => 'Building B', 'description' => 'Decent Building', 'address' => 'Second Building', 'notes' => 'Visitors must sign in at reception.'],
        ];

        return array_map(function (array $attributes) {
            $building = Building::firstOrCreate(
                ['code' => $attributes['code']],
                $attributes + ['capacity' => 30]
            );

            $building->notes ??= $attributes['notes'];
            $building->save();

            return $building;
        }, $buildings);
    }

    /**
     * @param  array<int, Building>  $buildings
     */
    private function seedResidents(array $buildings): void
    {
        $existing = Resident::orderBy('id')->get()->values();

        // Split residents evenly between buildings, in random order
        $placements = collect(range(1, self::RESIDENT_COUNT))->shuffle()->values();
        $perBuilding = (int) ceil(self::RESIDENT_COUNT / count($buildings));
        $placementByResident = [];

        foreach ($placements->chunk($perBuilding)->values() as $index => $numbers) {
            $building = $buildings[$index];
            $rooms = collect(range(1, $building->capacity))->shuffle()->take($numbers->count())->values();

            foreach ($numbers->values() as $i => $number) {
                $placementByResident[$number] = [$building, (string) $rooms[$i]];
            }
        }

        for ($n = 1; $n <= self::RESIDENT_COUNT; $n++) {
            [$building, $room] = $placementByResident[$n];

            $resident = $existing[$n - 1] ?? new Resident();
            $resident->fill(array_merge(
                $this->residentAttributes($n, $room),
                ['building_id' => $building->id]
            ))->save();
        }
    }

    private function residentAttributes(int $n, string $room): array
    {
        // In Hospital is the only non-active status used: discharged and
        // deceased residents would not be useful as day-to-day test data.
        $status = Arr::random(['active', 'active', 'active', 'hospital']);

        return [
            'resident_id' => 'RHCA' . str_pad($n, 3, '0', STR_PAD_LEFT),
            'basic_info' => [
                'first_name'    => 'Resident',
                'last_name'     => (string) $n,
                'full_name'     => "Resident {$n}",
                'date_of_birth' => fake()->dateTimeBetween('-75 years', '-20 years')->format('Y-m-d'),
                'status'        => $status,
            ],
            'guardian_info' => [
                'name'         => fake()->name(),
                'phone'        => $this->dummyPhone(),
                'relationship' => Arr::random(['Mother', 'Father', 'Sister', 'Brother', 'Son', 'Daughter', 'Legal Guardian']),
            ],
            'placement_info' => [
                'room_number'    => $room,
                'admission_date' => fake()->dateTimeBetween('-3 years', '-1 week')->format('Y-m-d'),
                'status'         => $status,
            ],
            'medical_info' => [
                'mobility_level'       => Arr::random(['independent', 'needs_assistance', 'wheelchair']),
                // The views json_decode these two, so they are stored as JSON strings
                'medical_conditions'   => json_encode($this->pick(['Asthma', 'Type 2 Diabetes', 'Epilepsy', 'Hypertension', 'Arthritis', 'Dementia'], 1, 3)),
                'allergies'            => json_encode($this->pick(['Penicillin', 'Peanuts', 'Latex', 'Shellfish', 'Lactose', 'Pollen'], 0, 2)),
                'dietary_requirements' => Arr::random(['Soft foods', 'Low sugar', 'Low sodium', 'Vegetarian', 'No special requirements']),
                'notes'                => Arr::random(['Prefers a quiet environment.', 'Enjoys group activities.', 'Needs reminders for medication.', 'Likes a morning walk in the garden.']),
            ],
            'education_info' => [
                'highest_level' => Arr::random(['Primary', 'Secondary', 'College', 'University']),
                'needs_support' => (bool) random_int(0, 1),
                'notes'         => Arr::random(['Enjoys reading sessions.', 'Attends weekly skills workshops.', 'Interested in computer classes.']),
            ],
            'behaviour_info' => [
                'risk_level' => Arr::random(['low', 'medium', 'high']),
                'triggers'   => $this->pick(['Loud noises', 'Crowded rooms', 'Changes in routine', 'Being rushed'], 1, 2),
                'strategies' => Arr::random(['Offer quiet time', 'Calm verbal reassurance', 'Keep to a consistent routine']),
            ],
            'social_family_info' => [
                'marital_status'  => Arr::random(['Single', 'Married', 'Widowed', 'Divorced']),
                'family_contact'  => Arr::random(['Weekly', 'Monthly', 'Occasional']),
                'interests'       => $this->pick(['Music', 'Gardening', 'Board games', 'Painting', 'Television', 'Walking'], 1, 3),
            ],
            'legal_safeguarding_info' => [
                'has_power_of_attorney' => (bool) random_int(0, 1),
                'dnacpr_in_place'       => (bool) random_int(0, 1),
                'safeguarding_concerns' => 'None recorded',
            ],
            'daily_living_info' => [
                'personal_care'  => Arr::random(['Independent', 'Prompting', 'Full assistance']),
                'meal_support'   => Arr::random(['Independent', 'Prompting', 'Full assistance']),
                'sleep_routine'  => Arr::random(['Early riser', 'Regular', 'Restless at night']),
            ],
            'documents' => $this->createDummyDocuments($n),
        ];
    }

    /**
     * @return array<int, string> paths on the default storage disk
     */
    private function createDummyDocuments(int $n): array
    {
        return array_map(function (string $title) use ($n) {
            $path = "documents/resident-{$n}/{$title}.txt";
            Storage::put($path, "Dummy {$title} for Resident {$n}. Test data only.\n");

            return $path;
        }, ['care-agreement', 'medical-summary']);
    }

    /**
     * Every staff member gets one building, with each role spread across buildings.
     *
     * @param  array<int, Building>  $buildings
     */
    private function seedStaffAssignments(array $buildings): void
    {
        StaffAssignment::query()->delete();

        foreach (array_keys(self::STAFF) as $role) {
            User::where('role', $role)->orderBy('id')->get()->values()->each(
                function (User $user, int $index) use ($buildings, $role) {
                    StaffAssignment::create([
                        'building_id'      => $buildings[$index % count($buildings)]->id,
                        'user_id'          => $user->id,
                        'role_in_building' => self::BUILDING_ROLES[$role],
                        'is_active'        => true,
                        'shift_info'       => [
                            'shift'      => $user->profile['shift'],
                            'start_time' => $user->profile['shift_start_time'],
                            'end_time'   => $user->profile['shift_end_time'],
                        ],
                    ]);
                }
            );
        }
    }

    /**
     * Staff names and rooms are also saved as plain text on older records.
     */
    private function renameStaffInLinkedRecords(): void
    {
        $names = User::pluck('name', 'id');
        $rooms = Resident::all()->mapWithKeys(fn (Resident $resident) => [
            $resident->id => $resident->placement_info['room_number'] ?? null,
        ]);

        foreach (DB::table('tasks')->get() as $task) {
            $meta = json_decode($task->meta_info ?? '[]', true) ?: [];
            $name = $names[$task->assigned_to] ?? null;

            foreach (['created_by', 'completed_by'] as $key) {
                if (isset($meta[$key])) {
                    $meta[$key] = $name;
                }
            }

            DB::table('tasks')->where('id', $task->id)->update(['meta_info' => json_encode($meta)]);
        }

        foreach (DB::table('care_logs')->get() as $log) {
            $meta = json_decode($log->meta_info ?? '[]', true) ?: [];
            $meta['staff_name'] = $names[$log->created_by] ?? null;
            $meta['location'] = 'Room ' . ($rooms[$log->resident_id] ?? '');

            DB::table('care_logs')->where('id', $log->id)->update(['meta_info' => json_encode($meta)]);
        }

        // Activities have no link to a user, so they go to the first admin
        DB::table('activities')->update(['staff_name' => 'Admin 1']);
    }

    private function pick(array $options, int $min, int $max): array
    {
        return Arr::random($options, random_int($min, $max));
    }

    /**
     * 07700 900xxx is reserved by Ofcom for fictional use, so it reaches nobody.
     */
    private function dummyPhone(): string
    {
        return sprintf('07700 900%03d', random_int(0, 999));
    }
}
