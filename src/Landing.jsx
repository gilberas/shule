import { useState } from "react";
import { RegisterCard } from "./components/RegisterCard";
import { LoginModal } from "./components/LoginModal";
import { HeroShowcase } from "./components/HeroShowcase";
import { NectaCalculator } from "./components/NectaCalculator";
import { FinanceVisualization } from "./components/FinanceVisualization";
import { InteractiveMap } from "./components/InteractiveMap";

import heroCampus from "./assets/hero-campus.jpg";
import classroom from "./assets/classroom.jpg";
import lab from "./assets/lab.jpg";
import assembly from "./assets/assembly.jpg";
import headmistress from "./assets/headmistress.jpg";

const LADDER = [
  {
    n: "01",
    local: "Awali",
    en: "Pre-Primary",
    classes: "Baby Class → Pre-Unit",
    badge: "Early Childhood",
    body: "Streamlined daily attendance, guardian records, and developmental milestone tracking for the youngest learners.",
    highlight: "Guardian collection passes",
  },
  {
    n: "02",
    local: "Msingi",
    en: "Primary School",
    classes: "Standard 1 – 7",
    badge: "PSLE Ready",
    body: "Subject marks with standard letter grades, automatic class ranking, and termly report cards exported in one click.",
    highlight: "PSLE mock analytics",
  },
  {
    n: "03",
    local: "Sekondari",
    en: "Ordinary Level (O-Level)",
    classes: "Form 1 – 4",
    badge: "CSEE Alignment",
    body: "Continuous Assessment Tests (CATs), terminal exams, and automatic NECTA-standard points with division calculations (Div I to IV & 0).",
    highlight: "Best 7 subjects algorithm",
  },
  {
    n: "04",
    local: "Sekondari",
    en: "Advanced Level (A-Level)",
    classes: "Form 5 – 6",
    badge: "ACSEE Combinations",
    body: "Support for custom combinations (PCM, PCB, CBG, HKL, HGL, ECA), principal pass tallies, and automated university qualification forecasting.",
    highlight: "Combination-level tracking",
  },
];

const MODULE_TABS = [
  {
    id: "academics",
    label: "Academic Management",
    tag: "Curriculum & Grading",
    title: "Terms, Streams, Combinations and Automatic Report Cards",
    body: "Configure the 2026 academic calendar with three terms, define class levels and streams, and assign subject teachers. Mark entry calculates terminal percentages, class positions, and printable PDF report cards instantly.",
    features: [
      "3-Term calendar with custom holiday schedules",
      "Automatic NECTA grading bands & points calculation",
      "One-click batch PDF report card compilation",
      "A-Level custom combination mapping per student",
    ],
    image: classroom,
    stat: "100%",
    statLabel: "NECTA Compliant",
  },
  {
    id: "attendance",
    label: "Digital Attendance",
    tag: "Morning Roll Call",
    title: "Every Morning Register, Synchronized with Guardians",
    body: "Class teachers mark stream registers in under 60 seconds from smartphones or computers. As soon as roll call closes, absent student guardians receive an automated Swahili or English SMS alert.",
    features: [
      "Stream-by-stream rapid roll call interface",
      "Instant SMS alert to parents for unexcused absence",
      "Monthly and annual attendance percentage audits",
      "Integrated health clinic & sick-bay leave notes",
    ],
    image: assembly,
    stat: "< 60s",
    statLabel: "Class Register Time",
  },
  {
    id: "finance",
    label: "Fee Collection",
    tag: "Control Numbers & Banks",
    title: "Transparent Accounting with Automated Reconciliation",
    body: "Generate termly fee invoices with unique control numbers. Payments made through M-Pesa, Airtel Money, Tigo Pesa, CRDB, or NMB reconcile automatically into student ledgers without paper receipts.",
    features: [
      "Unique 99-series control numbers per invoice",
      "Instant mobile money (M-Pesa, Airtel, Tigo) push updates",
      "Bursar fee arrears tracking and SMS reminders",
      "Direct export of financial audits and revenue statements",
    ],
    image: heroCampus,
    stat: "94%",
    statLabel: "Average Fee Recovery",
  },
  {
    id: "examination",
    label: "Examination Board",
    tag: "Analytics & Ranking",
    title: "Turn Raw Marks into Institutional Academic Intelligence",
    body: "From monthly Continuous Assessment Tests (CATs) to zonal mock examinations, evaluate subject teacher performance, pinpoint struggling topics, and benchmark streams against regional standards.",
    features: [
      "Subject teacher grade distribution analytics",
      "Class average and top 10 scholar rankings",
      "Subject pass rate comparison charts",
      "Official NECTA registration data export",
    ],
    image: lab,
    stat: "35+",
    statLabel: "Subjects Supported",
  },
];

const ROLES = [
  {
    role: "Head of School & Principals",
    focus: "Institutional Command",
    desc: "A comprehensive executive dashboard monitoring student headcount, teacher attendance, fee collection velocity, and academic division trends across all classes.",
    perk: "Complete school oversight at a glance",
  },
  {
    role: "Academic Masters & Teachers",
    focus: "Instruction & Evaluation",
    desc: "Effortlessly record marks, generate timetable schedules, track syllabus completion, and print report cards without burning midnight oil on manual calculators.",
    perk: "Saves 15+ hours per exam cycle",
  },
  {
    role: "Bursars & Accountants",
    focus: "Financial Governance",
    desc: "Eliminate fake bank pay-in slips and endless queues. Live mobile money and bank feed reconciliation ensures every single shilling is accounted for.",
    perk: "Zero reconciliation discrepancy",
  },
  {
    role: "Parents & Guardians",
    focus: "Direct Transparency",
    desc: "Receive real-time morning absence alerts on your phone (+255), check termly report cards online, and pay school fees securely using standard mobile money control numbers.",
    perk: "Real-time peace of mind",
  },
];

const TESTIMONIALS = [
  {
    quote:
      "Before TSMS, compiling terminal report cards for 850 students took our teachers three full weeks of manual math. Now, divisions, positions, and printable PDF cards are ready the same afternoon exams conclude.",
    author: "Mwl. Grace Mchome",
    role: "Headmistress",
    institution: "Neema Secondary & Primary School, Dar es Salaam",
    image: headmistress,
  },
  {
    quote:
      "The automatic SMS absence notification has transformed our parent partnership. When a student doesn't arrive by 8:00 AM, the parent knows immediately. Attendance rose from 88% to 97% in one term.",
    author: "Hashim Rashidi",
    role: "Academic Master",
    institution: "Meru Science Academy, Arusha",
    image: null,
  },
  {
    quote:
      "Tracking fee control numbers through M-Pesa and CRDB directly in the system eliminated unverified paper slips completely. Our bursar's office closed Term 1 with zero unallocated funds.",
    author: "Flora Mmari",
    role: "Chief Bursar",
    institution: "St. Augustine Comprehensive, Mwanza",
    image: null,
  },
];

export default function Landing() {
  const [loginOpen, setLoginOpen] = useState(false);
  const [activeModule, setActiveModule] = useState(MODULE_TABS[0].id);

  const selectedModule =
    MODULE_TABS.find((m) => m.id === activeModule) ?? MODULE_TABS[0];

  return (
    <div className="min-h-screen bg-[#F5F5F8] text-[#20243A] selection:bg-[#792B91] selection:text-white">
      {/* Editorial Navigation Header */}
      <header className="sticky top-0 z-40 border-b border-border bg-white/90 backdrop-blur-md">
        <nav className="mx-auto flex max-w-7xl items-center justify-between px-5 py-3.5 lg:px-8">
          {/* Brand Logo */}
          <a href="#top" className="flex items-center gap-3 group">
            <span className="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-[#792B91] to-[#397FD0] font-bold text-lg text-white shadow-md shadow-[#792B91]/20 transition group-hover:scale-105">
              T
            </span>
            <div className="min-w-0">
              <span className="block font-bold text-lg leading-none tracking-tight text-[#20243A]">
                TSMS
              </span>
              <span className="block font-mono text-[10px] uppercase tracking-widest text-[#792B91] font-semibold">
                Tanzania Education System
              </span>
            </div>
          </a>

          {/* Nav links */}
          <div className="hidden items-center gap-1 lg:flex">
            {[
              ["Education Ladder", "#ladder"],
              ["Platform Modules", "#modules"],
              ["NECTA Simulator", "#necta"],
              ["Fee Governance", "#finance"],
              ["National Footprint", "#footprint"],
              ["Roles", "#roles"],
            ].map(([label, href]) => (
              <a
                key={href}
                href={href}
                className="rounded-lg px-3.5 py-2 text-xs font-semibold text-muted-foreground transition hover:bg-[#F5F5F8] hover:text-[#20243A]"
              >
                {label}
              </a>
            ))}
          </div>

          {/* Action CTAs */}
          <div className="flex items-center gap-2.5">
            <button
              onClick={() => setLoginOpen(true)}
              className="rounded-xl border border-border bg-white px-4 py-2 text-xs font-bold text-[#20243A] shadow-sm transition hover:border-[#792B91] hover:text-[#792B91]"
            >
              Sign In
            </button>
            <a
              href="/register"
              className="rounded-xl bg-[#792B91] px-4 py-2 text-xs font-bold text-white shadow-md shadow-[#792B91]/25 transition hover:bg-[#5B1E6F]"
            >
              Get Started
            </a>
          </div>
        </nav>
      </header>

      <main id="top">
        {/* HERO SECTION */}
        <section className="relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-32">
          {/* Subtle ambient lighting */}
          <div className="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 h-[500px] w-full max-w-7xl bg-gradient-to-b from-[#792B91]/10 via-[#397FD0]/5 to-transparent blur-3xl" />

          <div className="mx-auto max-w-7xl px-5 lg:px-8">
            {/* Top Eyebrow */}
            <div className="flex flex-wrap items-center justify-center gap-2 text-center">
              <span className="inline-flex items-center gap-2 rounded-full border border-[#792B91]/20 bg-[#792B91]/10 px-3.5 py-1 text-xs font-bold text-[#792B91]">
                <span className="h-2 w-2 rounded-full bg-[#792B91] animate-pulse" />
                Designed for Primary & Secondary Schools in Tanzania
              </span>
              <span className="hidden sm:inline-block font-mono text-xs text-muted-foreground">
                ● Compliant with NECTA & Tamisemi Curriculum
              </span>
            </div>

            {/* Editorial Headline */}
            <div className="mx-auto mt-6 max-w-4xl text-center">
              <h1 className="text-4xl font-extrabold tracking-tight sm:text-6xl lg:text-7xl leading-[1.08] text-[#20243A]">
                One Platform. Every School. <br />
                <span className="bg-gradient-to-r from-[#792B91] via-[#397FD0] to-[#169F99] bg-clip-text text-transparent">
                  A Smarter Way to Educate.
                </span>
              </h1>
              <p className="mx-auto mt-6 max-w-2xl text-base text-muted-foreground sm:text-lg leading-relaxed">
                Transform how your school operates. Manage students, academics, attendance, finances, and parent communication through one intelligent school management platform built for the Tanzanian education system.
              </p>

              {/* Action Buttons */}
              <div className="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a
                  href="/register"
                  className="rounded-xl bg-[#792B91] px-7 py-3.5 text-sm font-bold text-white shadow-xl shadow-[#792B91]/30 transition hover:bg-[#5B1E6F] hover:scale-[1.02]"
                >
                  Get Started →
                </a>
                <a
                  href="#modules"
                  className="rounded-xl border border-border bg-white px-7 py-3.5 text-sm font-bold text-[#20243A] shadow-sm transition hover:border-[#397FD0] hover:text-[#397FD0]"
                >
                  Explore the Platform
                </a>
                <button
                  onClick={() => setLoginOpen(true)}
                  className="rounded-xl bg-[#20243A] px-7 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-[#282D48]"
                >
                  Direct Portal Login
                </button>
              </div>

              {/* Verified Trust Badges */}
              <div className="mt-10 grid grid-cols-2 gap-4 border-t border-border/80 pt-6 sm:grid-cols-4">
                {[
                  { title: "Awali → Form 6", desc: "Unified Academic Ladder" },
                  { title: "NECTA Compliant", desc: "CSEE & ACSEE Automatic Points" },
                  { title: "99-Series Control No.", desc: "Mobile Money & Bank Ready" },
                  { title: "+255 SMS Alerts", desc: "Instant Guardian Roll Call" },
                ].map((item) => (
                  <div key={item.title} className="text-center">
                    <p className="font-bold text-sm text-[#20243A]">{item.title}</p>
                    <p className="font-mono text-[11px] text-muted-foreground mt-0.5">{item.desc}</p>
                  </div>
                ))}
              </div>
            </div>

            {/* Hero Interactive 3D Showcase */}
            <div className="mt-14">
              <HeroShowcase />
            </div>
          </div>
        </section>

        {/* SECTION: TANZANIAN EDUCATION LADDER */}
        <section id="ladder" className="border-y border-border bg-white py-20 lg:py-28">
          <div className="mx-auto max-w-7xl px-5 lg:px-8">
            <div className="flex flex-col justify-between gap-4 md:flex-row md:items-end">
              <div>
                <span className="font-mono text-xs uppercase tracking-widest text-[#792B91] font-bold">
                  Ngazi za Elimu · Educational Ladder
                </span>
                <h2 className="mt-2 text-3xl font-extrabold text-[#20243A] sm:text-4xl">
                  Built for the Complete Tanzanian School Journey
                </h2>
              </div>
              <p className="max-w-md text-sm text-muted-foreground leading-relaxed">
                A learner maintains one unbroken digital dossier from their first day in Pre-Unit through their final ACSEE Form 6 national examinations.
              </p>
            </div>

            <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
              {LADDER.map((lvl) => (
                <div
                  key={lvl.n}
                  className="group relative flex flex-col justify-between rounded-2xl border border-border bg-[#F5F5F8] p-6 transition duration-300 hover:border-[#792B91] hover:bg-white hover:shadow-xl"
                >
                  <div>
                    <div className="flex items-center justify-between">
                      <span className="font-mono text-xs font-bold text-[#792B91]">
                        Phase {lvl.n}
                      </span>
                      <span className="rounded-md bg-white px-2 py-0.5 font-mono text-[10px] font-semibold text-muted-foreground shadow-sm">
                        {lvl.badge}
                      </span>
                    </div>

                    <h3 className="mt-4 text-2xl font-bold text-[#20243A] group-hover:text-[#792B91] transition">
                      {lvl.local}
                    </h3>
                    <p className="text-xs font-semibold text-[#397FD0]">
                      {lvl.en} · {lvl.classes}
                    </p>

                    <p className="mt-4 text-sm leading-relaxed text-muted-foreground">
                      {lvl.body}
                    </p>
                  </div>

                  <div className="mt-6 border-t border-border/80 pt-4">
                    <span className="inline-flex items-center gap-1.5 font-mono text-[11px] font-semibold text-[#169F99]">
                      ✓ {lvl.highlight}
                    </span>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* SECTION: INTERACTIVE MODULE EXPLORER */}
        <section id="modules" className="py-20 lg:py-28">
          <div className="mx-auto max-w-7xl px-5 lg:px-8">
            <div className="text-center">
              <span className="font-mono text-xs uppercase tracking-widest text-[#169F99] font-bold">
                Platform Architecture
              </span>
              <h2 className="mt-2 text-3xl font-extrabold text-[#20243A] sm:text-4xl">
                Every Module Interconnected in One Engine
              </h2>
              <p className="mx-auto mt-3 max-w-2xl text-sm text-muted-foreground">
                No fragmented spreadsheets, duplicate data entry, or disconnected software. Explore the core systems keeping school operations smooth.
              </p>
            </div>

            {/* Module Picker */}
            <div className="mt-10 flex flex-wrap justify-center gap-2 border-b border-border pb-4">
              {MODULE_TABS.map((mod) => (
                <button
                  key={mod.id}
                  onClick={() => setActiveModule(mod.id)}
                  className={`rounded-xl px-5 py-3 text-xs font-bold transition ${
                    activeModule === mod.id
                      ? "bg-[#792B91] text-white shadow-md shadow-[#792B91]/25"
                      : "bg-white text-muted-foreground hover:bg-[#F5F5F8] hover:text-[#20243A]"
                  }`}
                >
                  {mod.label}
                </button>
              ))}
            </div>

            {/* Active Module Stage */}
            <div className="mt-8 grid gap-8 rounded-3xl border border-border bg-white p-7 shadow-xl lg:grid-cols-12 lg:items-center lg:p-12">
              <div className="space-y-6 lg:col-span-6">
                <div>
                  <span className="inline-block rounded-md bg-[#397FD0]/10 px-2.5 py-1 font-mono text-xs font-semibold text-[#397FD0]">
                    {selectedModule.tag}
                  </span>
                  <h3 className="mt-3 text-2xl font-bold text-[#20243A] sm:text-3xl">
                    {selectedModule.title}
                  </h3>
                </div>

                <p className="text-sm leading-relaxed text-muted-foreground sm:text-base">
                  {selectedModule.body}
                </p>

                <ul className="space-y-3 border-t border-border pt-4">
                  {selectedModule.features.map((feat) => (
                    <li key={feat} className="flex items-start gap-3 text-sm font-medium text-[#20243A]">
                      <span className="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-[#169F99]/15 text-xs font-bold text-[#169F99]">
                        ✓
                      </span>
                      {feat}
                    </li>
                  ))}
                </ul>

                <div className="flex items-center gap-6 border-t border-border pt-4">
                  <div>
                    <span className="block font-extrabold text-3xl text-[#792B91]">
                      {selectedModule.stat}
                    </span>
                    <span className="font-mono text-xs text-muted-foreground">
                      {selectedModule.statLabel}
                    </span>
                  </div>
                  <a
                    href="/register"
                    className="inline-flex items-center gap-1.5 text-xs font-bold text-[#397FD0] hover:underline"
                  >
                    Activate module for your school →
                  </a>
                </div>
              </div>

              {/* Module Visual & Register Card Overlay */}
              <div className="relative lg:col-span-6">
                <div className="overflow-hidden rounded-2xl border border-border shadow-lg">
                  <img
                    src={selectedModule.image}
                    alt={selectedModule.title}
                    className="h-80 w-full object-cover transition duration-500 hover:scale-105"
                  />
                </div>
                {selectedModule.id === "attendance" && (
                  <div className="relative -mt-20 ml-auto w-[92%] sm:w-[85%] z-10">
                    <RegisterCard />
                  </div>
                )}
              </div>
            </div>
          </div>
        </section>

        {/* SECTION: INTERACTIVE NECTA DIVISION CALCULATOR */}
        <section id="necta" className="border-t border-border bg-[#20243A] py-20 lg:py-28 text-white">
          <div className="mx-auto max-w-7xl px-5 lg:px-8">
            <div className="max-w-3xl">
              <span className="font-mono text-xs uppercase tracking-widest text-[#169F99] font-bold">
                Academic Intelligence Engine
              </span>
              <h2 className="mt-2 text-3xl font-extrabold text-white sm:text-4xl">
                Real-Time NECTA Grading & Division Calculation
              </h2>
              <p className="mt-3 text-sm text-white/70 leading-relaxed sm:text-base">
                Try the interactive simulation below. In TSMS, teachers enter raw exam percentages, and the engine automatically derives letter grades (A–F), point weights, the candidate's best 7 subjects, and the final CSEE or ACSEE Division standings.
              </p>
            </div>

            <div className="mt-10">
              <NectaCalculator />
            </div>
          </div>
        </section>

        {/* SECTION: FINANCIAL VISUALIZATION & CONTROL NUMBERS */}
        <section id="finance" className="py-20 lg:py-28 bg-white border-b border-border">
          <div className="mx-auto max-w-7xl px-5 lg:px-8">
            <div className="max-w-3xl">
              <span className="font-mono text-xs uppercase tracking-widest text-[#792B91] font-bold">
                Financial Sovereignty & GePG
              </span>
              <h2 className="mt-2 text-3xl font-extrabold text-[#20243A] sm:text-4xl">
                Every Shilling Accounted For. Zero Fake Pay-In Slips.
              </h2>
              <p className="mt-3 text-sm text-muted-foreground leading-relaxed sm:text-base">
                Bursars no longer spend weeks cross-referencing bank deposit slips with student registers. TSMS provides individual control numbers, instant mobile money feeds, and automated PDF receipt dispatch.
              </p>
            </div>

            <div className="mt-10">
              <FinanceVisualization />
            </div>
          </div>
        </section>

        {/* SECTION: NATIONWIDE GEOGRAPHIC REACH */}
        <section id="footprint" className="py-20 lg:py-28 bg-[#F5F5F8]">
          <div className="mx-auto max-w-7xl px-5 lg:px-8">
            <div className="text-center">
              <span className="font-mono text-xs uppercase tracking-widest text-[#397FD0] font-bold">
                National Geographic Footprint
              </span>
              <h2 className="mt-2 text-3xl font-extrabold text-[#20243A] sm:text-4xl">
                Serving Institutions Across Every Zone of Tanzania
              </h2>
              <p className="mx-auto mt-3 max-w-2xl text-sm text-muted-foreground">
                From coastal secondary schools in Dar es Salaam and Tanga to boarding institutions in Arusha, Kilimanjaro, and the Lake Zone.
              </p>
            </div>

            <div className="mt-12">
              <InteractiveMap />
            </div>
          </div>
        </section>

        {/* SECTION: ROLE-BASED EXPERIENCE */}
        <section id="roles" className="border-t border-border bg-white py-20 lg:py-28">
          <div className="mx-auto max-w-7xl px-5 lg:px-8">
            <div className="text-center">
              <span className="font-mono text-xs uppercase tracking-widest text-[#792B91] font-bold">
                Tailored Stakeholder Portals
              </span>
              <h2 className="mt-2 text-3xl font-extrabold text-[#20243A] sm:text-4xl">
                Built Around How Each Role Actually Works
              </h2>
              <p className="mx-auto mt-3 max-w-2xl text-sm text-muted-foreground">
                One unified database with role-specific views. Everyone accesses exactly what they need without cognitive clutter.
              </p>
            </div>

            <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
              {ROLES.map((r) => (
                <div
                  key={r.role}
                  className="flex flex-col justify-between rounded-2xl border border-border bg-[#F5F5F8] p-6 transition duration-300 hover:border-[#397FD0] hover:bg-white hover:shadow-xl"
                >
                  <div>
                    <span className="font-mono text-xs font-bold text-[#397FD0]">
                      {r.focus}
                    </span>
                    <h4 className="mt-2 text-xl font-bold text-[#20243A]">
                      {r.role}
                    </h4>
                    <p className="mt-3 text-sm leading-relaxed text-muted-foreground">
                      {r.desc}
                    </p>
                  </div>
                  <div className="mt-6 border-t border-border/70 pt-4">
                    <span className="font-mono text-xs font-semibold text-[#169F99]">
                      ✓ {r.perk}
                    </span>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* SECTION: INSTITUTIONAL TESTIMONIALS */}
        <section className="border-t border-border bg-[#F5F5F8] py-20 lg:py-28">
          <div className="mx-auto max-w-7xl px-5 lg:px-8">
            <div className="text-center">
              <span className="font-mono text-xs uppercase tracking-widest text-[#169F99] font-bold">
                Field Perspectives
              </span>
              <h2 className="mt-2 text-3xl font-extrabold text-[#20243A] sm:text-4xl">
                Endorsed by Tanzanian Educational Leaders
              </h2>
            </div>

            <div className="mt-12 grid gap-6 md:grid-cols-3">
              {TESTIMONIALS.map((t, idx) => (
                <div
                  key={idx}
                  className="flex flex-col justify-between rounded-2xl border border-border bg-white p-7 shadow-sm transition hover:shadow-lg"
                >
                  <p className="text-sm leading-relaxed text-[#20243A] italic">
                    "{t.quote}"
                  </p>
                  <div className="mt-6 flex items-center gap-3 border-t border-border pt-4">
                    {t.image ? (
                      <img
                        src={t.image}
                        alt={t.author}
                        className="h-11 w-11 rounded-full object-cover border border-border"
                      />
                    ) : (
                      <div className="grid h-11 w-11 place-items-center rounded-full bg-[#792B91]/10 font-bold text-sm text-[#792B91]">
                        {t.author.charAt(0)}
                      </div>
                    )}
                    <div>
                      <p className="font-bold text-sm text-[#20243A]">{t.author}</p>
                      <p className="text-xs text-muted-foreground">
                        {t.role} · {t.institution}
                      </p>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* SECTION: FINAL CALL TO ACTION */}
        <section className="relative overflow-hidden bg-[#20243A] py-20 text-white lg:py-28">
          <div className="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-[#792B91]/30 blur-3xl" />
          <div className="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-[#397FD0]/30 blur-3xl" />

          <div className="relative mx-auto max-w-4xl px-5 text-center lg:px-8">
            <span className="font-mono text-xs uppercase tracking-widest text-[#169F99] font-bold">
              Digital Transformation Today
            </span>
            <h2 className="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl text-white">
              Your School Deserves a Smarter Way to Work.
            </h2>
            <p className="mx-auto mt-6 max-w-2xl text-base text-white/75 sm:text-lg leading-relaxed">
              Bring your school's academic, administrative, and financial operations together in one connected platform. Set up your academic year and import your student register today.
            </p>

            <div className="mt-10 flex flex-wrap items-center justify-center gap-4">
              <a
                href="/register"
                className="rounded-xl bg-[#792B91] px-8 py-4 text-sm font-bold text-white shadow-2xl shadow-[#792B91]/50 transition hover:bg-[#5B1E6F] hover:scale-105"
              >
                Register Your School Now →
              </a>
              <button
                onClick={() => setLoginOpen(true)}
                className="rounded-xl border border-white/20 bg-white/10 px-8 py-4 text-sm font-bold text-white backdrop-blur-sm transition hover:bg-white/20"
              >
                Sign In to Existing Portal
              </button>
            </div>

            <p className="mt-6 font-mono text-xs text-white/50">
              Zero upfront hardware needed · Runs on any smartphone, tablet, or browser
            </p>
          </div>
        </section>
      </main>

      {/* Comprehensive Footer */}
      <footer className="border-t border-border bg-[#1B1F33] text-white">
        <div className="mx-auto max-w-7xl px-5 py-16 lg:px-8">
          <div className="grid gap-10 md:grid-cols-2 lg:grid-cols-5">
            {/* Col 1: Brand & Mission */}
            <div className="lg:col-span-2 space-y-4">
              <div className="flex items-center gap-2.5">
                <span className="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-[#792B91] to-[#397FD0] font-bold text-base text-white">
                  T
                </span>
                <span className="font-bold text-xl tracking-tight text-white">
                  TSMS
                </span>
              </div>
              <p className="max-w-sm text-sm text-white/70 leading-relaxed">
                Tanzania School Management System — the premier educational technology operating environment designed specifically for Tanzanian nursery, primary, and secondary institutions.
              </p>
              <div className="flex items-center gap-3 pt-2">
                <span className="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-3 py-1 font-mono text-xs text-emerald-300 border border-emerald-500/20">
                  <span className="h-2 w-2 rounded-full bg-emerald-400 animate-pulse" />
                  Systems Operational
                </span>
              </div>
            </div>

            {/* Col 2: Modules */}
            <div>
              <p className="font-mono text-xs uppercase tracking-wider text-[#792B91] font-bold">
                Core Modules
              </p>
              <ul className="mt-4 space-y-2.5 text-xs text-white/70">
                <li><a href="#modules" className="hover:text-white transition">Student Admissions</a></li>
                <li><a href="#modules" className="hover:text-white transition">Morning Roll Call & SMS</a></li>
                <li><a href="#necta" className="hover:text-white transition">NECTA CSEE / ACSEE Engine</a></li>
                <li><a href="#finance" className="hover:text-white transition">Control Number Invoicing</a></li>
                <li><a href="#modules" className="hover:text-white transition">Hostel & Transportation</a></li>
              </ul>
            </div>

            {/* Col 3: Stakeholders */}
            <div>
              <p className="font-mono text-xs uppercase tracking-wider text-[#397FD0] font-bold">
                Stakeholders
              </p>
              <ul className="mt-4 space-y-2.5 text-xs text-white/70">
                <li><a href="/login" className="hover:text-white transition">Super Admin & Headmasters</a></li>
                <li><a href="/login" className="hover:text-white transition">Class & Subject Teachers</a></li>
                <li><a href="/login" className="hover:text-white transition">Bursars & Accountants</a></li>
                <li><a href="/login" className="hover:text-white transition">Parents & Guardians</a></li>
                <li><a href="/login" className="hover:text-white transition">Student Portal</a></li>
              </ul>
            </div>

            {/* Col 4: Regional Contact */}
            <div>
              <p className="font-mono text-xs uppercase tracking-wider text-[#169F99] font-bold">
                Tanzania Support
              </p>
              <ul className="mt-4 space-y-2.5 text-xs text-white/70">
                <li>Dar es Salaam & Arusha Hubs</li>
                <li>Phone: +255 712 345 678</li>
                <li>Email: support@tsms.co.tz</li>
                <li>Mon – Sat: 07:00 – 18:00 EAT</li>
              </ul>
            </div>
          </div>

          <div className="mt-12 flex flex-col justify-between items-center gap-4 border-t border-white/10 pt-8 sm:flex-row text-xs text-white/50">
            <p>© 2026 TSMS · Tanzania School Management System. All rights reserved.</p>
            <div className="flex gap-6">
              <a href="#" className="hover:text-white transition">Privacy Policy</a>
              <a href="#" className="hover:text-white transition">Terms of Service</a>
              <a href="#" className="hover:text-white transition">Security Audit</a>
            </div>
          </div>
        </div>
      </footer>

      {/* Login Modal with direct Laravel authentication */}
      <LoginModal open={loginOpen} onClose={() => setLoginOpen(false)} />
    </div>
  );
}
