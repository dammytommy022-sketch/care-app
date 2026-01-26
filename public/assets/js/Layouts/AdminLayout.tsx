import { Outlet } from "react-router-dom";
import Layout from "@/Layouts/layout";

export default function AdminLayout() {
  return (
    <Layout role="admin">
      <Outlet />
    </Layout>
  );
}
