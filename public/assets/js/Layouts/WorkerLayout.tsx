import { Outlet } from "react-router-dom";
import Layout from "@/Layouts/layout";

export default function WorkerLayout() {
  return (
    <Layout role="worker">
      <Outlet />
    </Layout>
  );
}
