import { useState } from 'react';
import { Link } from 'react-router-dom';
import AuthLayout from './AuthLayout';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';

export default function ForgotPassword() {
  const [email, setEmail] = useState('');
  const [submitted, setSubmitted] = useState(false);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setSubmitted(true);
  };

  return (
    <AuthLayout
      title="Reset your password"
      subtitle="We’ll send you instructions to reset your password"
    >
      {submitted ? (
        <div className="space-y-4 text-center">
          <p className="text-sm text-slate-600">
            If an account exists for <strong>{email}</strong>, you’ll receive
            an email shortly.
          </p>

          <Link
            to="/login"
            className="inline-block text-sm text-slate-700 hover:text-slate-900"
          >
            Back to login
          </Link>
        </div>
      ) : (
        <form onSubmit={handleSubmit} className="space-y-4">
          <div className="space-y-1">
            <Label htmlFor="email">Email</Label>
            <Input
              id="email"
              type="email"
              placeholder="you@carehome.com"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              required
            />
          </div>

          <Button type="submit" className="w-full">
            Send reset link
          </Button>

          <div className="text-center">
            <Link
              to="/login"
              className="text-sm text-slate-600 hover:text-slate-900"
            >
              Back to login
            </Link>
          </div>
        </form>
      )}
    </AuthLayout>
  );
}
