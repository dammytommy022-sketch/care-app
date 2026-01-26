import { Routes, Route } from "react-router-dom";

import Login from "@/auth/Login";
import Unauthorized from "@/Pages/Unauthorized";

import ProtectedRoute from "@/auth/ProtectedRoute";

import ManagerLayout from "@/Layouts/ManagerLayout";
import WorkerLayout from "@/Layouts/WorkerLayout";
import AdminLayout from "@/Layouts/AdminLayout";

import ManagerDashboard from "@/Pages/manager/Dashboard";
import WorkerDashboard from "@/Pages/worker/Dashboard";
import AdminDashboard from "@/Pages/admin/Dashboard";

import ResidentsPage from "@/Pages/ResidentPage";

export default function AppRoutes() {
  return (
    <Routes>
      {/* Public */}
      <Route path="/" element={<Login />} />
      <Route path="/unauthorized" element={<Unauthorized />} />

      {/* Manager */}
      <Route path="/manager" 
        element={
          <ProtectedRoute allowedRoles={["manager", "admin"]}>
            <ManagerLayout />
          </ProtectedRoute>
        }
      >
        <Route index element={<ManagerDashboard />} />
      </Route>
      <Route path="/manager/residents" 
        element={
          <ProtectedRoute allowedRoles={["manager", "admin"]}>
            <ManagerLayout />
          </ProtectedRoute>
        }
      >
        <Route index element={<ResidentsPage />} />
      </Route>

      {/* Worker */}
      <Route
        path="/worker"
        element={
          <ProtectedRoute allowedRoles={["worker", "manager", "admin"]}>
            <WorkerLayout />
          </ProtectedRoute>
        }
      >
        <Route index element={<WorkerDashboard />} />
      </Route>

      {/* Admin */}
      <Route path="/admin" element={
          <ProtectedRoute allowedRoles={["admin"]}>
            <AdminLayout />
          </ProtectedRoute>
        }
      >
        <Route index element={<AdminDashboard />} />
      </Route>
    </Routes>
  );
}
