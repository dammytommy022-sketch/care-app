import { Navigate } from "react-router-dom";
import { useAuth } from "@/auth/AuthContext";
import { hasRole } from "@/auth/permissions";

export default function ProtectedRoute({
  children,
  allowedRoles,
}: {
  children: JSX.Element;
  allowedRoles: ("admin" | "manager" | "worker")[];
}) {
  const { user, loading } = useAuth();

  if (loading) return null;

  if (!user) return <Navigate to="/" replace />;

  if (!hasRole(user.role, allowedRoles)) {
    return <Navigate to="/unauthorized" replace />;
  }

  return children;
}
