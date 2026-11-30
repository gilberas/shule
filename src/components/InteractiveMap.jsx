import { useState } from "react";

const REGIONS = [
  {
    id: "dar",
    name: "Dar es Salaam",
    zone: "Coastal Commercial Hub",
    x: 410,
    y: 290,
    schools: 84,
    students: "48,200+",
    collectionRate: "94%",
    featuredSchool: "Kurasini Secondary & Ilala Academy",
    topSubjects: ["Mathematics", "Physics", "Commerce"],
  },
  {
    id: "arusha",
    name: "Arusha",
    zone: "Northern Academic Corridor",
    x: 295,
    y: 110,
    schools: 52,
    students: "31,400+",
    collectionRate: "91%",
    featuredSchool: "Meru Science High School",
    topSubjects: ["Biology", "Chemistry", "Geography"],
  },
  {
    id: "kilimanjaro",
    name: "Kilimanjaro",
    zone: "Moshi & Hai Educational District",
    x: 335,
    y: 115,
    schools: 61,
    students: "36,800+",
    collectionRate: "93%",
    featuredSchool: "Kibo Model Secondary",
    topSubjects: ["English Language", "History", "Kiswahili"],
  },
  {
    id: "mwanza",
    name: "Mwanza",
    zone: "Lake Victoria Basin",
    x: 145,
    y: 75,
    schools: 58,
    students: "34,900+",
    collectionRate: "89%",
    featuredSchool: "Nyamagana Prep & Secondary",
    topSubjects: ["Basic Mathematics", "Civics", "Geography"],
  },
  {
    id: "dodoma",
    name: "Dodoma",
    zone: "Capital Central Zone",
    x: 260,
    y: 250,
    schools: 44,
    students: "27,500+",
    collectionRate: "90%",
    featuredSchool: "Bunge Comprehensive Academy",
    topSubjects: ["Kiswahili", "History", "Biology"],
  },
  {
    id: "mbeya",
    name: "Mbeya",
    zone: "Southern Highlands",
    x: 165,
    y: 400,
    schools: 39,
    students: "23,100+",
    collectionRate: "88%",
    featuredSchool: "Rungwe Secondary School",
    topSubjects: ["Agriculture", "Chemistry", "Mathematics"],
  },
  {
    id: "tanga",
    name: "Tanga",
    zone: "North-Eastern Coast",
    x: 395,
    y: 200,
    schools: 31,
    students: "18,400+",
    collectionRate: "87%",
    featuredSchool: "Usambara Secondary",
    topSubjects: ["English", "Kiswahili", "Commerce"],
  },
  {
    id: "morogoro",
    name: "Morogoro",
    zone: "Eastern Agriculture Belt",
    x: 335,
    y: 295,
    schools: 37,
    students: "22,800+",
    collectionRate: "89%",
    featuredSchool: "Uluguru High School",
    topSubjects: ["Biology", "Chemistry", "Geography"],
  },
  {
    id: "zanzibar",
    name: "Zanzibar",
    zone: "Unguja & Pemba Islands",
    x: 435,
    y: 265,
    schools: 28,
    students: "16,300+",
    collectionRate: "92%",
    featuredSchool: "Stone Town Modern Academy",
    topSubjects: ["Arabic", "English", "Mathematics"],
  },
];

export function InteractiveMap() {
  const [activeRegion, setActiveRegion] = useState(REGIONS[0]);

  return (
    <div className="grid gap-8 lg:grid-cols-12 lg:items-center">
      {/* Map visual column */}
      <div className="relative rounded-2xl border border-white/10 bg-[#20243A] p-6 shadow-2xl lg:col-span-7">
        <div className="flex items-center justify-between border-b border-white/10 pb-4">
          <div>
            <span className="font-mono text-xs uppercase tracking-widest text-[#169F99]">
              Network Topography
            </span>
            <h4 className="mt-1 font-semibold text-white">
              Tanzanian Nationwide Footprint
            </h4>
          </div>
          <span className="inline-flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 font-mono text-xs text-emerald-300">
            <span className="h-2 w-2 rounded-full bg-emerald-400 animate-pulse" />
            9 Zones Active
          </span>
        </div>

        {/* SVG Canvas */}
        <div className="relative mt-4 aspect-[4/3] w-full">
          <svg
            viewBox="0 0 500 480"
            className="h-full w-full select-none"
            style={{ filter: "drop-shadow(0 12px 24px rgba(0,0,0,0.35))" }}
          >
            <defs>
              <linearGradient id="tzGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stopColor="#282D48" />
                <stop offset="100%" stopColor="#1B1F33" />
              </linearGradient>
              <linearGradient id="lineGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stopColor="#792B91" stopOpacity="0.8" />
                <stop offset="100%" stopColor="#169F99" stopOpacity="0.8" />
              </linearGradient>
            </defs>

            {/* Stylized geometric Tanzania boundary */}
            <path
              d="M 120 40 
                 L 220 50 
                 L 300 90 
                 L 350 110 
                 L 410 190 
                 L 420 280 
                 L 435 340 
                 L 390 440 
                 L 310 450 
                 L 220 440 
                 L 140 410 
                 L 90 310 
                 L 60 210 
                 L 80 110 
                 Z"
              fill="url(#tzGradient)"
              stroke="#397FD0"
              strokeWidth="1.5"
              strokeDasharray="4 4"
              opacity="0.8"
            />

            {/* Lake Victoria outline indicator */}
            <path
              d="M 130 50 Q 180 30 220 55 Q 200 90 150 85 Z"
              fill="#397FD0"
              fillOpacity="0.15"
              stroke="#397FD0"
              strokeWidth="1"
            />

            {/* Connecting network mesh lines between key hubs */}
            {REGIONS.map((r, i) => {
              const next = REGIONS[(i + 1) % REGIONS.length];
              return (
                <line
                  key={`line-${r.id}-${next.id}`}
                  x1={r.x}
                  y1={r.y}
                  x2={next.x}
                  y2={next.y}
                  stroke="url(#lineGrad)"
                  strokeWidth="0.75"
                  strokeOpacity="0.4"
                  strokeDasharray="3 3"
                />
              );
            })}

            {/* Hub markers */}
            {REGIONS.map((region) => {
              const isSelected = activeRegion.id === region.id;
              return (
                <g
                  key={region.id}
                  className="cursor-pointer transition-transform duration-300"
                  onClick={() => setActiveRegion(region)}
                  onMouseEnter={() => setActiveRegion(region)}
                >
                  {/* Ping effect for active region */}
                  {isSelected && (
                    <circle
                      cx={region.x}
                      cy={region.y}
                      r="16"
                      fill="#792B91"
                      fillOpacity="0.3"
                      className="animate-ping"
                    />
                  )}
                  {/* Halo */}
                  <circle
                    cx={region.x}
                    cy={region.y}
                    r={isSelected ? "9" : "5"}
                    fill={isSelected ? "#792B91" : "#169F99"}
                    fillOpacity={isSelected ? "0.9" : "0.7"}
                    stroke="#FFFFFF"
                    strokeWidth={isSelected ? "2" : "1"}
                  />
                  {/* Label */}
                  <text
                    x={region.x + (region.x > 320 ? -12 : 12)}
                    y={region.y + 4}
                    textAnchor={region.x > 320 ? "end" : "start"}
                    className={`font-mono text-[11px] font-medium transition-colors ${
                      isSelected ? "fill-white font-semibold" : "fill-white/60"
                    }`}
                  >
                    {region.name}
                  </text>
                </g>
              );
            })}
          </svg>
        </div>

        <p className="mt-2 text-center font-mono text-[11px] text-white/50">
          Click any regional node to inspect local school density & metric telemetry
        </p>
      </div>

      {/* Detail info card */}
      <div className="rounded-2xl border border-border bg-white p-7 shadow-xl lg:col-span-5">
        <div className="flex items-center justify-between">
          <span className="inline-block rounded-md bg-[#792B91]/10 px-2.5 py-1 font-mono text-xs font-semibold text-[#792B91]">
            {activeRegion.zone}
          </span>
          <span className="font-mono text-xs text-muted-foreground">
            Zone ID: {activeRegion.id.toUpperCase()}
          </span>
        </div>

        <h3 className="mt-4 text-2xl font-bold text-[#20243A]">
          {activeRegion.name} Region
        </h3>
        <p className="mt-1 text-sm text-muted-foreground">
          Sample institution: <strong className="text-foreground">{activeRegion.featuredSchool}</strong>
        </p>

        <div className="mt-6 grid grid-cols-2 gap-4 rounded-xl bg-[#F5F5F8] p-4">
          <div>
            <span className="font-mono text-[11px] uppercase tracking-wider text-muted-foreground">
              Partner Schools
            </span>
            <p className="mt-1 text-2xl font-bold text-[#792B91]">
              {activeRegion.schools}
            </p>
          </div>
          <div>
            <span className="font-mono text-[11px] uppercase tracking-wider text-muted-foreground">
              Active Learners
            </span>
            <p className="mt-1 text-2xl font-bold text-[#397FD0]">
              {activeRegion.students}
            </p>
          </div>
          <div>
            <span className="font-mono text-[11px] uppercase tracking-wider text-muted-foreground">
              Fee Collection Rate
            </span>
            <p className="mt-1 text-xl font-bold text-[#169F99]">
              {activeRegion.collectionRate}
            </p>
          </div>
          <div>
            <span className="font-mono text-[11px] uppercase tracking-wider text-muted-foreground">
              System Uptime
            </span>
            <p className="mt-1 text-xl font-bold text-foreground">
              99.98%
            </p>
          </div>
        </div>

        <div className="mt-6 border-t border-border pt-5">
          <p className="font-mono text-xs font-medium uppercase tracking-wider text-muted-foreground">
            Top Performing NECTA Subjects
          </p>
          <div className="mt-3 flex flex-wrap gap-2">
            {activeRegion.topSubjects.map((sub) => (
              <span
                key={sub}
                className="rounded-lg border border-border bg-white px-3 py-1 text-xs font-medium text-foreground shadow-sm"
              >
                {sub}
              </span>
            ))}
          </div>
        </div>

        <div className="mt-6 flex items-center justify-between rounded-lg bg-[#20243A] px-4 py-3 text-white">
          <div className="text-xs">
            <span className="text-white/60">NECTA Division I & II Rate:</span>{" "}
            <span className="font-bold text-[#169F99]">78.4%</span>
          </div>
          <a
            href="/register"
            className="text-xs font-semibold text-white hover:underline"
          >
            Enroll School →
          </a>
        </div>
      </div>
    </div>
  );
}
