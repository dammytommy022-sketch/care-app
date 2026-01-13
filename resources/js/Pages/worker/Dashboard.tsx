import { useState } from "react";

import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@/Components/ui/card";
import { Badge } from "@/Components/ui/badge";
import { Button } from "@/Components/ui/button";
import {
  ClipboardList,
  Clock,
  Users,
  CheckCircle,
} from "lucide-react";

import {
  useQuery,
  useMutation,
  useQueryClient,
} from "@tanstack/react-query";
import { isToday } from "date-fns";
import { apiClient } from "@/api/authClient";

import QuickCareLogModal from "@/Components/care/QuickCareLogModal";
import { persistQueryClient } from "@tanstack/react-query-persist-client";
import { createSyncStoragePersister } from "@tanstack/query-sync-storage-persister";




export default function WorkerDashboard() {
  const queryClient = useQueryClient();
  const [logTask, setLogTask] = useState<any | null>(null);

  const persister = createSyncStoragePersister({
    storage: window.localStorage,
  });

  persistQueryClient({
    queryClient,
    persister,
  });

  

  /* ---------------- FETCH TASKS ---------------- */
  

  const { data: tasks = [], isLoading } = useQuery({
    queryKey: ["worker-tasks"],
    queryFn: async () => {
      const { data } = await apiClient.get("/worker/tasks");
      return data;
    },
    staleTime: 1000 * 60 * 5,
  });

  

  /* ---------------- COMPLETE TASK ---------------- */
  const completeTaskMutation = useMutation({
    mutationFn: async (task: any) => {
      await apiClient.post(`/tasks/${task.id}/complete`);
      return task;
    },
    onSuccess: (task) => {
      queryClient.invalidateQueries({ queryKey: ["worker-tasks"] });
      setLogTask(task); // 🔥 open care log modal
    },
  });

  /* ---------------- TODAY TASKS ---------------- */
  const todayTasks = tasks.filter(
    (task: any) =>
      task.schedule_info?.due_date &&
      isToday(new Date(task.schedule_info.due_date))
  );

  const createCareLog = useMutation({
    mutationFn: async (payload: any) => {
      const { data } = await apiClient.post("/care-logs", payload);
      return data;
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ["worker-tasks"] });
      queryClient.invalidateQueries({ queryKey: ["worker-timeline"] });
    },

  });
  
  const { data: timeline = [] } = useQuery({
    queryKey: ["worker-timeline"],
    queryFn: async () => {
      const { data } = await apiClient.get("/worker/timeline");
      return data;
    },
  });


  /* ---------------- RESIDENTS (DERIVED) ---------------- */
  const residents = Array.from(
    new Map(
      tasks
        .filter((t: any) => t.resident_name)
        .map((t: any) => [t.resident_name, { name: t.resident_name }])
    ).values()
  );

  
  return (
    <div className="min-h-screen bg-slate-50">
      <div className="max-w-6xl mx-auto px-4 py-8 space-y-6">

        {/* HEADER */} 
        <div>
          <h1 className="text-2xl font-bold text-slate-900">
            My Dashboard
          </h1>
          <p className="text-slate-500">
            Your assigned tasks and residents for today
          </p>
        </div>

        {/* STATS */}
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <StatCard
            icon={ClipboardList}
            label="Tasks Today"
            value={todayTasks.length}
          />
          <StatCard
            icon={Users}
            label="Residents"
            value={residents.length}
          />
          <StatCard
            icon={Clock}
            label="Shift"
            value="08:00 – 16:00"
          />
        </div>

        {/* TASKS */}
        <Card>
          <CardHeader>
            <CardTitle className="flex items-center gap-2">
              <ClipboardList className="h-5 w-5" />
              Today’s Tasks
            </CardTitle>
          </CardHeader>

          <CardContent className="space-y-3">
            {isLoading ? (
              <p className="text-slate-500 text-sm">
                Loading tasks…
              </p>
            ) : todayTasks.length === 0 ? (
              <p className="text-slate-500 text-sm">
                No tasks assigned for today.
              </p>
            ) : (
              todayTasks.map((task: any) => (
                <div
                  key={task.id}
                  className="flex items-center justify-between p-3 bg-slate-50 rounded-lg"
                >
                  <div>
                    <p className="font-medium text-slate-900">
                      {task.task_info?.title}
                    </p>
                    <p className="text-sm text-slate-500">
                      {task.resident_name || "Resident"} ·{" "}
                      {task.schedule_info?.due_time || "—"}
                    </p>
                  </div>

                  <div className="flex items-center gap-3">
                    <Badge
                      variant={
                        task.meta_info?.priority === "high"
                          ? "destructive"
                          : "secondary"
                      }
                    >
                      {task.meta_info?.priority || "normal"}
                    </Badge>

                    <Button
                      size="icon"
                      variant="outline"
                      disabled={task.status === "completed"}
                      onClick={() =>
                        completeTaskMutation.mutate(task)
                      }
                    >
                      <CheckCircle
                        className={`h-4 w-4 ${
                          task.status === "completed"
                            ? "text-green-600"
                            : ""
                        }`}
                      />
                    </Button>
                  </div>
                </div>
              ))
            )}
          </CardContent>
        </Card>

        {/* RESIDENTS */}
        <Card>
          <CardHeader>
            <CardTitle className="flex items-center gap-2">
              <Users className="h-5 w-5" />
              Assigned Residents
            </CardTitle>
          </CardHeader>

          <CardContent className="space-y-2">
            {residents.length === 0 ? (
              <p className="text-slate-500 text-sm">
                No residents assigned.
              </p>
            ) : (
              residents.map((resident: any, index) => (
                <div
                  key={index}
                  className="p-3 bg-slate-50 rounded-lg"
                >
                  <p className="font-medium text-slate-900">
                    {resident.name}
                  </p>
                </div>
              ))
            )}
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle>Today Focus</CardTitle>
          </CardHeader>

          <CardContent className="space-y-4">
            {timeline.length === 0 ? (
              <p className="text-sm text-slate-500">
                No activity yet today.
              </p>
            ) : (
              timeline.map((item: any) => (
                <div key={item.id} className="flex gap-3">
                  {item.type === "task_completed" ? (
                    <CheckCircle className="h-5 w-5 text-green-600 mt-1" />
                  ) : (
                    <ClipboardList className="h-5 w-5 text-blue-600 mt-1" />
                  )}

                  <div>
                    <p className="text-sm font-medium">
                      {item.description}
                    </p>
                    <p className="text-xs text-slate-500">
                      {item.resident} ·{" "}
                      {new Date(item.created_at).toLocaleTimeString()}
                    </p>
                  </div>
                </div>
              ))
            )}
          </CardContent>
        </Card>


        
      </div>

      {/* QUICK CARE LOG MODAL */}
      {logTask && (
        <QuickCareLogModal
          open
          onClose={() => setLogTask(null)}
          residentId={logTask.resident_id}
          taskId={logTask.id}
        />
      )}
    </div>
  );
}

/* -------- SMALL STAT CARD -------- */
function StatCard({
  icon: Icon,
  label,
  value,
}: {
  icon: any;
  label: string;
  value: any;
}) {
  return (
    <Card>
      <CardContent className="p-4 flex items-center gap-4">
        <Icon className="h-6 w-6 text-slate-500" />
        <div>
          <p className="text-sm text-slate-500">{label}</p>
          <p className="text-xl font-semibold">{value}</p>
        </div>
      </CardContent>
    </Card>
  );
}
