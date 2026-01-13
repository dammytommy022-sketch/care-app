import { Outlet } from "react-router-dom";
import Layout from "@/Layouts/layout";

export default function ManagerLayout() {
  return (
    <Layout role="manager">
      <Outlet />
    </Layout>
  );
}
