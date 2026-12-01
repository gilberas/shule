import { useState } from "react";

const VIEWS = [
  {
    id: "overview",
    label: "Administrator",
    role: "SCHOOL OVERVIEW",
    title: "A clearer view of school operations.",
    description: "Review student, attendance, fee and academic records from the administrator dashboard.",
    groups: [
      ["Student records", "Enrolment and class placement"],
      ["Attendance", "Daily and term summaries"],
      ["Fees", "Collected and outstanding records"],
      ["Academic results", "Grades, exams and reports"],
    ],
  },
  {
    id: "students",
    label: "Students",
    role: "STUDENT MANAGEMENT",
    title: "Keep learner information organised.",
    description: "Manage student profiles, admissions, class placement and guardian information.",
    groups: [
      ["Student profile", "Personal and admission details"],
      ["Class placement", "Class and stream"],
      ["Guardian information", "Parent or guardian record"],
      ["Student register", "Search and review records"],
    ],
  },
  {
    id: "teacher",
    label: "Teachers",
    role: "TEACHER WORKSPACE",
    title: "Give teachers a focused place to work.",
    description: "Teacher tools include assigned classes, attendance, marks and timetable access.",
    groups: [
      ["Assigned classes", "Classes and subjects"],
      ["Attendance", "Class roll call"],
      ["Exams and marks", "Enter and review grades"],
      ["Timetable", "View teaching schedule"],
    ],
  },
  {
    id: "attendance",
    label: "Attendance",
    role: "ATTENDANCE RECORDS",
    title: "Record attendance and follow the pattern.",
    description: "Keep daily attendance records and review class or student attendance reports.",
    groups: [
      ["Choose a class", "Select class and stream"],
      ["Mark the register", "Present, absent or excused"],
      ["Review attendance", "Daily and term records"],
      ["Create a report", "Export or print attendance"],
    ],
  },
  {
    id: "finance",
    label: "Finance",
    role: "FEE MANAGEMENT",
    title: "Follow fee records from structure to receipt.",
    description: "Manage fee structures, invoices, recorded payments, receipts and statements.",
    groups: [
      ["Fee structure", "Set school-defined fees"],
      ["Invoice", "Review amount and balance"],
      ["Payment record", "Record method and status"],
      ["Receipt or statement", "Generate a finance document"],
    ],
    note: "Illustrative records only—no payment gateway is represented here.",
  },
  {
    id: "exams",
    label: "Exams & results",
    role: "ACADEMIC RECORDS",
    title: "Bring exams, grades and reports together.",
    description: "Create exams, enter marks, review academic results and generate reports.",
    groups: [
      ["Examination", "Term and subject"],
      ["Marks", "Student grades"],
      ["Class results", "Review performance"],
      ["Report card", "Generate student report"],
    ],
    note: "School grading rules and reporting formats should be verified before use.",
  },
  {
    id: "family",
    label: "Parent & student",
    role: "FAMILY PORTALS",
    title: "Make shared school information easier to reach.",
    description: "Parent and student views can surface results, attendance, fee statements and timetables.",
    groups: [
      ["Academic results", "Results shared by the school"],
      ["Attendance", "Review attendance records"],
      ["Fee statement", "See recorded payments and balances"],
      ["Timetable", "Check the school schedule"],
    ],
  },
];

function PreviewWindow({ view }) {
  return (
    <div className="overflow-hidden rounded-2xl border border-slate-200 bg-[#f7f8fa] shadow-[0_24px_70px_-40px_rgba(15,23,42,.48)]">
      <div className="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 sm:px-5">
        <div className="flex items-center gap-2">
          <span className="h-2.5 w-2.5 rounded-full bg-[#c5c7d0]" />
          <span className="h-2.5 w-2.5 rounded-full bg-[#d9dbe2]" />
          <span className="h-2.5 w-2.5 rounded-full bg-[#e5e7ec]" />
          <span className="ml-2 hidden text-[11px] font-medium text-slate-500 sm:inline">Shule · School workspace</span>
        </div>
        <span className="rounded-full bg-[#f1edf3] px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.12em] text-[#792B91]">
          Example interface
        </span>
      </div>
      <div className="grid min-h-[21rem] sm:grid-cols-[9.5rem_1fr]">
        <aside className="hidden border-r border-slate-200 bg-[#20243A] p-4 text-white sm:block">
          <div className="mb-6 flex items-center gap-2">
            <span className="grid h-7 w-7 place-items-center rounded-lg bg-[#792B91] text-xs font-bold">S</span>
            <span className="text-xs font-semibold">shule.</span>
          </div>
          <p className="px-2 text-[9px] font-bold uppercase tracking-[0.14em] text-white/40">Workspace</p>
          <div className="mt-2 space-y-1">
            {["Overview", "Students", "Academics", "Attendance", "Fees"].map((item, index) => (
              <div
                key={item}
                className={`rounded-md px-2 py-2 text-[10px] ${index === 0 ? "bg-white/10 font-semibold text-white" : "text-white/60"}`}
              >
                {item}
              </div>
            ))}
          </div>
        </aside>
        <div className="p-4 sm:p-5">
          <div className="flex flex-wrap items-start justify-between gap-3">
            <div>
              <p className="text-[9px] font-bold uppercase tracking-[0.16em] text-[#792B91]">{view.role}</p>
              <h3 className="mt-1 text-base font-semibold tracking-tight text-[#20243A] sm:text-lg">{view.title}</h3>
            </div>
            <span className="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[9px] font-medium text-slate-500">Preview only</span>
          </div>
          <p className="mt-2 max-w-xl text-[11px] leading-5 text-slate-500">{view.description}</p>
          <div className="mt-4 grid gap-2 sm:grid-cols-2">
            {view.groups.map(([title, detail], index) => (
              <div key={title} className="flex min-h-[4.25rem] items-start gap-2.5 rounded-xl border border-slate-200 bg-white p-3">
                <span className={`mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-lg text-[9px] font-bold ${index % 3 === 0 ? "bg-[#f1e9f4] text-[#792B91]" : index % 3 === 1 ? "bg-[#e9f1fa] text-[#397FD0]" : "bg-[#e6f5f3] text-[#168b85]"}`}>
                  0{index + 1}
                </span>
                <div>
                  <p className="text-[11px] font-semibold text-[#20243A]">{title}</p>
                  <p className="mt-0.5 text-[10px] leading-4 text-slate-500">{detail}</p>
                </div>
              </div>
            ))}
          </div>
          <p className="mt-3 text-[9px] leading-4 text-slate-400">
            {view.note || "Sample layout only. No school data or live account is connected."}
          </p>
        </div>
      </div>
    </div>
  );
}

export default function HeroShowcase() {
  const [activeId, setActiveId] = useState(VIEWS[0].id);
  const activeView = VIEWS.find((view) => view.id === activeId) || VIEWS[0];

  const handleKeyDown = (event) => {
    const currentIndex = VIEWS.findIndex((view) => view.id === activeId);
    let nextIndex = currentIndex;
    if (event.key === "ArrowRight") nextIndex = (currentIndex + 1) % VIEWS.length;
    if (event.key === "ArrowLeft") nextIndex = (currentIndex - 1 + VIEWS.length) % VIEWS.length;
    if (nextIndex !== currentIndex) {
      event.preventDefault();
      setActiveId(VIEWS[nextIndex].id);
      document.getElementById(`shule-tab-${VIEWS[nextIndex].id}`)?.focus();
    }
  };

  return (
    <div className="rounded-[1.5rem] border border-white/10 bg-white p-3 shadow-[0_32px_90px_-55px_rgba(0,0,0,.8)] sm:p-5 lg:p-6">
      <div className="mb-4 flex flex-wrap items-center justify-between gap-3 px-1">
        <p className="text-xs font-semibold text-[#20243A]">Choose a product area</p>
        <p className="text-[10px] font-medium text-slate-400">Illustrative interface · sample content</p>
      </div>
      <div
        role="tablist"
        aria-label="Shule product areas"
        className="mb-4 flex gap-1.5 overflow-x-auto border-b border-slate-200 pb-3"
        onKeyDown={handleKeyDown}
      >
        {VIEWS.map((view) => (
          <button
            id={`shule-tab-${view.id}`}
            key={view.id}
            type="button"
            role="tab"
            aria-selected={activeId === view.id}
            aria-controls="shule-product-panel"
            tabIndex={activeId === view.id ? 0 : -1}
            onClick={() => setActiveId(view.id)}
            className={`shrink-0 rounded-lg px-3 py-2 text-[11px] font-semibold transition-colors sm:px-3.5 ${
              activeId === view.id
                ? "bg-[#792B91] text-white"
                : "bg-[#f5f5f8] text-slate-600 hover:bg-[#eeeaf1] hover:text-[#20243A]"
            }`}
          >
            {view.label}
          </button>
        ))}
      </div>
      <div id="shule-product-panel" role="tabpanel" aria-labelledby={`shule-tab-${activeId}`}>
        <PreviewWindow view={activeView} />
      </div>
    </div>
  );
}
