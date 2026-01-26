import { useQuery } from "@tanstack/react-query";
import { apiClient } from "@/api/authClient";
import { useAuth } from "@/auth/AuthContext";

import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@/Components/ui/card";
import { Badge } from "@/Components/ui/badge";
import { Button } from "@/Components/ui/button";
import { format, isToday, isPast } from "date-fns";
import StatCard from "@/Components/dashboard/StatCard";


import {
  Users,
  FileText,
  ClipboardList,
  AlertCircle,
  Plus,
  ChevronRight,
  Calendar,
  Clock,
   Shield,
  UserPlus,
  Settings,
  Activity,
} from "lucide-react";

/* ---------------- MOCK ACTIVITY (OK FOR NOW) ---------------- */
const mockActivity = [
  {
    id: 1,
    action: "New worker account created",
    by: "Admin",
    time: "10 mins ago",
  },
  {
    id: 2,
    action: "Manager role updated",
    by: "Admin",
    time: "1 hour ago",
  },
];

export default function AdminDashboard() {
  /* ---------------- FETCH METRICS ---------------- */
  const { user } = useAuth();
  
  /* ---------------- FETCH ---------------- */
  
  const { data: residents = [] } = useQuery({
    queryKey: ["residents"],
    queryFn: () => apiClient.get("/residents").then(r => r.data),
  });
  
  const { data: carePlans = [] } = useQuery({
    queryKey: ["carePlans"],
    queryFn: () => apiClient.get("/care-plans").then(r => r.data),
  });
  
  const filters = { status: "pending" };
  
  const { data: tasks = [] } = useQuery({
    queryKey: ["manager-tasks", filters],
    queryFn: async () => {
      const { data } = await apiClient.get("/manager/tasks", {
        params: filters,
      });
      return data;
    },
  });

  const { data, isLoading, isError } = useQuery({
    queryKey: ["admin-metrics"],
    queryFn: async () => {
      const { data } = await apiClient.get("/admin/metrics");
      return data;
    },
    staleTime: 1000 * 60 * 5,
  });

  if (isLoading) {
    return (
      <div className="p-8 text-slate-500">
        Loading admin dashboard…
      </div>
    );
  }

  if (isError) {
    return (
      <div className="p-8 text-red-600">
        Failed to load admin metrics.
      </div>
    );
  }

  const stats = {
    activeResidents: residents.length,
    activeWorkers: residents.length,
    activeCarePlans: carePlans.filter((p:any) => p.status === "active").length,
    todayTasks: tasks.filter((t:any) => t.status === "pending").length,
    completedTasks: tasks.filter((t:any) => t.status === "completed").length,
    pendingTasks: tasks.filter((t:any) => t.status === "pending").length,
    overdueTasks: tasks.filter(
      (t:any) =>
        t.status === "pending" &&
        t.due_date &&
        isPast(new Date(t.due_date))
    ).length,
  };

  return (
    <div className="min-h-screen bg-slate-50">
      <div className="max-w-6xl mx-auto px-4 py-8 space-y-6">

        {/* HEADER */}
        <div>
          <h1 className="text-2xl font-bold text-slate-900">
            Admin Dashboard
          </h1>
          <p className="text-slate-500">
            System overview and administration
          </p>
        </div>


        {/* Stats */}
        <div className="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
          <StatCard title="Active Staff" value={stats.activeWorkers} icon={Shield} />
          <StatCard title="Active Residents" value={stats.activeResidents} icon={Users} />
          <StatCard title="Active Care Plans" value={stats.activeCarePlans} icon={FileText} />
        </div>
        <div className="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
          <StatCard title="Tasks Today" value={stats.todayTasks} icon={Activity} />
          <StatCard title="Completed Tasks" value={stats.completedTasks} icon={Activity} />
          <StatCard title="Pending Tasks" value={stats.pendingTasks} icon={ClipboardList} />
          <StatCard title="Overdue Tasks" value={stats.overdueTasks} icon={AlertCircle} />
        </div>
        {/* STATS */}

        
        

        {/* QUICK ACTIONS */}
        <Card>
          <CardHeader>
            <CardTitle>Quick Actions</CardTitle>
          </CardHeader>

          <CardContent className="flex flex-wrap gap-3">
            <Button>
              <UserPlus className="h-4 w-4 mr-2" />
              Add User
            </Button>

            <Button variant="outline">
              <Settings className="h-4 w-4 mr-2" />
              System Settings
            </Button>
          </CardContent>
        </Card>

        {/* RECENT ACTIVITY */}
        <Card>
          <CardHeader>
            <CardTitle className="flex items-center gap-2">
              <Activity className="h-5 w-5" />
              Recent Activity
            </CardTitle>
          </CardHeader>

          <CardContent className="space-y-3">
            {mockActivity.map((item) => (
              <div
                key={item.id}
                className="flex items-center justify-between p-3 bg-slate-50 rounded-lg"
              >
                <div>
                  <p className="font-medium text-slate-900">
                    {item.action}
                  </p>
                  <p className="text-sm text-slate-500">
                    By {item.by}
                  </p>
                </div>
                <Badge variant="outline">{item.time}</Badge>
              </div>
            ))}
          </CardContent>
        </Card>

      </div>
    </div>
  );
}

/* ---------------- SMALL STAT CARD ---------------- */

