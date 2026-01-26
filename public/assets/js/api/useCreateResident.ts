import { useMutation, useQueryClient } from "@tanstack/react-query";
import { apiClient } from "@/api/authClient";

export function useCreateResident(onSuccess?: () => void) {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: async (payload: any) => {
      const { data } = await apiClient.post("/residents", payload);
      return data;
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ["residents"] });
      onSuccess?.();
    },
  });
}
