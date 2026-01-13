import { useQuery } from "@tanstack/react-query";
import { authClient } from "@/api/authClient";

export function useAuth() {
  const {
    data: user,
    isLoading,
  } = useQuery({
    queryKey: ["auth-user"],
    queryFn: authClient.me,
  });

  return { 
    user,
    isLoading,
    isAuthenticated: !!user,
    role: user?.role ?? null,
  };
}
