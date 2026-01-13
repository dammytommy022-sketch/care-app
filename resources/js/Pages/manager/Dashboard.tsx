import React from "react";
import { Link } from "react-router-dom";
import {
  Users,
  FileText,
  ClipboardList,
  AlertCircle,
  Plus,
  ChevronRight,
  Calendar,
  Clock,
  Activity,
} from "lucide-react";
import { format, isToday, isPast } from "date-fns";

import { useAuth } from "@/auth/AuthContext";
import { useQuery } from "@tanstack/react-query";
import { apiClient } from "@/api/authClient";

import { Button } from "@/Components/ui/button";
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";
import { Badge } from "@/Components/ui/badge";
import StatCard from "@/Components/dashboard/StatCard";

/* ---------------- COMPONENT ---------------- */

export default function ManagerDashboard() {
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


const { data: logs = [] } = useQuery({
  queryKey: ["logs"],
  queryFn: () => apiClient.get("/care-logs?limit=10").then(r => r.data),
});

/* ---------------- DERIVED ---------------- */

const stats = {
  activeResidents: residents.length,
  activeCarePlans: carePlans.filter((p:any) => p.status === "active").length,
  pendingTasks: tasks.filter((t:any) => t.status === "pending").length,
  overdueTasks: tasks.filter(
    (t:any) =>
      t.status === "pending" &&
      t.due_date &&
      isPast(new Date(t.due_date))
  ).length,
};

const todayTasks = tasks.filter(
  (t:any) =>
    t.status === "pending" &&
    t.due_date &&
    isToday(new Date(t.due_date))
);

const reviewPlans = carePlans.filter(
  (p:any) =>
    p.review_date &&
    isPast(new Date(p.review_date))
);



  /* ---------------- RENDER ---------------- */

  return (
    <div className="min-h-screen bg-slate-50">
      <div className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        {/* Header */}
        <div className="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h1 className="text-2xl font-bold text-slate-900">
              Manager Dashboard
            </h1>
            <p className="text-sm text-slate-500">
              Welcome, {user?.name || "Manager"}
            </p>
          </div>

          <Link to="/manager/residents/create">
            <Button>
              <Plus className="mr-2 h-4 w-4" />
              Add Resident
            </Button>
          </Link>
        </div>

        {/* Stats */}
        <div className="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
          <StatCard title="Active Residents" value={stats.activeResidents} icon={Users} />
          <StatCard title="Active Care Plans" value={stats.activeCarePlans} icon={FileText} />
          <StatCard title="Pending Tasks" value={stats.pendingTasks} icon={ClipboardList} />
          <StatCard title="Overdue Tasks" value={stats.overdueTasks} icon={AlertCircle} />
        </div>

        <div className="grid grid-cols-1 gap-6 lg:grid-cols-2">
          {/* Today Tasks */}
          <Card>
            <CardHeader className="flex justify-between">
              <CardTitle className="flex items-center gap-2 text-base">
                <Calendar className="h-5 w-5 text-slate-400" />
                Today’s Tasks
              </CardTitle>
              <Link to="/manager/tasks">
                <Button variant="ghost" size="sm">
                  View all <ChevronRight className="ml-1 h-4 w-4" />
                </Button>
              </Link>
            </CardHeader>

            <CardContent>
              {todayTasks.length === 0 ? (
                <EmptyState text="No tasks scheduled for today" />
              ) : (
                <div className="space-y-3">
                  {todayTasks.map((task: any) => (
                    <div key={task.id} className="flex justify-between rounded-lg bg-slate-100 p-3">
                      <div>
                        <p className="text-sm font-medium">{task.title}</p>
                        <p className="flex items-center gap-1 text-xs text-slate-500">
                          <Clock className="h-3 w-3" />
                          {task.due_time || "—"}
                        </p>
                      </div>
                      <Badge variant="outline">{task.priority || "normal"}</Badge>
                    </div>
                  ))}
                </div>
              )}
            </CardContent>
          </Card>

          {/* Plans Review */}
          <Card>
            <CardHeader>
              <CardTitle className="flex items-center gap-2 text-base">
                <AlertCircle className="h-5 w-5 text-amber-500" />
                Plans Needing Review
              </CardTitle>
            </CardHeader>

            <CardContent>
              {reviewPlans.length === 0 ? (
                <EmptyState text="All care plans are up to date" />
              ) : (
                <div className="space-y-3">
                  {reviewPlans.map((plan: any) => (
                    <div key={plan.id} className="rounded-lg bg-amber-50 p-3">
                      <p className="text-sm font-medium">{plan.title}</p>
                      <p className="text-xs text-slate-600">
                        {plan.resident_name || "Resident"}
                      </p>
                    </div>
                  ))}
                </div>
              )}
            </CardContent>
          </Card>

          {/* Recent Logs */}
          <Card className="lg:col-span-2">
            <CardHeader>
              <CardTitle className="flex items-center gap-2 text-base">
                <Activity className="h-5 w-5 text-slate-400" />
                Recent Care Logs
              </CardTitle>
            </CardHeader>

            <CardContent>
              {logs.length === 0 ? (
                <EmptyState text="No care logs recorded yet" />
              ) : (
                <div className="space-y-3">
                  {logs.map((log: any) => (
                    <div key={log.id} className="rounded-lg bg-slate-100 p-3">
                      <div className="flex justify-between">
                        <p className="text-sm font-medium">
                          {log.resident_name || "Resident"}
                        </p>
                        <span className="text-xs text-slate-500">
                          {format(new Date(log.created_at), "MMM d, h:mm a")}
                        </span>
                      </div>
                      <p className="mt-1 text-sm text-slate-600">
                        {log.description}
                      </p>
                    </div>
                  ))}
                </div>
              )}
            </CardContent>
          </Card>

          <Card>
            <CardHeader>
              <CardTitle>Task Oversight</CardTitle>
            </CardHeader>

            <CardContent>
              <table className="w-full text-sm">
                <thead>
                  <tr className="text-left border-b">
                    <th>Task</th>
                    <th>Resident</th>
                    <th>Worker</th>
                    <th>Status</th>
                    <th>Due</th>
                  </tr>
                </thead>

                <tbody>
                  {tasks.map((task) => (
                    <tr key={task.id} className="border-b">
                      <td>{task.title}</td>
                      <td>{task.resident}</td>
                      <td>{task.assigned_to ?? "Unassigned"}</td>
                      <td>
                        <Badge
                          variant={task.status === "completed" ? "success" : "warning"}
                        >
                          {task.status}
                        </Badge>
                      </td>
                      <td>{task.due_date}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </CardContent>
          </Card>

        </div>
      </div>
    </div>
  );
}

/* ---------------- EMPTY STATE ---------------- */

function EmptyState({ text }: { text: string }) {
  return (
    <div className="py-8 text-center text-slate-500">
      <p className="text-sm">{text}</p>
    </div>
  );
}
