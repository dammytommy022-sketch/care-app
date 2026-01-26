@extends('layouts.app')

@section('content')
<div class="max-w-xl space-y-6">

    <h1 class="text-xl font-semibold">
        Assign {{ $resident->basic_info['first_name'] }} {{ $resident->basic_info['last_name'] }}
    </h1>

    <form method="POST">
        @csrf

        <select name="worker_id" class="input w-full">
            @foreach ($workers as $worker)
                <option value="{{ $worker->id }}">
                    {{ $worker->name }}
                </option>
            @endforeach
        </select>

        <div class="flex justify-end mt-4">
            <button class="px-4 py-2 bg-slate-900 text-white rounded">
                Assign
            </button>
        </div>
    </form>

</div>
@endsection
