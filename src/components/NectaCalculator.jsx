import { useState, useMemo } from "react";

const DEFAULT_SUBJECTS = [
  { id: "kiswahili", name: "Kiswahili", score: 86 },
  { id: "english", name: "English Language", score: 81 },
  { id: "math", name: "Basic Mathematics", score: 76 },
  { id: "biology", name: "Biology", score: 72 },
  { id: "history", name: "History", score: 84 },
  { id: "geography", name: "Geography", score: 68 },
  { id: "physics", name: "Physics", score: 70 },
  { id: "chemistry", name: "Chemistry", score: 74 },
];

function getGradeInfo(score) {
  if (score >= 75) return { grade: "A", points: 1, color: "text-emerald-600 bg-emerald-50 border-emerald-200" };
  if (score >= 65) return { grade: "B", points: 2, color: "text-blue-600 bg-blue-50 border-blue-200" };
  if (score >= 45) return { grade: "C", points: 3, color: "text-amber-600 bg-amber-50 border-amber-200" };
  if (score >= 30) return { grade: "D", points: 4, color: "text-orange-600 bg-orange-50 border-orange-200" };
  return { grade: "F", points: 5, color: "text-rose-600 bg-rose-50 border-rose-200" };
}

export function NectaCalculator() {
  const [scores, setScores] = useState(() =>
    DEFAULT_SUBJECTS.reduce((acc, s) => ({ ...acc, [s.id]: s.score }), {})
  );

  const handleScoreChange = (id, val) => {
    const num = Math.min(100, Math.max(0, Number(val) || 0));
    setScores((prev) => ({ ...prev, [id]: num }));
  };

  const results = useMemo(() => {
    const evaluated = DEFAULT_SUBJECTS.map((s) => {
      const score = scores[s.id] ?? 0;
      const { grade, points, color } = getGradeInfo(score);
      return { ...s, score, grade, points, color };
    });

    // Sort to pick best 7 subjects (lowest points first)
    const sorted = [...evaluated].sort((a, b) => a.points - b.points || b.score - a.score);
    const bestSeven = sorted.slice(0, 7);
    const totalPoints = bestSeven.reduce((sum, item) => sum + item.points, 0);

    // Count passes (A, B, C, D)
    const passes = evaluated.filter((s) => s.points <= 4).length;

    let division = "Division 0";
    let divBadge = "bg-rose-500 text-white";
    let remark = "Fail - Insufficient qualification";

    if (passes >= 2) {
      if (totalPoints >= 7 && totalPoints <= 17) {
        division = "Division I";
        divBadge = "bg-[#792B91] text-white";
        remark = "Distinction - University Qualification Pathway";
      } else if (totalPoints >= 18 && totalPoints <= 21) {
        division = "Division II";
        divBadge = "bg-[#397FD0] text-white";
        remark = "Credit - Strong Advanced Level Placement";
      } else if (totalPoints >= 22 && totalPoints <= 25) {
        division = "Division III";
        divBadge = "bg-[#169F99] text-white";
        remark = "Satisfactory - Direct Form 5 Qualification";
      } else if (totalPoints >= 26 && totalPoints <= 33) {
        division = "Division IV";
        divBadge = "bg-amber-600 text-white";
        remark = "Pass - Certificate & Technical College Level";
      }
    }

    return { evaluated, bestSeven, totalPoints, division, divBadge, remark };
  }, [scores]);

  return (
    <div className="rounded-2xl border border-border bg-white p-6 shadow-xl lg:p-9">
      <div className="flex flex-col justify-between gap-4 border-b border-border pb-6 sm:flex-row sm:items-center">
        <div>
          <span className="font-mono text-xs uppercase tracking-widest text-[#792B91]">
            Interactive Examination Engine
          </span>
          <h3 className="mt-1 text-2xl font-bold text-[#20243A]">
            NECTA CSEE Division Simulator
          </h3>
          <p className="mt-1 text-sm text-muted-foreground">
            Adjust candidate scores below to see instant NECTA points calculation across the best 7 subjects.
          </p>
        </div>
        <div className="flex items-center gap-3">
          <div className="rounded-xl border border-border bg-[#F5F5F8] px-4 py-2 text-right">
            <span className="block font-mono text-[10px] uppercase text-muted-foreground">
              Candidate
            </span>
            <span className="font-semibold text-foreground">Zawadi P. Lyimo</span>
          </div>
          <button
            onClick={() =>
              setScores(DEFAULT_SUBJECTS.reduce((acc, s) => ({ ...acc, [s.id]: s.score }), {}))
            }
            className="rounded-lg border border-border px-3 py-2 text-xs font-medium text-muted-foreground transition hover:bg-slate-100"
          >
            Reset
          </button>
        </div>
      </div>

      <div className="mt-8 grid gap-8 lg:grid-cols-12">
        {/* Sliders grid */}
        <div className="space-y-4 lg:col-span-7">
          <p className="font-mono text-xs uppercase tracking-wider text-muted-foreground">
            Subject Marks (Standard Form 4 Candidate)
          </p>
          <div className="grid gap-3 sm:grid-cols-2">
            {DEFAULT_SUBJECTS.map((s) => {
              const currentScore = scores[s.id] ?? 0;
              const { grade, points, color } = getGradeInfo(currentScore);
              return (
                <div
                  key={s.id}
                  className="rounded-xl border border-border bg-[#F5F5F8]/60 p-3.5 transition hover:bg-white hover:shadow-sm"
                >
                  <div className="flex items-center justify-between">
                    <span className="text-sm font-semibold text-foreground truncate max-w-[130px]">
                      {s.name}
                    </span>
                    <div className="flex items-center gap-2">
                      <span className={`inline-block rounded px-2 py-0.5 font-mono text-xs font-bold border ${color}`}>
                        {grade} ({points} pt)
                      </span>
                      <span className="w-10 text-right font-mono text-sm font-bold text-[#20243A]">
                        {currentScore}%
                      </span>
                    </div>
                  </div>
                  <input
                    type="range"
                    min="0"
                    max="100"
                    value={currentScore}
                    onChange={(e) => handleScoreChange(s.id, e.target.value)}
                    className="mt-3 w-full accent-[#792B91] cursor-pointer"
                  />
                </div>
              );
            })}
          </div>
        </div>

        {/* Live Division Output card */}
        <div className="flex flex-col justify-between rounded-xl border border-white/20 bg-[#20243A] p-6 text-white shadow-xl lg:col-span-5">
          <div>
            <div className="flex items-center justify-between border-b border-white/10 pb-4">
              <span className="font-mono text-xs uppercase tracking-wider text-white/70">
                Official Result Slip
              </span>
              <span className="rounded bg-white/10 px-2 py-0.5 font-mono text-[10px] text-emerald-400">
                Automated Verification
              </span>
            </div>

            <div className="mt-6 text-center">
              <span className="font-mono text-xs uppercase tracking-widest text-white/60">
                Computed CSEE Standing
              </span>
              <div className={`mx-auto mt-2 inline-block rounded-xl px-6 py-2.5 text-3xl font-extrabold tracking-wide shadow-lg ${results.divBadge}`}>
                {results.division}
              </div>
              <p className="mt-3 text-sm font-medium text-white/90">
                {results.remark}
              </p>
            </div>

            <div className="mt-6 grid grid-cols-2 gap-3 border-y border-white/10 py-4 text-center">
              <div>
                <span className="font-mono text-[11px] uppercase text-white/50">
                  Aggregate Points
                </span>
                <p className="mt-1 font-mono text-3xl font-bold text-[#169F99]">
                  {results.totalPoints}
                </p>
                <span className="font-mono text-[10px] text-white/40">(Best 7 subjects)</span>
              </div>
              <div>
                <span className="font-mono text-[11px] uppercase text-white/50">
                  Subject Passes
                </span>
                <p className="mt-1 font-mono text-3xl font-bold text-[#397FD0]">
                  {results.evaluated.filter((s) => s.points <= 4).length} / 8
                </p>
                <span className="font-mono text-[10px] text-white/40">(Grade D or higher)</span>
              </div>
            </div>
          </div>

          <div className="mt-6 rounded-lg bg-white/5 p-4 border border-white/10">
            <p className="text-xs text-white/80 leading-relaxed">
              <strong>Zero manual spreadsheets:</strong> TSMS calculates CSEE division bands, ACSEE combinations (e.g. PCM, PCB, HGL), and printable termly PDF report cards with teacher remarks in one click.
            </p>
            <div className="mt-3 flex items-center justify-between text-xs">
              <span className="text-[#169F99] font-medium">✓ Compliant with NECTA 2026</span>
              <a href="/login" className="text-white hover:underline font-semibold">
                View Sample PDF →
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
