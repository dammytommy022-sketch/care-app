import { Button } from "@/Components/ui/button";
import { useNavigate } from "react-router-dom";

export default function Unauthorized() {
  const navigate = useNavigate();

  return (
    <div className="min-h-screen flex items-center justify-center bg-slate-50 px-4">
      <div className="max-w-md w-full text-center space-y-4">
        <h1 className="text-3xl font-bold text-slate-900">
          Access Denied
        </h1>

        <p className="text-slate-500">
          You don’t have permission to view this page.
        </p>

        <div className="flex justify-center gap-3">
          <Button onClick={() => navigate(-1)} variant="outline">
            Go Back
          </Button>

          <Button onClick={() => navigate("/")}>
            Go to Login
          </Button>
        </div>
      </div>
    </div>
  );
}
