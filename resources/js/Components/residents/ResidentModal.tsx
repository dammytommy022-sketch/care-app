import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
} from "@/Components/ui/dialog";
import ResidentForm from "@/Components/residents/ResidentForm"
import { useCreateResident } from "@/api/useCreateResident";
import { toast } from "sonner";

type Props = {
  open: boolean;
  onClose: () => void;
};


export default function AddResidentModal({ open, onClose }: Props) {
  const createResident = useCreateResident(() => {
    toast.success("Resident added successfully");
    onClose(); // ✅ auto-close
  });

  return (
    <Dialog open={open} onOpenChange={onClose}>
      <DialogContent className="max-w-4xl max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>Add Resident</DialogTitle>
        </DialogHeader>

        <ResidentForm
          onSubmit={(payload) => createResident.mutate(payload)}
          onCancel={onClose}
          isLoading={createResident.isPending}
        />

        {createResident.isError && (
          <p className="text-sm text-red-500 mt-2">
            Failed to add resident. Please try again.
          </p>
        )}
      </DialogContent>
    </Dialog>
  );
}
