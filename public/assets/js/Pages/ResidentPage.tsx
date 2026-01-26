import { useState } from "react";
import { useQuery } from "@tanstack/react-query";
import { apiClient } from "@/api/authClient";

import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/Components/ui/select";

import ResidentModal from "@/Components/residents/ResidentModal";

export default function ResidentsPage() {
  const [open, setOpen] = useState(false);
  const [search, setSearch] = useState("");
  const [status, setStatus] = useState("all");
  const [mobility, setMobility] = useState("all");

  const { data = [], isLoading } = useQuery({
    queryKey: ["residents"],
    queryFn: async () => {
      const res = await apiClient.get("/residents");
      return res.data.data ?? res.data;
    },
  });

  const filtered = data.filter((r: any) => {
    const name =
      `${r.basic_info?.first_name ?? ""} ${r.basic_info?.last_name ?? ""}`.toLowerCase();

    const matchesSearch =
      name.includes(search.toLowerCase()) ||
      r.placement_info?.room_number?.toLowerCase()?.includes(search.toLowerCase());

    const matchesStatus =
      status === "all" || r.placement_info?.status === status;

    const matchesMobility =
      mobility === "all" || r.medical_info?.mobility_level === mobility;

    return matchesSearch && matchesStatus && matchesMobility;
  });

  return (
    <div className="min-h-screen bg-slate-50">
        <div className="max-w-6xl mx-auto px-4 py-8 space-y-6">

            {/* HEADER */}
            <div className="flex justify-between items-center">
                <div>
                <h1 className="text-3xl font-bold">Residents</h1>
                <p className="text-slate-500 text-sm">
                    {data.length} residents in your care home.
                </p>
                </div>

                <Button onClick={() => setOpen(true)}>
                Add Resident
                </Button>
            </div>

            {/* FILTER BAR */}
            <div className="bg-white border rounded-lg p-4 flex flex-col md:flex-row gap-4">
                <Input
                placeholder="Search by name or room…"
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                className="md:max-w-sm"
                />

                <Select value={status} onValueChange={setStatus}>
                <SelectTrigger className="w-[160px]">
                    <SelectValue placeholder="Status" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="all">All Status</SelectItem>
                    <SelectItem value="active">Active</SelectItem>
                    <SelectItem value="hospital">Hospital</SelectItem>
                    <SelectItem value="discharged">Discharged</SelectItem>
                </SelectContent>
                </Select>

                <Select value={mobility} onValueChange={setMobility}>
                <SelectTrigger className="w-[200px]">
                    <SelectValue placeholder="Mobility" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="all">All Mobility</SelectItem>
                    <SelectItem value="independent">Independent</SelectItem>
                    <SelectItem value="needs_assistance">Needs Assistance</SelectItem>
                    <SelectItem value="wheelchair">Wheelchair</SelectItem>
                    <SelectItem value="bedbound">Bedbound</SelectItem>
                </SelectContent>
                </Select>
            </div>

            {/* TABLE */}
            <div className="bg-white border rounded-lg overflow-x-auto">
                <table className="w-full text-sm">
                <thead className="bg-slate-50">
                    <tr>
                    <th className="p-3 text-left">Name</th>
                    <th className="p-3">Room</th>
                    <th className="p-3">Status</th>
                    <th className="p-3">Mobility</th>
                    </tr>
                </thead>

                <tbody>
                    {isLoading ? (
                    <tr>
                        <td colSpan={4} className="p-6 text-center text-slate-500">
                        Loading residents…
                        </td>
                    </tr>
                    ) : filtered.length === 0 ? (
                    <tr>
                        <td colSpan={4} className="p-6 text-center text-slate-500">
                        No residents found
                        </td>
                    </tr>
                    ) : (
                    filtered.map((r: any) => (
                        <tr key={r.id} className="border-t">
                        <td className="p-3 font-medium">
                            {r.basic_info?.first_name} {r.basic_info?.last_name}
                        </td>
                        <td className="p-3 text-center">
                            {r.placement_info?.room_number ?? "—"}
                        </td>
                        <td className="p-3 text-center">
                            {r.basic_info?.status ?? "—"}
                        </td>
                        <td className="p-3 text-center">
                            {r.medical_info?.mobility_level ?? "—"}
                        </td>
                        </tr>
                    ))
                    )}
                </tbody>
                </table>
            </div>

            {/* ADD MODAL */}
            <ResidentModal open={open} onClose={() => setOpen(false)} />
        </div>
    </div>
  );
}
