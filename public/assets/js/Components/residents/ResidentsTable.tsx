import { Input } from "@/Components/ui/input";
import { Badge } from "@/Components/ui/badge";
import { useResidents } from "@/api/useResidents";
import { useState } from "react";

export default function ResidentTable() {
  const [search, setSearch] = useState("");
  const { data, isLoading } = useResidents(search);

  if (isLoading) return <p>Loading residents...</p>;

  return (
    <div className="space-y-4">
      <Input
        placeholder="Search name or room..."
        value={search}
        onChange={(e) => setSearch(e.target.value)}
        className="max-w-sm"
      />

      <div className="overflow-x-auto bg-white rounded-lg border">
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
            {data?.data.map((resident: any) => (
              <tr key={resident.id} className="border-t">
                <td className="p-3 font-medium">
                  {resident.basic_info.first_name}{" "}
                  {resident.basic_info.last_name}
                </td>
                <td className="p-3 text-center">
                  {resident.placement_info?.room_number ?? "-"}
                </td>
                <td className="p-3 text-center">
                  <Badge>{resident.placement_info?.status}</Badge>
                </td>
                <td className="p-3 text-center">
                  {resident.medical_info?.mobility_level}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
