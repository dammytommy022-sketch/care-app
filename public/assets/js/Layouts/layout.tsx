import React, { useState } from "react";
import { Link, useLocation } from "react-router-dom";
import { cn } from "@/lib/utils";

import { Button } from "@/Components/ui/button";
import { Avatar, AvatarFallback } from "@/Components/ui/avatar";
import {
  LayoutDashboard,
  Users,
  ClipboardList,
  Menu,
  X,
  LogOut,
  ChevronDown,
  Heart,
  User,
  Activity,
} from "lucide-react";

import { authClient } from "@/api/authClient";
import { useQuery } from "@tanstack/react-query";

import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from "@/Components/ui/dropdown-menu";

type Role = "admin" | "manager" | "worker";

const navItems = [
  { name: "Dashboard", icon: LayoutDashboard, path: "", roles: ["admin", "manager", "worker"], },
  { name: "Residents", icon: Users, path: "residents", roles: ["admin", "manager", "worker"], },
  { name: "Tasks", icon: ClipboardList, path: "tasks", roles: ["admin", "manager", "worker"], },
  { name: "Staff", icon: Users, path: "staff", roles: ["admin", "manager"], },
  { name: "Activity Log", icon: Activity, path: "activity-log", roles: ["admin"], },
  
];

interface LayoutProps {
  children: React.ReactNode;
  role?: Role;
}

export default function Layout({ children, role: roleProp }: LayoutProps) {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const location = useLocation();

  // Fetch current user from API
  const { data: user, isLoading } = useQuery({
    queryKey: ["currentUser"],
    queryFn: () => authClient.me(),
    staleTime: 5 * 60 * 1000, // cache for 5 minutes
  });

  if (isLoading) return <div className="p-8">Loading...</div>;

  const role: Role =
    roleProp ||
    (user?.role === "admin"
      ? "admin"
      : user?.role === "manager"
      ? "manager"
      : "worker");

  const basePath = `/${role}`;

  const initials = user?.name
    ? user.name
        .split(" ")
        .map((n: string) => n[0])
        .join("")
        .toUpperCase()
        .slice(0, 2)
    : user?.email?.[0]?.toUpperCase() || "U";

  const roleLabel =
    user?.role === "admin"
      ? "Administrator"
      : user?.role === "manager"
      ? "Manager"
      : "Worker";

  const isActiveRoute = (path: string) => {
    if (path === "") return location.pathname === basePath;
    return location.pathname.startsWith(`${basePath}/${path}`);
  };

  const handleLogout = async () => {
    try {
      await authClient.logout();
    } catch (err) {
      console.error("Logout failed:", err);
    }
  };

  return (
    <div className="min-h-screen bg-slate-50">
      {/* ================= DESKTOP SIDEBAR ================= */}
      <aside className="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:flex lg:w-64 lg:flex-col">
        <div className="flex flex-col flex-1 bg-white border-r border-slate-100">
          {/* Logo */}
          <div className="flex items-center gap-3 px-6 py-5 border-b border-slate-100">
            <div className="p-2 bg-slate-900 rounded-xl">
              <Heart className="h-5 w-5 text-white" />
            </div>
            <span className="text-xl font-bold text-slate-900">CareHome</span>
          </div>

          {/* Navigation */}
          <nav className="flex-1 px-4 py-6 space-y-1">
            {navItems.map((item) => {
              if (!item.roles.includes(role)) return null;

              const isActive = isActiveRoute(item.path);

              return (
                <Link
                  key={item.name}
                  to={`${basePath}/${item.path}`}
                  className={cn(
                    "flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all",
                    isActive
                      ? "bg-slate-900 text-white"
                      : "text-slate-600 hover:bg-slate-100 hover:text-slate-900"
                  )}
                >
                  <item.icon className="h-5 w-5" />
                  <span className="font-medium">{item.name}</span>
                </Link>
              );
            })}
          </nav>

          {/* User Menu */}
          <div className="p-4 border-t border-slate-100">
            <DropdownMenu>
              <DropdownMenuTrigger asChild>
                <button className="flex items-center gap-3 w-full p-3 rounded-xl hover:bg-slate-50 transition-colors">
                  <Avatar className="h-9 w-9">
                    <AvatarFallback className="bg-slate-200 text-slate-700 text-sm font-medium">
                      {initials}
                    </AvatarFallback>
                  </Avatar>
                  <div className="flex-1 text-left">
                    <p className="text-sm font-medium text-slate-900 truncate">
                      {user?.name || user?.email || "User"}
                    </p>
                    <p className="text-xs text-slate-500 truncate">{roleLabel}</p>
                  </div>
                  <ChevronDown className="h-4 w-4 text-slate-400" />
                </button>
              </DropdownMenuTrigger>

              <DropdownMenuContent align="end" className="w-56">
                <DropdownMenuItem asChild>
                  <Link
                    to={`${basePath}/profile`}
                    className="flex items-center cursor-pointer"
                  >
                    <User className="h-4 w-4 mr-2" />
                    My Profile
                  </Link>
                </DropdownMenuItem>

                <DropdownMenuItem onClick={handleLogout} className="text-red-600">
                  <LogOut className="h-4 w-4 mr-2" />
                  Sign Out
                </DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>
          </div>
        </div>
      </aside>

      {/* ================= MOBILE HEADER ================= */}
      <header className="lg:hidden fixed top-0 left-0 right-0 z-50 bg-white border-b border-slate-100">
        <div className="flex items-center justify-between px-4 py-3">
          <div className="flex items-center gap-2">
            <div className="p-1.5 bg-slate-900 rounded-lg">
              <Heart className="h-4 w-4 text-white" />
            </div>
            <span className="text-lg font-bold text-slate-900">CareHome</span>
          </div>

          <Button
            variant="ghost"
            size="icon"
            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
          >
            {mobileMenuOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
          </Button>
        </div>

        {/* Mobile Menu */}
        {mobileMenuOpen && (
          <div className="absolute top-full left-0 right-0 bg-white border-b border-slate-100 shadow-lg">
            <nav className="p-4 space-y-1">
              {navItems.map((item) => {
                if (!item.roles.includes(role)) return null;

                const isActive = isActiveRoute(item.path);

                return (
                  <Link
                    key={item.name}
                    to={`${basePath}/${item.path}`}
                    onClick={() => setMobileMenuOpen(false)}
                    className={cn(
                      "flex items-center gap-3 px-4 py-3 rounded-xl transition-all",
                      isActive
                        ? "bg-slate-900 text-white"
                        : "text-slate-600 hover:bg-slate-100"
                    )}
                  >
                    <item.icon className="h-5 w-5" />
                    <span className="font-medium">{item.name}</span>
                  </Link>
                );
              })}

              <button
                onClick={handleLogout}
                className="flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 w-full"
              >
                <LogOut className="h-5 w-5" />
                <span className="font-medium">Sign Out</span>
              </button>
            </nav>
          </div>
        )}
      </header>

      {/* ================= MAIN CONTENT ================= */}
      <main className="lg:pl-64 pt-14 lg:pt-0 min-h-screen">{children}</main>
    </div>
  );
}
