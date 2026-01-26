import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
} from "@/Components/ui/dialog";
import { Button } from "@/Components/ui/button";
import { Textarea } from "@/Components/ui/textarea";
import { Input } from "@/Components/ui/input";
import { useForm } from "react-hook-form";
import { useMutation, useQueryClient } from "@tanstack/react-query";
import { authClient } from "@/api/authClient";

interface Props {
  open: boolean;
  onClose: () => void;
  residentId: number;
  taskId?: number;
}

export default function QuickCareLogModal({
  open,
  onClose,
  residentId,
  taskId,
}: Props) {
  const queryClient = useQueryClient();

  const { register, handleSubmit, reset } = useForm();

  const mutation = useMutation({
    mutationFn: async (payload: any) => {
      await authClient.post("/worker/care-logs", payload);
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ["worker-tasks"] });
      queryClient.invalidateQueries({ queryKey: ["worker-logs"] });
      reset();
      onClose();
    },
  });

  const onSubmit = (data: any) => {
    mutation.mutate({
      resident_id: residentId,
      task_id: taskId,
      note: data.note,
      mood: data.mood,
    });
  };

  return (
    <Dialog open={open} onOpenChange={onClose}>
      <DialogContent>
        <DialogHeader>
          <DialogTitle>Quick Care Log</DialogTitle>
        </DialogHeader>

        <form onSubmit={handleSubmit(onSubmit)} className="space-y-4">
          <Textarea
            placeholder="What care was provided?"
            {...register("note", { required: true })}
          />

          <Input
            placeholder="Mood / Outcome (optional)"
            {...register("mood")}
          />

          <div className="flex justify-end gap-2">
            <Button
              type="button"
              variant="outline"
              onClick={onClose}
            >
              Cancel
            </Button>
            <Button type="submit" disabled={mutation.isPending}>
              Save Log
            </Button>
          </div>
        </form>
      </DialogContent>
    </Dialog>
  );
}
