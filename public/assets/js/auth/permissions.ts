import { Role } from "@/auth/AuthContext";

export const roleHierarchy: Record<Role, Role[]> = {
  admin: ["admin", "manager", "worker"],
  manager: ["manager", "worker"],
  worker: ["worker"],
};

export function hasRole(userRole: Role, allowed: Role[]) {
  return allowed.some(role =>
    roleHierarchy[userRole].includes(role)
  );
}
