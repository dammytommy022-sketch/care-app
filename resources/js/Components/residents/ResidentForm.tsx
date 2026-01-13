import React, { useState } from "react";
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@/Components/ui/card";
import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { Textarea } from "@/Components/ui/textarea";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/Components/ui/select";
import { Badge } from "@/Components/ui/badge";
import { Plus, X, Loader2 } from "lucide-react";

/* ---------------- TYPES ---------------- */
type ResidentFormProps = {
  resident?: any;
  isLoading?: boolean;
  onSubmit: (payload: any) => void;
  onCancel: () => void;
};

/* ---------------- COMPONENT ---------------- */
export default function ResidentForm({
  resident,
  onSubmit,
  onCancel,
  isLoading = false,
}: ResidentFormProps) {
  /* ---------------- FORM STATE (FLAT) ---------------- */
  const [formData, setFormData] = useState({
    first_name: resident?.basic_info?.first_name || "",
    last_name: resident?.basic_info?.last_name || "",
    date_of_birth: resident?.basic_info?.date_of_birth || "",
    status: resident?.basic_info?.status || "active",

    room_number: resident?.placement_info?.room_number || "",
    admission_date: resident?.placement_info?.admission_date || "",

    emergency_contact_name: resident?.guardian_info?.name || "",
    emergency_contact_phone: resident?.guardian_info?.phone || "",
    emergency_contact_relationship:
      resident?.guardian_info?.relationship || "",

    mobility_level: resident?.medical_info?.mobility_level || "independent",
    medical_conditions: resident?.medical_info?.medical_conditions || [],
    allergies: resident?.medical_info?.allergies || [],
    dietary_requirements:
      resident?.medical_info?.dietary_requirements || "",
    notes: resident?.medical_info?.notes || "",
  });

  const [newCondition, setNewCondition] = useState("");
  const [newAllergy, setNewAllergy] = useState("");

  /* ---------------- HELPERS ---------------- */
  const update = (field: string, value: any) =>
    setFormData((prev) => ({ ...prev, [field]: value }));

  const addItem = (
    key: "medical_conditions" | "allergies",
    value: string,
    clear: () => void
  ) => {
    if (!value.trim()) return;
    update(key, [...formData[key], value.trim()]);
    clear();
  };

  const removeItem = (
    key: "medical_conditions" | "allergies",
    index: number
  ) => {
    update(
      key,
      formData[key].filter((_: any, i: number) => i !== index)
    );
  };

  /* ---------------- SUBMIT (JSON TRANSFORM) ---------------- */
  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();

    const payload = {
      basic_info: {
        first_name: formData.first_name,
        last_name: formData.last_name,
        date_of_birth: formData.date_of_birth || null,
        status: formData.status,
      },

      placement_info: {
        room_number: formData.room_number || null,
        admission_date: formData.admission_date || null,
      },

      guardian_info: {
        name: formData.emergency_contact_name || null,
        phone: formData.emergency_contact_phone || null,
        relationship: formData.emergency_contact_relationship || null,
      },

      medical_info: {
        mobility_level: formData.mobility_level,
        medical_conditions: formData.medical_conditions,
        allergies: formData.allergies,
        dietary_requirements: formData.dietary_requirements || null,
        notes: formData.notes || null,
      },
    };

    onSubmit(payload);
  };

  /* ---------------- UI ---------------- */
  return (
    <form onSubmit={handleSubmit} className="space-y-6">
      {/* PERSONAL INFO */}
      <Card>
        <CardHeader>
          <CardTitle>Personal Information</CardTitle>
        </CardHeader>
        <CardContent className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <Label>First Name *</Label>
            <Input
              value={formData.first_name}
              onChange={(e) => update("first_name", e.target.value)}
              required
            />
          </div>

          <div>
            <Label>Last Name *</Label>
            <Input
              value={formData.last_name}
              onChange={(e) => update("last_name", e.target.value)}
              required
            />
          </div>

          <div>
            <Label>Date of Birth</Label>
            <Input
              type="date"
              value={formData.date_of_birth}
              onChange={(e) => update("date_of_birth", e.target.value)}
            />
          </div>

          <div>
            <Label>Status</Label>
            <Select
              value={formData.status}
              onValueChange={(v) => update("status", v)}
            >
              <SelectTrigger>
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="active">Active</SelectItem>
                <SelectItem value="hospital">In Hospital</SelectItem>
                <SelectItem value="discharged">Discharged</SelectItem>
                <SelectItem value="deceased">Deceased</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </CardContent>
      </Card>

      {/* PLACEMENT */}
      <Card>
        <CardHeader>
          <CardTitle>Placement</CardTitle>
        </CardHeader>
        <CardContent className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <Label>Room Number</Label>
            <Input
              value={formData.room_number}
              onChange={(e) => update("room_number", e.target.value)}
            />
          </div>

          <div>
            <Label>Admission Date</Label>
            <Input
              type="date"
              value={formData.admission_date}
              onChange={(e) => update("admission_date", e.target.value)}
            />
          </div>
        </CardContent>
      </Card>

      {/* EMERGENCY CONTACT */}
      <Card>
        <CardHeader>
          <CardTitle>Emergency Contact</CardTitle>
        </CardHeader>
        <CardContent className="grid grid-cols-1 md:grid-cols-3 gap-4">
          <Input
            placeholder="Name"
            value={formData.emergency_contact_name}
            onChange={(e) =>
              update("emergency_contact_name", e.target.value)
            }
          />
          <Input
            placeholder="Phone"
            value={formData.emergency_contact_phone}
            onChange={(e) =>
              update("emergency_contact_phone", e.target.value)
            }
          />
          <Input
            placeholder="Relationship"
            value={formData.emergency_contact_relationship}
            onChange={(e) =>
              update("emergency_contact_relationship", e.target.value)
            }
          />
        </CardContent>
      </Card>

      {/* MEDICAL */}
      <Card>
        <CardHeader>
          <CardTitle>Medical Information</CardTitle>
        </CardHeader>
        <CardContent className="space-y-4">
          {/* CONDITIONS */}
          <div>
            <Label>Medical Conditions</Label>
            <div className="flex gap-2">
              <Input
                value={newCondition}
                onChange={(e) => setNewCondition(e.target.value)}
              />
              <Button
                type="button"
                variant="outline"
                onClick={() =>
                  addItem("medical_conditions", newCondition, () =>
                    setNewCondition("")
                  )
                }
              >
                <Plus className="h-4 w-4" />
              </Button>
            </div>

            <div className="flex flex-wrap gap-2 mt-2">
              {formData.medical_conditions.map((c: string, i: number) => (
                <Badge key={i} variant="secondary">
                  {c}
                  <button
                    type="button"
                    onClick={() =>
                      removeItem("medical_conditions", i)
                    }
                    className="ml-1"
                  >
                    <X className="h-3 w-3" />
                  </button>
                </Badge>
              ))}
            </div>
          </div>

          {/* ALLERGIES */}
          <div>
            <Label>Allergies</Label>
            <div className="flex gap-2">
              <Input
                value={newAllergy}
                onChange={(e) => setNewAllergy(e.target.value)}
              />
              <Button
                type="button"
                variant="outline"
                onClick={() =>
                  addItem("allergies", newAllergy, () =>
                    setNewAllergy("")
                  )
                }
              >
                <Plus className="h-4 w-4" />
              </Button>
            </div>

            <div className="flex flex-wrap gap-2 mt-2">
              {formData.allergies.map((a: string, i: number) => (
                <Badge key={i} variant="secondary">
                  {a}
                  <button
                    type="button"
                    onClick={() => removeItem("allergies", i)}
                    className="ml-1"
                  >
                    <X className="h-3 w-3" />
                  </button>
                </Badge>
              ))}
            </div>
          </div>

          <Textarea
            placeholder="Dietary requirements"
            value={formData.dietary_requirements}
            onChange={(e) =>
              update("dietary_requirements", e.target.value)
            }
          />

          <Textarea
            placeholder="Additional notes"
            value={formData.notes}
            onChange={(e) => update("notes", e.target.value)}
          />
        </CardContent>
      </Card>

      {/* ACTIONS */}
      <div className="flex justify-end gap-3">
        <Button type="button" variant="outline" onClick={onCancel}>
          Cancel
        </Button>
        <Button type="submit" disabled={isLoading}>
          {isLoading && (
            <Loader2 className="h-4 w-4 mr-2 animate-spin" />
          )}
          {resident ? "Update Resident" : "Add Resident"}
        </Button>
      </div>
    </form>
  );
}
