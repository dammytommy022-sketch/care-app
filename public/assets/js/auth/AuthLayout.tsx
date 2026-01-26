import { Heart } from 'lucide-react';

export default function AuthLayout({
  title,
  subtitle,
  children,
}: {
  title: string;
  subtitle?: string;
  children: React.ReactNode;
}) {
  return (
    <div className="min-h-screen flex items-center justify-center bg-slate-50 px-4">
      <div className="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        {/* Logo */}
        <div className="flex flex-col items-center mb-6">
          <div className="p-3 bg-slate-900 rounded-xl mb-3">
            <Heart className="h-6 w-6 text-white" />
          </div>
          <h1 className="text-xl font-bold text-slate-900">{title}</h1>
          {subtitle && (
            <p className="text-sm text-slate-500 mt-1 text-center">
              {subtitle}
            </p>
          )}
        </div>

        {children}
      </div>
    </div>
  );
}
