import { Navigate, Outlet } from "react-router-dom";
import { useQuery } from "@tanstack/react-query";
import { authClient } from "@/api/authClient";

export default function RequireAuth() {
  const { data: user, isLoading } = useQuery({
    queryKey: ["me"],
    queryFn: authClient.me,
  });

  if (isLoading) return null;

  if (!user) {
    return <Navigate to="/" replace />;
  }

  return <Outlet />;
}
