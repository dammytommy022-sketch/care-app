import { apiClient } from "@/api/authClient";

export const createResident = async (payload: any) => {
  const { data } = await apiClient.post("/residents", payload);
  return data;
};
