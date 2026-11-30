import { useState } from "react";

const TERMS = [
  { id: "term1", label: "Term 1 (Jan - Apr 2026)", invoiced: 284500000, collected: 258895000, rate: 91 },
  { id: "term2", label: "Term 2 (May - Aug 2026)", invoiced: 275000000, collected: 236500000, rate: 86 },
  { id: "term3", label: "Term 3 (Sep - Dec 2026)", invoiced: 290000000, collected: 211700000, rate: 73 },
];

const TRANSACTIONS = [
  {
    id: "TX-99014",
    controlNo: "99120260481",
    student: "Baraka S. Mushi",
    classLevel: "Form 3B",
    amount: "TZS 450,000",
    channel: "M-Pesa (Vodacom)",
    channelColor: "bg-red-500/10 text-red-600 border-red-200",
    time: "4 mins ago",
    status: "Reconciled",
  },
  {
    id: "TX-99013",
    controlNo: "99120260482",
    student: "Neema J. Mwakalinga",
    classLevel: "Standard 7A",
    amount: "TZS 280,000",
    channel: "CRDB Bank",
    channelColor: "bg-emerald-500/10 text-emerald-700 border-emerald-200",
    time: "18 mins ago",
    status: "Reconciled",
  },
  {
    id: "TX-99012",
    controlNo: "99120260483",
    student: "Amina H. Kileo",
    classLevel: "Form 1A",
    amount: "TZS 520,000",
    channel: "NMB Bank",
    channelColor: "bg-blue-500/10 text-blue-700 border-blue-200",
    time: "42 mins ago",
    status: "Reconciled",
  },
  {
    id: "TX-99011",
    controlNo: "99120260484",
    student: "Joseph M. Nyerere",
    classLevel: "Form 4A",
    amount: "TZS 350,000",
    channel: "Airtel Money",
    channelColor: "bg-red-600/10 text-red-700 border-red-200",
    time: "1 hour ago",
    status: "Reconciled",
  },
  {
    id: "TX-99010",
    controlNo: "99120260485",
    student: "Emmanuel K. Sanga",
    classLevel: "Form 2B",
    amount: "TZS 310,000",
    channel: "Tigo Pesa",
    channelColor: "bg-blue-600/10 text-blue-700 border-blue-200",
    time: "2 hours ago",
    status: "Reconciled",
  },
];

export function FinanceVisualization() {
  const [selectedTerm, setSelectedTerm] = useState(TERMS[0]);

  const outstanding = selectedTerm.invoiced - selectedTerm.collected;

  return (
    <div className="rounded-2xl border border-border bg-white p-6 shadow-xl lg:p-9">
      {/* Header */}
      <div className="flex flex-col justify-between gap-4 border-b border-border pb-6 sm:flex-row sm:items-center">
        <div>
          <span className="font-mono text-xs uppercase tracking-widest text-[#169F99]">
            Financial Governance & Reconciliation
          </span>
          <h3 className="mt-1 text-2xl font-bold text-[#20243A]">
            Automated Fee Ledger & Control Numbers
          </h3>
          <p className="mt-1 text-sm text-muted-foreground">
            Generate digital fee invoices, attach unique 99-series control numbers, and reconcile mobile money & bank deposits in real time.
          </p>
        </div>

        {/* Term Switcher */}
        <div className="inline-flex rounded-xl border border-border bg-[#F5F5F8] p-1">
          {TERMS.map((t) => (
            <button
              key={t.id}
              onClick={() => setSelectedTerm(t)}
              className={`rounded-lg px-3 py-1.5 text-xs font-semibold transition ${
                selectedTerm.id === t.id
                  ? "bg-white text-[#20243A] shadow-sm"
                  : "text-muted-foreground hover:text-foreground"
              }`}
            >
              {t.label.split(" ")[0]} {t.label.split(" ")[1]}
            </button>
          ))}
        </div>
      </div>

      {/* Metrics Row */}
      <div className="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div className="rounded-xl border border-border bg-[#F5F5F8] p-5">
          <span className="font-mono text-[11px] uppercase tracking-wider text-muted-foreground">
            Total Invoiced
          </span>
          <p className="mt-2 text-2xl font-bold text-[#20243A]">
            TZS {(selectedTerm.invoiced / 1000000).toFixed(1)}M
          </p>
          <span className="mt-1 block text-xs text-muted-foreground">
            Across 1,240 active students
          </span>
        </div>

        <div className="rounded-xl border border-emerald-500/30 bg-emerald-50/50 p-5">
          <span className="font-mono text-[11px] uppercase tracking-wider text-emerald-800">
            Collected Revenue
          </span>
          <p className="mt-2 text-2xl font-bold text-emerald-700">
            TZS {(selectedTerm.collected / 1000000).toFixed(1)}M
          </p>
          <div className="mt-2 flex items-center gap-2">
            <div className="h-2 w-full rounded-full bg-emerald-200">
              <div
                className="h-2 rounded-full bg-emerald-600 transition-all duration-500"
                style={{ width: `${selectedTerm.rate}%` }}
              />
            </div>
            <span className="font-mono text-xs font-bold text-emerald-700">
              {selectedTerm.rate}%
            </span>
          </div>
        </div>

        <div className="rounded-xl border border-rose-500/20 bg-rose-50/50 p-5">
          <span className="font-mono text-[11px] uppercase tracking-wider text-rose-800">
            Outstanding Arrears
          </span>
          <p className="mt-2 text-2xl font-bold text-rose-700">
            TZS {(outstanding / 1000000).toFixed(1)}M
          </p>
          <span className="mt-1 block text-xs text-rose-600">
            Automated SMS reminders sent
          </span>
        </div>

        <div className="rounded-xl border border-[#397FD0]/30 bg-[#397FD0]/5 p-5">
          <span className="font-mono text-[11px] uppercase tracking-wider text-[#397FD0]">
            Bank Reconciliation
          </span>
          <p className="mt-2 text-2xl font-bold text-[#397FD0]">
            100% Match
          </p>
          <span className="mt-1 block text-xs text-muted-foreground">
            CRDB, NMB & M-Pesa API hooks
          </span>
        </div>
      </div>

      {/* Live Reconciled Transaction Table */}
      <div className="mt-8 overflow-hidden rounded-xl border border-border">
        <div className="flex items-center justify-between bg-[#F5F5F8] px-5 py-3 border-b border-border">
          <div className="flex items-center gap-2">
            <span className="h-2 w-2 rounded-full bg-emerald-500 animate-pulse" />
            <span className="font-mono text-xs font-semibold text-[#20243A]">
              Live Automated Payment Ingestion Stream
            </span>
          </div>
          <span className="font-mono text-[11px] text-muted-foreground">
            Bursar Reconciliation Feed
          </span>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm">
            <thead className="border-b border-border bg-white text-[11px] uppercase tracking-wider text-muted-foreground">
              <tr>
                <th className="px-5 py-3 font-mono">Control No.</th>
                <th className="px-5 py-3 font-mono">Student & Class</th>
                <th className="px-5 py-3 font-mono">Channel</th>
                <th className="px-5 py-3 font-mono text-right">Amount</th>
                <th className="px-5 py-3 font-mono text-center">Status</th>
                <th className="px-5 py-3 font-mono text-right">Receipt</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-border bg-white">
              {TRANSACTIONS.map((tx) => (
                <tr key={tx.id} className="transition hover:bg-[#F5F5F8]/70">
                  <td className="px-5 py-3.5 font-mono text-xs font-semibold text-[#792B91]">
                    {tx.controlNo}
                  </td>
                  <td className="px-5 py-3.5">
                    <span className="block font-semibold text-foreground">{tx.student}</span>
                    <span className="text-xs text-muted-foreground">{tx.classLevel}</span>
                  </td>
                  <td className="px-5 py-3.5">
                    <span
                      className={`inline-block rounded-md border px-2 py-0.5 font-mono text-xs font-medium ${tx.channelColor}`}
                    >
                      {tx.channel}
                    </span>
                  </td>
                  <td className="px-5 py-3.5 text-right font-mono font-bold text-foreground">
                    {tx.amount}
                  </td>
                  <td className="px-5 py-3.5 text-center">
                    <span className="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                      ✓ {tx.status}
                    </span>
                  </td>
                  <td className="px-5 py-3.5 text-right">
                    <a
                      href="/login"
                      className="inline-block rounded border border-border px-2.5 py-1 text-xs font-medium text-foreground transition hover:border-[#792B91] hover:text-[#792B91]"
                    >
                      PDF Receipt ↓
                    </a>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
