import { useEffect, useState } from "react";

const ROSTER = [
  { no: "TSMS/2026/0114", name: "Neema J. Mwakalinga", stream: "Form 3B" },
  { no: "TSMS/2026/0115", name: "Baraka S. Mushi", stream: "Form 3B" },
  { no: "TSMS/2026/0116", name: "Amina H. Kileo", stream: "Form 3B" },
  { no: "TSMS/2026/0117", name: "Joseph M. Nyerere", stream: "Form 3B" },
  { no: "TSMS/2026/0118", name: "Zawadi P. Lyimo", stream: "Form 3B" },
  { no: "TSMS/2026/0119", name: "Emmanuel K. Sanga", stream: "Form 3B" },
];

export function RegisterCard() {
  const [marks, setMarks] = useState(() => ROSTER.map(() => null));
  const [smsSent, setSmsSent] = useState(false);

  useEffect(() => {
    let step = 0;
    const interval = setInterval(() => {
      if (step < ROSTER.length) {
        const i = step;
        setMarks((prev) => {
          const next = [...prev];
          next[i] = i === 2 ? "absent" : "present";
          return next;
        });
        if (i === 2) {
          setSmsSent(true);
        }
        step++;
      } else {
        clearInterval(interval);
      }
    }, 600);

    return () => clearInterval(interval);
  }, []);

  return (
    <div className="overflow-hidden rounded-2xl border border-white/40 bg-white/95 p-5 shadow-2xl backdrop-blur-md">
      <div className="flex items-center justify-between border-b border-border pb-3">
        <div>
          <span className="font-mono text-[10px] uppercase tracking-wider text-[#169F99] font-bold">
            Live Stream Register
          </span>
          <h4 className="text-sm font-bold text-[#20243A]">Morning Roll Call · Form 3B</h4>
        </div>
        <span className="rounded-full bg-emerald-100 px-2 py-0.5 font-mono text-[10px] font-bold text-emerald-800">
          ● Syncing
        </span>
      </div>

      <div className="mt-3 divide-y divide-border/60 text-xs">
        {ROSTER.map((student, i) => {
          const status = marks[i];
          return (
            <div key={student.no} className="flex items-center justify-between py-2">
              <div>
                <span className="font-medium text-foreground">{student.name}</span>
                <span className="ml-2 font-mono text-[10px] text-muted-foreground">{student.stream}</span>
              </div>
              <div className="w-20 text-right">
                {status === "present" && (
                  <span className="inline-flex items-center gap-1 rounded bg-emerald-50 px-2 py-0.5 font-bold text-emerald-700 border border-emerald-200">
                    ✓ Present
                  </span>
                )}
                {status === "absent" && (
                  <span className="inline-flex items-center gap-1 rounded bg-rose-50 px-2 py-0.5 font-bold text-rose-700 border border-rose-200">
                    ✕ Absent
                  </span>
                )}
                {status === null && (
                  <span className="font-mono text-[10px] text-muted-foreground animate-pulse">
                    Pending...
                  </span>
                )}
              </div>
            </div>
          );
        })}
      </div>

      {smsSent && (
        <div className="mt-3 rounded-lg bg-[#20243A] p-2.5 text-white shadow-sm transition-all duration-300">
          <div className="flex items-center gap-2">
            <span className="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-ping" />
            <span className="font-mono text-[10px] uppercase text-[#169F99] font-bold">
              Instant Guardian SMS Alert Sent
            </span>
          </div>
          <p className="mt-1 text-[11px] text-white/80 leading-snug">
            "Mpendwa Mzazi wa Amina H. Kileo (Form 3B), mwanafunzi hajafika shuleni leo 08:00 AM."
          </p>
        </div>
      )}
    </div>
  );
}
