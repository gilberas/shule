import { useEffect, useState } from "react";
import HeroShowcase from "./components/HeroShowcase";
import { FinanceVisualization } from "./components/FinanceVisualization";
import { InteractiveMap } from "./components/InteractiveMap";
import { NectaCalculator } from "./components/NectaCalculator";
import assembly from "./assets/assembly.webp";
import classroom from "./assets/classroom.webp";
import headmistress from "./assets/headmistress.webp";
import lab from "./assets/lab.webp";
import "./landing.css";

const NAV_ITEMS = [
  { label: "Home", href: "#top", id: "top" },
  { label: "Features", href: "#features", id: "features" },
  { label: "Solutions", href: "#roles", id: "roles" },
  { label: "How it works", href: "#journey", id: "journey" },
  { label: "About", href: "#about", id: "about" },
  { label: "Contact", href: "#contact", id: "contact" },
];

const SCHOOL_STAGES = [
  { number: "01", local: "Awali", level: "Pre-primary", classes: "Early learning" },
  { number: "02", local: "Msingi", level: "Primary", classes: "Standard 1–7" },
  { number: "03", local: "Sekondari", level: "Ordinary secondary", classes: "Form 1–4" },
  { number: "04", local: "Sekondari ya juu", level: "Advanced secondary", classes: "Form 5–6" },
];

function ArrowIcon() {
  return (
    <svg aria-hidden="true" viewBox="0 0 20 20" className="h-4 w-4" fill="none">
      <path d="M3.75 10h12.5m-5-5 5 5-5 5" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round" />
    </svg>
  );
}

function BrandMark({ light = false }) {
  return (
    <a href="#top" className={`shule-brand ${light ? "shule-brand-light" : ""}`} aria-label="Shule home">
      <span className="shule-brand-mark" aria-hidden="true">S</span>
      <span className="shule-brand-word">shule<span>.</span></span>
    </a>
  );
}

function PhonePreview() {
  return (
    <div className="phone-frame" aria-label="Illustrative parent and student portal preview">
      <div className="phone-speaker" aria-hidden="true" />
      <div className="phone-screen">
        <div className="flex items-center justify-between">
          <span className="text-[11px] font-bold text-[#792B91]">shule.</span>
          <span className="text-[10px] text-slate-500">Portal preview</span>
        </div>
        <div className="mt-5 rounded-xl bg-[#F5F5F8] p-3">
          <p className="text-[10px] uppercase tracking-wide text-slate-500">Student record</p>
          <p className="mt-1 text-sm font-semibold text-[#20243A]">School updates, together</p>
          <p className="mt-1 text-[11px] text-slate-500">A simple view of the information your school shares.</p>
        </div>
        <div className="mt-3 space-y-2">
          {[
            ["Academic results", "View shared results"],
            ["Attendance", "Review attendance records"],
            ["Fee statement", "See balances and payments"],
            ["Timetable", "Check the school schedule"],
          ].map(([title, detail]) => (
            <div key={title} className="flex items-center justify-between rounded-lg border border-slate-100 px-3 py-2.5">
              <div>
                <p className="text-[11px] font-semibold text-[#20243A]">{title}</p>
                <p className="mt-0.5 text-[9px] text-slate-500">{detail}</p>
              </div>
              <span className="text-sm text-[#169F99]" aria-hidden="true">›</span>
            </div>
          ))}
        </div>
        <p className="mt-3 text-center text-[9px] text-slate-400">Illustrative interface · not a live account</p>
      </div>
    </div>
  );
}

function PageHeader() {
  const [menuOpen, setMenuOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const [activeSection, setActiveSection] = useState("top");

  useEffect(() => {
    const updateScroll = () => setScrolled(window.scrollY > 24);
    updateScroll();
    window.addEventListener("scroll", updateScroll, { passive: true });

    const sections = document.querySelectorAll("[data-nav-section]");
    const observer = new IntersectionObserver(
      (entries) => {
        const visible = entries
          .filter((entry) => entry.isIntersecting)
          .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
        if (visible) setActiveSection(visible.target.id);
      },
      { rootMargin: "-22% 0px -60% 0px", threshold: [0.05, 0.2, 0.45] },
    );
    sections.forEach((section) => observer.observe(section));

    return () => {
      window.removeEventListener("scroll", updateScroll);
      observer.disconnect();
    };
  }, []);

  const closeMenu = () => setMenuOpen(false);

  return (
    <header className={`shule-header ${scrolled ? "shule-header-scrolled" : ""}`}>
      <div className="mx-auto flex max-w-[1320px] items-center justify-between px-5 py-3.5 lg:px-10">
        <BrandMark />
        <nav aria-label="Main navigation" className="hidden items-center gap-1 lg:flex">
          {NAV_ITEMS.map((item) => (
            <a
              key={item.id}
              href={item.href}
              aria-current={activeSection === item.id ? "location" : undefined}
              className={`shule-nav-link ${activeSection === item.id ? "shule-nav-link-active" : ""}`}
            >
              {item.label}
            </a>
          ))}
        </nav>
        <div className="hidden items-center gap-3 lg:flex">
          <a href="/login" className="shule-login-link">Login</a>
          <a href="/register" className="shule-button shule-button-primary shule-button-small">
            Get started <ArrowIcon />
          </a>
        </div>
        <button
          type="button"
          className="shule-menu-button lg:hidden"
          aria-label={menuOpen ? "Close navigation menu" : "Open navigation menu"}
          aria-expanded={menuOpen}
          onClick={() => setMenuOpen((open) => !open)}
        >
          <span />
          <span />
        </button>
      </div>
      {menuOpen && (
        <nav aria-label="Mobile navigation" className="shule-mobile-menu lg:hidden">
          {NAV_ITEMS.map((item) => (
            <a key={item.id} href={item.href} onClick={closeMenu}>{item.label}</a>
          ))}
          <a href="/login" onClick={closeMenu}>Login</a>
          <a href="/register" className="shule-mobile-cta" onClick={closeMenu}>Get started <ArrowIcon /></a>
        </nav>
      )}
    </header>
  );
}

export default function Landing() {
  return (
    <div className="shule-page min-h-screen bg-[#F5F5F8] text-[#20243A]">
      <PageHeader />

      <main>
        <section data-nav-section id="top" className="shule-hero">
          <div className="mx-auto grid max-w-[1320px] items-center gap-10 px-5 py-12 sm:py-16 lg:grid-cols-[0.9fr_1.1fr] lg:gap-14 lg:px-10 lg:py-20">
            <div className="relative z-10">
              <p className="shule-eyebrow">
                <span className="shule-eyebrow-dot" />
                School management for Tanzania
              </p>
              <h1 className="mt-6 max-w-[690px] text-[clamp(2.8rem,5.1vw,5.35rem)] font-semibold leading-[0.98] tracking-[-0.065em] text-[#20243A]">
                More time for <span className="shule-serif-accent">learning.</span>
                <br />
                Less time managing the day.
              </h1>
              <p className="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">
                Shule brings student records, academics, attendance and school finances into one connected workspace—built around the way Tanzanian schools work.
              </p>
              <div className="mt-8 flex flex-wrap gap-3">
                <a href="/register" className="shule-button shule-button-primary">
                  Get started <ArrowIcon />
                </a>
                <a href="#features" className="shule-button shule-button-secondary">
                  Explore the platform
                </a>
              </div>
              <div className="mt-9 flex flex-wrap gap-x-6 gap-y-3 border-t border-slate-200 pt-5 text-xs font-medium text-slate-600 sm:text-sm">
                <span><b className="shule-check">✓</b> Awali through Form 6</span>
                <span><b className="shule-check">✓</b> Role-based school access</span>
                <span><b className="shule-check">✓</b> TZS fee records</span>
              </div>
            </div>

            <div className="shule-hero-visual">
              <div className="shule-hero-photo-wrap">
                <img
                  src={classroom}
                  alt="A teacher working with students in a classroom"
                  className="shule-hero-photo"
                  fetchPriority="high"
                  decoding="async"
                />
                <div className="shule-hero-photo-shade" />
                <p className="shule-photo-caption">Learning stays at the center of every school day.</p>
              </div>
              <div className="shule-hero-product-card">
                <div className="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                  <div>
                    <p className="text-[10px] font-bold uppercase tracking-[0.16em] text-[#792B91]">Shule workspace</p>
                    <p className="mt-1 text-sm font-semibold text-[#20243A]">One school, connected</p>
                  </div>
                  <span className="shule-product-mark" aria-hidden="true">S</span>
                </div>
                <div className="mt-3 grid grid-cols-2 gap-2">
                  {["Student records", "Attendance", "Academic results", "Fee records"].map((item, index) => (
                    <div key={item} className="flex items-center gap-2 rounded-lg bg-[#F6F4F8] px-2.5 py-2.5">
                      <span className={`shule-product-dot shule-product-dot-${index + 1}`} />
                      <span className="text-[11px] font-medium text-slate-700">{item}</span>
                    </div>
                  ))}
                </div>
                <p className="mt-3 text-[10px] text-slate-400">Product preview · illustrative interface</p>
              </div>
              <div className="shule-hero-note">
                <span aria-hidden="true">↗</span>
                Designed for the whole school community
              </div>
            </div>
          </div>
        </section>

        <section data-nav-section id="journey" className="shule-section shule-paper-section">
          <div className="mx-auto grid max-w-[1320px] items-center gap-12 px-5 py-20 lg:grid-cols-[0.88fr_1.12fr] lg:gap-20 lg:px-10 lg:py-28">
            <div className="shule-story-photo">
              <img
                src={headmistress}
                alt="A school leader in a school corridor"
                loading="lazy"
                decoding="async"
              />
              <div className="shule-photo-note">
                <span className="shule-photo-note-line" />
                The work behind each school day
              </div>
            </div>
            <div className="max-w-2xl">
              <p className="shule-eyebrow">One clearer school day</p>
              <h2 className="shule-heading mt-4">
                School records should help people move forward—not slow them down.
              </h2>
              <p className="mt-5 text-base leading-7 text-slate-600">
                Admissions, class lists, attendance, exam results and fee records each matter. Shule brings these everyday records together, so school teams can spend less time switching between separate tasks.
              </p>
              <div className="mt-9 space-y-5">
                {[
                  ["01", "Keep student information in one place", "Manage student profiles, class placement and guardian details."],
                  ["02", "Record the work of the school", "Track attendance, exams, grades and fee records through dedicated tools."],
                  ["03", "Make information easier to review", "Use dashboards and reports to see the records relevant to each role."],
                ].map(([number, title, body]) => (
                  <div key={number} className="shule-step">
                    <span className="shule-step-number">{number}</span>
                    <div>
                      <h3 className="text-sm font-semibold text-[#20243A] sm:text-base">{title}</h3>
                      <p className="mt-1 text-sm leading-6 text-slate-600">{body}</p>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </section>

        <section data-nav-section id="features" className="shule-section bg-[#20243A] text-white">
          <div className="mx-auto max-w-[1320px] px-5 py-20 lg:px-10 lg:py-28">
            <div className="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
              <div className="max-w-2xl">
                <p className="shule-eyebrow shule-eyebrow-light">Explore the platform</p>
                <h2 className="mt-4 text-3xl font-semibold leading-tight tracking-[-0.04em] sm:text-5xl">
                  The daily work of a school, in one workspace.
                </h2>
              </div>
              <p className="max-w-md text-sm leading-6 text-white/65">
                Switch between product areas to see how Shule supports school administrators, teachers, finance teams, parents and students.
              </p>
            </div>
            <div className="mt-10">
              <HeroShowcase />
            </div>
            <p className="mt-4 text-center text-xs text-white/45">
              Interface previews use sample content and are not connected to a live school account.
            </p>
          </div>
        </section>

        <section data-nav-section id="about" className="shule-section bg-white">
          <div className="mx-auto grid max-w-[1320px] gap-12 px-5 py-20 lg:grid-cols-[1fr_0.95fr] lg:items-center lg:px-10 lg:py-28">
            <div>
              <p className="shule-eyebrow">Built for the Tanzanian school journey</p>
              <h2 className="shule-heading mt-4">One learner’s record, from Awali to Form 6.</h2>
              <p className="mt-5 max-w-xl text-base leading-7 text-slate-600">
                Set up academic years, terms, classes and streams, then manage student records, exams, marks and reports across the levels your school offers.
              </p>
              <div className="mt-8 grid gap-3 sm:grid-cols-2">
                {SCHOOL_STAGES.map((stage) => (
                  <div key={stage.number} className="shule-stage-row">
                    <span className="shule-stage-number">{stage.number}</span>
                    <div>
                      <p className="font-semibold text-[#20243A]">{stage.local}</p>
                      <p className="text-xs text-slate-500">{stage.level} · {stage.classes}</p>
                    </div>
                  </div>
                ))}
              </div>
              <p className="mt-6 text-xs leading-5 text-slate-500">
                School structures vary; configure the classes, streams, subjects and terms your school uses.
              </p>
            </div>
            <div className="shule-stage-photo">
              <img
                src={assembly}
                alt="Students gathered for a school assembly"
                loading="lazy"
                decoding="async"
              />
              <div className="shule-stage-photo-label">
                <span className="text-xs uppercase tracking-[0.15em] text-white/70">Academic records</span>
                <span className="mt-1 block text-xl font-semibold text-white">A school journey, clearly organised.</span>
              </div>
            </div>
          </div>
        </section>

        <section className="shule-section shule-academic-section">
          <div className="mx-auto max-w-[1320px] px-5 py-20 lg:px-10 lg:py-28">
            <div className="grid gap-8 lg:grid-cols-[0.72fr_1.28fr] lg:items-start">
              <div className="max-w-lg">
                <p className="shule-eyebrow">Exams and results</p>
                <h2 className="shule-heading mt-4">From entered marks to a report you can review.</h2>
                <p className="mt-5 text-sm leading-7 text-slate-600">
                  Shule includes exam and grade management, with report-card and academic-report workflows. The example below is an interactive illustration—not an official NECTA result.
                </p>
              </div>
              <div className="shule-calculator-wrap">
                <NectaCalculator />
              </div>
            </div>
          </div>
        </section>

        <section id="finance" className="shule-section bg-white">
          <div className="mx-auto max-w-[1320px] px-5 py-20 lg:px-10 lg:py-28">
            <div className="grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:items-end">
              <div className="max-w-xl">
                <p className="shule-eyebrow">School finances</p>
                <h2 className="shule-heading mt-4">Fee records that are easier to follow.</h2>
              </div>
              <p className="max-w-2xl text-sm leading-7 text-slate-600">
                Set fee structures, review invoices, record payments and generate receipts or statements. Payment methods shown in the app are record types—not a claim that mobile-money or bank gateways are connected.
              </p>
            </div>
            <div className="mt-10">
              <FinanceVisualization />
            </div>
          </div>
        </section>

        <section data-nav-section id="roles" className="shule-section bg-[#F5F5F8]">
          <div className="mx-auto max-w-[1320px] px-5 py-20 lg:px-10 lg:py-28">
            <div className="max-w-2xl">
              <p className="shule-eyebrow">A view for every role</p>
              <h2 className="shule-heading mt-4">The same school. The information each person needs.</h2>
              <p className="mt-5 text-sm leading-7 text-slate-600">
                Shule has role-based dashboards and tools for school leaders, teachers, finance teams, parents and students.
              </p>
            </div>
            <div className="mt-10 grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
              <div className="shule-role-photo">
                <img
                  src={lab}
                  alt="Secondary students working together at a classroom table"
                  loading="lazy"
                  decoding="async"
                />
                <div className="shule-role-photo-caption">
                  <span className="text-xs uppercase tracking-[0.15em] text-white/70">For teachers and school teams</span>
                  <span className="mt-2 block max-w-sm text-2xl font-semibold leading-tight text-white">Keep the focus on learning, not paperwork.</span>
                </div>
              </div>
              <div className="grid gap-3 sm:grid-cols-2">
                {[
                  ["School leaders", "Review school-wide records and reports."],
                  ["Teachers", "Manage assigned classes, attendance and marks."],
                  ["Finance teams", "Work with fee structures, payments and statements."],
                  ["Parents & students", "Access the records and schedules shared by the school."],
                ].map(([role, body], index) => (
                  <article key={role} className="shule-role-card">
                    <span className={`shule-role-index shule-role-index-${index + 1}`}>0{index + 1}</span>
                    <h3 className="mt-6 text-lg font-semibold text-[#20243A]">{role}</h3>
                    <p className="mt-2 text-sm leading-6 text-slate-600">{body}</p>
                  </article>
                ))}
              </div>
            </div>
            <div className="mt-14 grid gap-10 rounded-3xl bg-white p-6 shadow-[0_24px_80px_-50px_rgba(32,36,58,.36)] sm:p-9 lg:grid-cols-[1fr_0.75fr] lg:items-center">
              <div className="max-w-xl">
                <p className="shule-eyebrow">For families</p>
                <h3 className="mt-3 text-2xl font-semibold leading-tight tracking-[-0.04em] text-[#20243A] sm:text-3xl">
                  A simpler way to stay close to school.
                </h3>
                <p className="mt-4 text-sm leading-7 text-slate-600">
                  Parent and student portals can surface academic results, attendance, fee statements and timetables where those records are available in the account.
                </p>
                <a href="/login" className="shule-inline-link mt-6">
                  Go to your portal <ArrowIcon />
                </a>
              </div>
              <div className="flex justify-center lg:justify-end">
                <PhonePreview />
              </div>
            </div>
          </div>
        </section>

        <section className="shule-section bg-white">
          <div className="mx-auto max-w-[1320px] px-5 py-20 lg:px-10 lg:py-28">
            <div className="grid gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:items-end">
              <div>
                <p className="shule-eyebrow">Across Tanzania</p>
                <h2 className="shule-heading mt-4">A map of the regions Shule is built to serve.</h2>
              </div>
              <p className="max-w-2xl text-sm leading-7 text-slate-600">
                Explore Tanzania’s administrative regions. This is a geographic reference only; it does not represent customer locations or adoption numbers.
              </p>
            </div>
            <div className="mt-9">
              <InteractiveMap />
            </div>
          </div>
        </section>

        <section data-nav-section id="contact" className="shule-cta-section">
          <div className="shule-cta-photo" aria-hidden="true">
            <img src={classroom} alt="" loading="lazy" decoding="async" />
          </div>
          <div className="shule-cta-overlay" />
          <div className="relative mx-auto max-w-[1320px] px-5 py-20 lg:px-10 lg:py-28">
            <div className="max-w-3xl">
              <p className="shule-eyebrow shule-eyebrow-light">A smarter school day starts here</p>
              <h2 className="mt-5 text-4xl font-semibold leading-[1.04] tracking-[-0.055em] text-white sm:text-6xl">
                Let’s make more room for learning.
              </h2>
              <p className="mt-5 max-w-2xl text-base leading-7 text-white/75">
                Bring student, academic, attendance and financial records into one school management system designed for Tanzania.
              </p>
              <div className="mt-8 flex flex-wrap gap-3">
                <a href="/register" className="shule-button shule-button-cream">Get started <ArrowIcon /></a>
                <a href="/login" className="shule-button shule-button-outline">Login</a>
              </div>
              <p className="mt-5 text-xs text-white/65">Need help accessing an existing account? Contact your school administrator.</p>
            </div>
          </div>
        </section>
      </main>

      <footer className="shule-footer">
        <div className="mx-auto grid max-w-[1320px] gap-10 px-5 py-12 sm:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr] lg:px-10">
          <div>
            <BrandMark light />
            <p className="mt-4 max-w-sm text-sm leading-6 text-white/60">
              A school management system for the everyday work of Tanzanian schools.
            </p>
          </div>
          <div>
            <p className="shule-footer-label">Explore</p>
            <div className="mt-4 flex flex-col gap-3 text-sm text-white/65">
              <a href="#features">Platform</a>
              <a href="#about">Academic journey</a>
              <a href="#roles">For school roles</a>
              <a href="#contact">Get started</a>
            </div>
          </div>
          <div>
            <p className="shule-footer-label">Your account</p>
            <div className="mt-4 flex flex-col gap-3 text-sm text-white/65">
              <a href="/login">Login</a>
              <a href="/register">Register a school</a>
              <a href="#contact">Account access help</a>
            </div>
          </div>
        </div>
        <div className="mx-auto flex max-w-[1320px] flex-col gap-2 border-t border-white/10 px-5 py-5 text-xs text-white/45 sm:flex-row sm:items-center sm:justify-between lg:px-10">
          <span>© {new Date().getFullYear()} Shule</span>
          <span>Designed for schools, teachers, learners and families.</span>
        </div>
      </footer>
    </div>
  );
}
