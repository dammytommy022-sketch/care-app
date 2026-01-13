import { Routes, Route, Navigate } from "react-router-dom";
import { useEffect, useState } from "react";
import { authClient } from "@/mock/authClient";

import Login from "@/auth/Login";
import ForgotPassword from "@/auth/ForgotPassword";

// layouts (later)
// import AdminLayout from "@/Layouts/AdminLayout";
// import ManagerLayout from "@/Layouts/ManagerLayout";
// import WorkerLayout from "@/Layouts/WorkerLayout";

type Role = "admin" | "manager" | "worker" | null;

export default function AppRoutes() {
  const [role, setRole] = useState<Role>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    authClient.me().then((user) => {
      setRole(user?.role ?? null);
      setLoading(false);
    });
  }, []);

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        Loading...
      </div>
    );
  }

  return (
    <Routes>
      {/* ✅ LOGIN AS HOME */}
      <Route path="/" element={<Login />} />
      <Route path="/login" element={<Login />} />

      <Route path="/forgot-password" element={<ForgotPassword />} />

      {/* future protected routes */}
      {/*
      <Route path="/manager/*" element={<ManagerLayout />} />
      <Route path="/worker/*" element={<WorkerLayout />} />
      <Route path="/admin/*" element={<AdminLayout />} />
      */}

      {/* fallback */}
      <Route path="*" element={<Navigate to="/" replace />} />
    </Routes>

  );
}
