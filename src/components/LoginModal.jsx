import { useEffect, useRef, useState } from "react";

const DEMO_ACCOUNTS = [
  { role: "Super Admin", email: "admin@tsms.co.tz", desc: "Head of School" },
  { role: "Teacher", email: "teacher@tsms.co.tz", desc: "Form 3 Master" },
  { role: "Accountant", email: "bursar@tsms.co.tz", desc: "Fee Manager" },
  { role: "Parent", email: "parent@tsms.co.tz", desc: "Guardian" },
];

export function LoginModal({ open, onClose }) {
  const ref = useRef(null);
  const [identity, setIdentity] = useState("");
  const [password, setPassword] = useState("");

  useEffect(() => {
    if (!open) return;
    ref.current?.focus();
    const onKey = (e) => e.key === "Escape" && onClose();
    window.addEventListener("keydown", onKey);
    return () => window.removeEventListener("keydown", onKey);
  }, [open, onClose]);

  if (!open) return null;

  return (
    <div
      className="fixed inset-0 z-50 grid place-items-center bg-[#20243A]/70 p-4 backdrop-blur-md"
      role="dialog"
      aria-modal="true"
      aria-labelledby="login-title"
      onClick={onClose}
    >
      <div
        className="w-full max-w-md rounded-2xl border border-white/20 bg-white p-6 shadow-2xl sm:p-8"
        style={{ animation: "row-in .25s ease-out both" }}
        onClick={(e) => e.stopPropagation()}
      >
        <div className="flex items-center justify-between">
          <span className="inline-block rounded-md bg-[#792B91]/10 px-2.5 py-1 font-mono text-xs font-bold text-[#792B91]">
            Karibu Tena · TSMS
          </span>
          <button
            onClick={onClose}
            className="rounded-lg p-1 text-muted-foreground hover:bg-slate-100"
            aria-label="Close"
          >
            ✕
          </button>
        </div>

        <h2 id="login-title" className="mt-3 text-2xl font-bold text-[#20243A]">
          Sign in to your School Portal
        </h2>
        <p className="mt-1 text-sm text-muted-foreground">
          Single authenticated entry for administrators, teachers, bursars, parents, and students.
        </p>

        {/* Demo Fast Login Pills */}
        <div className="mt-4 rounded-xl border border-border bg-[#F5F5F8] p-3">
          <p className="font-mono text-[10px] uppercase tracking-wider text-muted-foreground">
            Quick Fill Demo Accounts
          </p>
          <div className="mt-2 flex flex-wrap gap-1.5">
            {DEMO_ACCOUNTS.map((acc) => (
              <button
                key={acc.role}
                type="button"
                onClick={() => {
                  setIdentity(acc.email);
                  setPassword("password");
                }}
                className="rounded-md border border-border bg-white px-2.5 py-1 text-xs font-semibold text-[#20243A] transition hover:border-[#792B91] hover:text-[#792B91]"
              >
                {acc.role}
              </button>
            ))}
          </div>
        </div>

        {/* Real form posting to Laravel /login */}
        <form className="mt-5 space-y-4" action="/login" method="POST">
          <div>
            <label htmlFor="identity" className="block font-mono text-xs uppercase tracking-wider text-[#20243A] font-semibold">
              Email or Phone Number
            </label>
            <input
              ref={ref}
              id="identity"
              name="identity"
              type="text"
              required
              autoComplete="username"
              placeholder="+255 712 345 678 or admin@tsms.co.tz"
              value={identity}
              onChange={(e) => setIdentity(e.target.value)}
              className="mt-1.5 w-full rounded-xl border border-border bg-[#F5F5F8]/50 px-4 py-2.5 text-sm text-[#20243A] outline-none transition placeholder:text-muted-foreground/60 focus:border-[#792B91] focus:bg-white focus:ring-2 focus:ring-[#792B91]/20"
            />
          </div>

          <div>
            <div className="flex items-center justify-between">
              <label htmlFor="password" className="block font-mono text-xs uppercase tracking-wider text-[#20243A] font-semibold">
                Password
              </label>
              <a href="/forgot-password" className="text-xs font-semibold text-[#397FD0] hover:underline">
                Forgot password?
              </a>
            </div>
            <input
              id="password"
              name="password"
              type="password"
              required
              autoComplete="current-password"
              placeholder="••••••••"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              className="mt-1.5 w-full rounded-xl border border-border bg-[#F5F5F8]/50 px-4 py-2.5 text-sm text-[#20243A] outline-none transition placeholder:text-muted-foreground/60 focus:border-[#792B91] focus:bg-white focus:ring-2 focus:ring-[#792B91]/20"
            />
          </div>

          <button
            type="submit"
            className="w-full rounded-xl bg-[#792B91] py-3 text-sm font-bold text-white shadow-lg shadow-[#792B91]/25 transition hover:bg-[#5B1E6F]"
          >
            Ingia / Sign in to System →
          </button>
        </form>

        <div className="mt-5 flex items-center justify-between border-t border-border pt-4 text-xs">
          <p className="text-muted-foreground">
            Huna akaunti?{" "}
            <a href="/register" className="font-bold text-[#792B91] hover:underline">
              Sajili Shule Yako
            </a>
          </p>
          <button onClick={onClose} className="font-semibold text-muted-foreground hover:text-foreground">
            Cancel
          </button>
        </div>
      </div>
    </div>
  );
}
