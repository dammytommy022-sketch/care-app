import { Navigate, Outlet } from "react-router-dom";
import { useQuery } from "@tanstack/react-query";
import { authClient, Role } from "@/api/authClient";

export default function RequireRole({ role }: { role: Role }) {
  const { data: user, isLoading } = useQuery({
    queryKey: ["me"],
    queryFn: authClient.me,
  });

  if (isLoading) return null;

  if (!user) {
    return <Navigate to="/" replace />;
  }

  if (user.role !== role) {
    return <Navigate to="/unauthorized" replace />;
  }

  return <Outlet />;
}
