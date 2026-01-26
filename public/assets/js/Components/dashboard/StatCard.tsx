import { Card, CardContent } from "@/Components/ui/card";
import { cn } from "@/lib/utils";
import { LucideIcon } from "lucide-react";

interface StatCardProps {
  title: string;
  value: number | string;
  icon: LucideIcon;
  color?: string;
  iconColor?: string;
}

export default function StatCard({
  title,
  value,
  icon: Icon,
  color = "bg-slate-50",
  iconColor = "text-slate-700",
}: StatCardProps) {
  return (
    <Card className={cn("border-slate-100", color)}>
      <CardContent className="p-5 flex items-center justify-between">
        <div>
          <p className="text-sm text-slate-500">{title}</p>
          <p className="text-2xl font-bold text-slate-900">{value}</p>
        </div>
        <div className={cn("p-3 rounded-xl bg-white", iconColor)}>
          <Icon className="h-6 w-6" />
        </div>
      </CardContent>
    </Card>
  );
}
