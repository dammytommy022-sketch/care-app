import { useQuery } from "@tanstack/react-query";
import { apiClient } from "@/api/authClient";

export function useResidents(search: string) {
  return useQuery({
    queryKey: ["residents", search],
    queryFn: async () => {
      const { data } = await apiClient.get("/residents", {
        params: { search },
      });
      return data;
    },
    keepPreviousData: true,
  });
}
