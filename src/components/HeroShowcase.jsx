import { useState } from "react";

const TABS = [
  {
    id: "admin",
    label: "Admin Command",
    badge: "Super Admin & Head of School",
    headline: "Real-time institutional oversight across every stream",
  },
  {
    id: "attendance",
    label: "Digital Register",
    badge: "Class Teacher Register",
    headline: "Morning roll call marked in 45 seconds with instant SMS alerts",
  },
  {
    id: "finance",
    label: "Bursar & Fees",
    badge: "Finance & Control Numbers",
    headline: "99-series control numbers with automated bank & mobile money match",
  },
  {
    id: "parent",
    label: "Parent Portal",
    badge: "Parent & Guardian Access",
    headline: "Continuous academic transparency delivered directly to smartphones",
  },
];

export function HeroShowcase() {
  const [activeTab, setActiveTab] = useState("admin");

  return (
    <div className="relative mx-auto w-full max-w-5xl">
      {/* Glow backdrop */}
      <div className="absolute -inset-4 rounded-3xl bg-gradient-to-r from-[#792B91]/20 via-[#397FD0]/20 to-[#169F99]/20 blur-2xl opacity-70" />

      {/* Main glass frame */}
      <div className="relative overflow-hidden rounded-2xl border border-white/40 bg-white/90 shadow-2xl backdrop-blur-xl">
        {/* Top title bar */}
        <div className="flex flex-wrap items-center justify-between border-b border-border bg-[#F5F5F8]/90 px-4 py-3 sm:px-6">
          <div className="flex items-center gap-2">
            <span className="h-3 w-3 rounded-full bg-rose-400" />
            <span className="h-3 w-3 rounded-full bg-amber-400" />
            <span className="h-3 w-3 rounded-full bg-emerald-400" />
            <span className="ml-3 font-mono text-xs font-semibold text-[#20243A]">
              TSMS · Tanzania School Management Operating Environment
            </span>
          </div>
          <span className="rounded-full bg-emerald-500/10 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-emerald-700">
            ● Live 2026 Academic Term
          </span>
        </div>

        {/* View switcher tabs */}
        <div className="flex border-b border-border bg-white px-4 pt-2 overflow-x-auto sm:px-6">
          {TABS.map((tab) => (
            <button
              key={tab.id}
              onClick={() => setActiveTab(tab.id)}
              className={`flex items-center gap-2 border-b-2 px-4 py-3 text-xs font-bold transition whitespace-nowrap ${
                activeTab === tab.id
                  ? "border-[#792B91] text-[#792B91]"
                  : "border-transparent text-muted-foreground hover:text-foreground"
              }`}
            >
              <span>{tab.label}</span>
              <span className="hidden sm:inline-block rounded bg-[#F5F5F8] px-1.5 py-0.5 font-mono text-[10px] text-muted-foreground">
                {tab.id.toUpperCase()}
              </span>
            </button>
          ))}
        </div>

        {/* Content body */}
        <div className="p-5 sm:p-7 bg-[#F5F5F8]/40">
          {activeTab === "admin" && (
            <div className="space-y-6">
              {/* Quick stats banner */}
              <div className="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div className="rounded-xl border border-border bg-white p-4 shadow-sm">
                  <span className="font-mono text-[10px] uppercase tracking-wider text-muted-foreground">
                    Enrolled Students
                  </span>
                  <p className="mt-1 text-2xl font-extrabold text-[#20243A]">1,280</p>
                  <span className="text-[11px] font-medium text-emerald-600">↑ 14% vs 2025</span>
                </div>
                <div className="rounded-xl border border-border bg-white p-4 shadow-sm">
                  <span className="font-mono text-[10px] uppercase tracking-wider text-muted-foreground">
                    Daily Attendance
                  </span>
                  <p className="mt-1 text-2xl font-extrabold text-[#169F99]">96.4%</p>
                  <span className="text-[11px] font-medium text-muted-foreground">1,234 Present today</span>
                </div>
                <div className="rounded-xl border border-border bg-white p-4 shadow-sm">
                  <span className="font-mono text-[10px] uppercase tracking-wider text-muted-foreground">
                    Fee Ingestion Rate
                  </span>
                  <p className="mt-1 text-2xl font-extrabold text-[#397FD0]">88.2%</p>
                  <span className="text-[11px] font-medium text-emerald-600">TZS 241M cleared</span>
                </div>
                <div className="rounded-xl border border-border bg-white p-4 shadow-sm">
                  <span className="font-mono text-[10px] uppercase tracking-wider text-muted-foreground">
                    Active Faculty
                  </span>
                  <p className="mt-1 text-2xl font-extrabold text-[#792B91]">48</p>
                  <span className="text-[11px] font-medium text-muted-foreground">100% Rostered</span>
                </div>
              </div>

              {/* Live activity split */}
              <div className="grid gap-4 sm:grid-cols-2">
                <div className="rounded-xl border border-border bg-white p-5 shadow-sm">
                  <div className="flex items-center justify-between border-b border-border pb-3">
                    <h5 className="font-semibold text-sm text-[#20243A]">Academic Divisions (Form 4 Pre-Mock)</h5>
                    <span className="font-mono text-xs text-[#792B91]">NECTA Scale</span>
                  </div>
                  <div className="mt-4 space-y-2.5">
                    {[
                      { div: "Division I", count: "48 Candidates", pct: "38%", color: "bg-[#792B91]" },
                      { div: "Division II", count: "42 Candidates", pct: "33%", color: "bg-[#397FD0]" },
                      { div: "Division III", count: "26 Candidates", pct: "20%", color: "bg-[#169F99]" },
                      { div: "Division IV", count: "10 Candidates", pct: "8%", color: "bg-amber-500" },
                    ].map((row) => (
                      <div key={row.div} className="flex items-center justify-between text-xs">
                        <span className="font-medium text-foreground">{row.div}</span>
                        <div className="flex items-center gap-3 w-1/2">
                          <div className="h-2 w-full rounded-full bg-slate-100">
                            <div className={`h-2 rounded-full ${row.color}`} style={{ width: row.pct }} />
                          </div>
                          <span className="font-mono text-[11px] text-muted-foreground w-8 text-right">{row.pct}</span>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>

                <div className="rounded-xl border border-border bg-white p-5 shadow-sm">
                  <div className="flex items-center justify-between border-b border-border pb-3">
                    <h5 className="font-semibold text-sm text-[#20243A]">Immediate Administrative Actions</h5>
                    <span className="font-mono text-xs text-emerald-600">Automated</span>
                  </div>
                  <div className="mt-4 space-y-3">
                    <div className="flex items-start gap-3 rounded-lg bg-emerald-50/60 p-2.5 text-xs text-emerald-900 border border-emerald-100">
                      <span className="font-bold text-emerald-600 mt-0.5">✓</span>
                      <div>
                        <p className="font-semibold">Morning absence SMS completed</p>
                        <p className="text-[11px] text-emerald-700">46 guardian SMS alerts dispatched across Dar es Salaam</p>
                      </div>
                    </div>
                    <div className="flex items-start gap-3 rounded-lg bg-blue-50/60 p-2.5 text-xs text-blue-900 border border-blue-100">
                      <span className="font-bold text-blue-600 mt-0.5">✓</span>
                      <div>
                        <p className="font-semibold">Bank reconciliation sync</p>
                        <p className="text-[11px] text-blue-700">18 deposits matched via CRDB GePG gateway (TZS 7,420,000)</p>
                      </div>
                    </div>
                    <div className="flex items-start gap-3 rounded-lg bg-purple-50/60 p-2.5 text-xs text-purple-900 border border-purple-100">
                      <span className="font-bold text-[#792B91] mt-0.5">✓</span>
                      <div>
                        <p className="font-semibold">Term report cards compiled</p>
                        <p className="text-[11px] text-purple-700">Standard 7 terminal report cards ready for batch PDF download</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          )}

          {activeTab === "attendance" && (
            <div className="rounded-xl border border-border bg-white p-5 shadow-sm">
              <div className="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-4">
                <div>
                  <h5 className="font-bold text-base text-[#20243A]">Form 3B Daily Roll Call</h5>
                  <p className="text-xs text-muted-foreground">Class Teacher: Mwl. Emmanuel Ndunguru · 42 Students</p>
                </div>
                <span className="rounded-full bg-emerald-100 px-3 py-1 font-mono text-xs font-bold text-emerald-800">
                  39 Present · 3 Absent
                </span>
              </div>
              <div className="mt-4 divide-y divide-border text-xs">
                {[
                  { no: "TSMS/2026/0114", name: "Neema J. Mwakalinga", status: "Present", time: "07:22 AM" },
                  { no: "TSMS/2026/0115", name: "Baraka S. Mushi", status: "Present", time: "07:18 AM" },
                  { no: "TSMS/2026/0116", name: "Amina H. Kileo", status: "Absent", sms: "Guardian Notified (+255 754...)" },
                  { no: "TSMS/2026/0117", name: "Joseph M. Nyerere", status: "Present", time: "07:30 AM" },
                ].map((st) => (
                  <div key={st.no} className="flex items-center justify-between py-2.5">
                    <div>
                      <span className="font-semibold text-foreground">{st.name}</span>
                      <span className="ml-2 font-mono text-[10px] text-muted-foreground">{st.no}</span>
                    </div>
                    <div>
                      {st.status === "Present" ? (
                        <span className="inline-flex items-center gap-1 rounded bg-emerald-50 px-2 py-0.5 font-medium text-emerald-700 border border-emerald-200">
                          ✓ Present ({st.time})
                        </span>
                      ) : (
                        <span className="inline-flex items-center gap-1 rounded bg-rose-50 px-2 py-0.5 font-medium text-rose-700 border border-rose-200">
                          ✕ {st.sms}
                        </span>
                      )}
                    </div>
                  </div>
                ))}
              </div>
            </div>
          )}

          {activeTab === "finance" && (
            <div className="rounded-xl border border-border bg-white p-5 shadow-sm">
              <div className="flex items-center justify-between border-b border-border pb-4">
                <div>
                  <h5 className="font-bold text-base text-[#20243A]">Bursar Control Number Portal</h5>
                  <p className="text-xs text-muted-foreground">Automated fee reconciliation for School Year 2026</p>
                </div>
                <span className="font-mono text-xs text-[#169F99] font-semibold">Active GePG Matcher</span>
              </div>
              <div className="mt-4 grid gap-3 sm:grid-cols-3">
                <div className="rounded-lg bg-[#F5F5F8] p-3 text-center">
                  <span className="font-mono text-[10px] text-muted-foreground uppercase">Expected Fees</span>
                  <p className="text-lg font-bold text-[#20243A]">TZS 284,500,000</p>
                </div>
                <div className="rounded-lg bg-emerald-50 p-3 text-center border border-emerald-100">
                  <span className="font-mono text-[10px] text-emerald-700 uppercase">Received to Bank</span>
                  <p className="text-lg font-bold text-emerald-700">TZS 258,895,000</p>
                </div>
                <div className="rounded-lg bg-purple-50 p-3 text-center border border-purple-100">
                  <span className="font-mono text-[10px] text-[#792B91] uppercase">Receipts Issued</span>
                  <p className="text-lg font-bold text-[#792B91]">1,180 PDFs</p>
                </div>
              </div>
            </div>
          )}

          {activeTab === "parent" && (
            <div className="rounded-xl border border-border bg-white p-5 shadow-sm">
              <div className="flex items-center justify-between border-b border-border pb-4">
                <div>
                  <h5 className="font-bold text-base text-[#20243A]">Mzazi Portal · Student Academic File</h5>
                  <p className="text-xs text-muted-foreground">Learner: Baraka S. Mushi (Form 3B)</p>
                </div>
                <span className="rounded bg-[#397FD0]/10 px-2.5 py-1 font-mono text-xs font-semibold text-[#397FD0]">
                  Term Average: 84% (Position 3/42)
                </span>
              </div>
              <div className="mt-4 grid gap-4 sm:grid-cols-2">
                <div className="rounded-lg border border-border p-3">
                  <span className="font-mono text-[10px] uppercase text-muted-foreground">Tuition Fee Standing</span>
                  <p className="text-base font-bold text-emerald-700 mt-1">Paid in Full (Receipt #0981)</p>
                  <p className="text-xs text-muted-foreground mt-0.5">Control Number: 99120260481</p>
                </div>
                <div className="rounded-lg border border-border p-3">
                  <span className="font-mono text-[10px] uppercase text-muted-foreground">Termly Attendance Record</span>
                  <p className="text-base font-bold text-[#20243A] mt-1">98.5% (64 of 65 Days)</p>
                  <p className="text-xs text-muted-foreground mt-0.5">Only 1 verified sick leave day</p>
                </div>
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
