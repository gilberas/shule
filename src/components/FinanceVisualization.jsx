import { useState } from "react";

const VIEWS = [
  { id: "structure", label: "Fee structure" },
  { id: "invoice", label: "Invoice & balance" },
  { id: "payment", label: "Payment record" },
  { id: "documents", label: "Receipts & reports" },
];

const METHODS = ["Cash", "Bank transfer", "Cheque", "Card", "Online"];

function DetailRow({ label, value, tone = "default" }) {
  const toneClass = tone === "green" ? "text-[#168b85]" : "text-[#20243A]";
  return (
    <div className="flex items-center justify-between gap-4 border-b border-slate-100 py-3 last:border-0">
      <span className="text-xs text-slate-500">{label}</span>
      <span className={`text-right text-xs font-semibold ${toneClass}`}>{value}</span>
    </div>
  );
}

export function FinanceVisualization() {
  const [activeView, setActiveView] = useState("structure");
  const [method, setMethod] = useState(METHODS[0]);

  return (
    <div className="overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white shadow-[0_24px_70px_-48px_rgba(32,36,58,.42)]">
      <div className="flex flex-col justify-between gap-5 border-b border-slate-200 p-5 sm:p-7 lg:flex-row lg:items-end">
        <div className="max-w-2xl">
          <p className="text-[10px] font-bold uppercase tracking-[0.17em] text-[#169F99]">Finance workspace · illustrative preview</p>
          <h3 className="mt-2 text-2xl font-semibold tracking-tight text-[#20243A] sm:text-3xl">Follow a fee record from setup to report.</h3>
          <p className="mt-2 text-sm leading-6 text-slate-500">The app supports fee structures, invoices, recorded payments, receipts and fee statements.</p>
        </div>
        <div role="tablist" aria-label="Finance workflow" className="flex max-w-full gap-1 overflow-x-auto rounded-xl bg-[#f5f5f8] p-1">
          {VIEWS.map((view) => (
            <button
              key={view.id}
              type="button"
              role="tab"
              aria-selected={activeView === view.id}
              onClick={() => setActiveView(view.id)}
              className={`shrink-0 rounded-lg px-3 py-2 text-[10px] font-semibold transition-colors sm:text-[11px] ${
                activeView === view.id ? "bg-white text-[#20243A] shadow-sm" : "text-slate-500 hover:text-[#20243A]"
              }`}
            >
              {view.label}
            </button>
          ))}
        </div>
      </div>

      <div className="grid gap-6 p-5 sm:p-7 lg:grid-cols-[0.86fr_1.14fr]">
        <div className="rounded-2xl bg-[#20243A] p-5 text-white sm:p-6">
          <div className="flex items-start justify-between gap-3">
            <div>
              <p className="text-[9px] font-bold uppercase tracking-[0.16em] text-[#8be0d9]">
                {VIEWS.find((view) => view.id === activeView)?.label}
              </p>
              <h4 className="mt-2 text-lg font-semibold">
                {activeView === "structure" && "Set the school’s fee schedule"}
                {activeView === "invoice" && "Review an invoice"}
                {activeView === "payment" && "Record a payment"}
                {activeView === "documents" && "Create a finance document"}
              </h4>
            </div>
            <span className="rounded-lg border border-white/15 px-2.5 py-1 text-[9px] font-medium text-white/55">Preview</span>
          </div>

          {activeView === "structure" && (
            <div className="mt-5 space-y-2">
              {["Tuition", "Meals", "Transport", "Other school fees"].map((item) => (
                <div key={item} className="flex items-center justify-between rounded-lg bg-white/7 px-3 py-2.5">
                  <span className="text-xs text-white/80">{item}</span>
                  <span className="text-[10px] font-semibold text-white/50">Set by school</span>
                </div>
              ))}
            </div>
          )}
          {activeView === "invoice" && (
            <div className="mt-5 rounded-xl border border-white/10 bg-white/5 p-4">
              <p className="text-[10px] text-white/50">Student invoice · sample layout</p>
              <div className="mt-4 space-y-1">
                <DetailRow label="Fee items" value="School-defined" />
                <DetailRow label="Amount due" value="TZS —" />
                <DetailRow label="Payments recorded" value="TZS —" tone="green" />
                <DetailRow label="Balance" value="TZS —" />
              </div>
            </div>
          )}
          {activeView === "payment" && (
            <div className="mt-5 rounded-xl border border-white/10 bg-white/5 p-4">
              <label htmlFor="payment-method" className="text-[10px] text-white/60">Payment method recorded</label>
              <select
                id="payment-method"
                value={method}
                onChange={(event) => setMethod(event.target.value)}
                className="mt-2 w-full rounded-lg border border-white/15 bg-[#292d43] px-3 py-2.5 text-xs text-white outline-none focus:border-[#8be0d9]"
              >
                {METHODS.map((item) => <option key={item}>{item}</option>)}
              </select>
              <div className="mt-4 space-y-1">
                <DetailRow label="Amount" value="TZS —" />
                <DetailRow label="Status" value="Recorded by the school" tone="green" />
                <DetailRow label="Receipt" value="Available in account" />
              </div>
            </div>
          )}
          {activeView === "documents" && (
            <div className="mt-5 grid gap-2">
              {["Receipt", "Invoice", "Fee statement", "Payment report"].map((item) => (
                <div key={item} className="flex items-center justify-between rounded-lg border border-white/10 bg-white/5 px-3 py-3">
                  <span className="text-xs text-white/85">{item}</span>
                  <span className="text-[10px] font-semibold text-[#8be0d9]">PDF report</span>
                </div>
              ))}
            </div>
          )}
          <p className="mt-4 text-[9px] leading-4 text-white/45">
            Example UI only. It does not process payments or connect to a payment provider.
          </p>
        </div>

        <div className="flex flex-col justify-center rounded-2xl bg-[#f7f8fa] p-5 sm:p-7">
          <p className="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">From setup to records</p>
          <div className="mt-5 space-y-4">
            {[
              ["01", "Set fee structures", "Define fees by class or school policy."],
              ["02", "Review invoices", "See amounts, payments and outstanding balances."],
              ["03", "Record payments", "Choose a supported record method and update status."],
              ["04", "Generate reports", "Create receipts, invoices, statements and exports."],
            ].map(([number, title, text]) => (
              <div key={number} className="flex gap-3">
                <span className="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-white text-[9px] font-bold text-[#792B91] shadow-sm">{number}</span>
                <div>
                  <p className="text-xs font-semibold text-[#20243A]">{title}</p>
                  <p className="mt-1 text-[11px] leading-5 text-slate-500">{text}</p>
                </div>
              </div>
            ))}
          </div>
          <div className="mt-6 rounded-xl border border-[#e8dced] bg-white px-4 py-3">
            <p className="text-[10px] font-semibold text-[#792B91]">Important distinction</p>
            <p className="mt-1 text-[10px] leading-4 text-slate-500">
              Payment method records are not proof of a live bank or mobile-money gateway. No gateway integration is represented in this preview.
            </p>
          </div>
        </div>
      </div>
    </div>
  );
}
