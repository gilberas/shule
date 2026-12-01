import { useMemo, useState } from "react";

const SUBJECTS = [
  { id: "kiswahili", name: "Kiswahili", score: 78 },
  { id: "english", name: "English Language", score: 72 },
  { id: "math", name: "Mathematics", score: 64 },
  { id: "biology", name: "Biology", score: 81 },
  { id: "history", name: "History", score: 75 },
  { id: "geography", name: "Geography", score: 69 },
  { id: "physics", name: "Physics", score: 61 },
  { id: "chemistry", name: "Chemistry", score: 70 },
];

export function NectaCalculator() {
  const [scores, setScores] = useState(() =>
    Object.fromEntries(SUBJECTS.map((subject) => [subject.id, subject.score])),
  );

  const summary = useMemo(() => {
    const values = SUBJECTS.map((subject) => scores[subject.id] ?? 0);
    const average = values.reduce((sum, value) => sum + value, 0) / values.length;
    return {
      average: Math.round(average),
      highest: Math.max(...values),
      subjects: values.length,
    };
  }, [scores]);

  const updateScore = (id, value) => {
    const score = Math.max(0, Math.min(100, Number(value) || 0));
    setScores((current) => ({ ...current, [id]: score }));
  };

  const reset = () => setScores(Object.fromEntries(SUBJECTS.map((subject) => [subject.id, subject.score])));

  return (
    <div className="rounded-2xl border border-white/10 bg-white p-5 text-[#20243A] shadow-[0_24px_70px_-45px_rgba(32,36,58,.55)] sm:p-7">
      <div className="flex flex-col justify-between gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-start">
        <div>
          <p className="text-[10px] font-bold uppercase tracking-[0.17em] text-[#792B91]">Interactive marks preview</p>
          <h3 className="mt-2 text-xl font-semibold tracking-tight sm:text-2xl">Explore an example student record.</h3>
          <p className="mt-2 max-w-xl text-xs leading-5 text-slate-500">
            Adjust the sample marks to see the summary update. This is a front-end illustration—not a school record or an official NECTA calculation.
          </p>
        </div>
        <button
          type="button"
          onClick={reset}
          className="self-start rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-semibold text-slate-600 transition hover:border-[#792B91]/40 hover:text-[#792B91]"
        >
          Reset example
        </button>
      </div>

      <div className="mt-5 grid gap-6 lg:grid-cols-[1.25fr_0.75fr]">
        <div className="grid gap-2 sm:grid-cols-2">
          {SUBJECTS.map((subject) => {
            const score = scores[subject.id] ?? 0;
            return (
              <label key={subject.id} className="rounded-xl border border-slate-200 bg-[#fafbfc] p-3">
                <span className="flex items-center justify-between gap-2 text-[11px] font-semibold text-[#20243A]">
                  {subject.name}
                  <span className="font-mono text-[10px] text-slate-500">{score}%</span>
                </span>
                <input
                  type="range"
                  min="0"
                  max="100"
                  value={score}
                  onChange={(event) => updateScore(subject.id, event.target.value)}
                  aria-label={`${subject.name} sample mark`}
                  className="mt-3 w-full accent-[#792B91]"
                />
              </label>
            );
          })}
        </div>

        <div className="flex flex-col justify-between rounded-xl bg-[#20243A] p-5 text-white">
          <div>
            <div className="flex items-center justify-between border-b border-white/10 pb-3">
              <p className="text-[10px] font-bold uppercase tracking-[0.15em] text-white/55">Sample record summary</p>
              <span className="rounded-full border border-white/15 px-2 py-1 text-[9px] text-white/55">Example only</span>
            </div>
            <p className="mt-4 text-xs text-white/55">Learner</p>
            <p className="mt-1 text-sm font-semibold">Sample student</p>
          </div>
          <div className="mt-6 grid grid-cols-2 gap-3">
            <div className="rounded-lg bg-white/7 p-3">
              <p className="text-[9px] uppercase tracking-wide text-white/50">Average mark</p>
              <p className="mt-1 text-2xl font-semibold text-[#8be0d9]">{summary.average}%</p>
            </div>
            <div className="rounded-lg bg-white/7 p-3">
              <p className="text-[9px] uppercase tracking-wide text-white/50">Highest sample mark</p>
              <p className="mt-1 text-2xl font-semibold text-white">{summary.highest}%</p>
            </div>
          </div>
          <div className="mt-4 rounded-lg border border-white/10 px-3 py-2.5">
            <p className="text-[10px] text-white/70">{summary.subjects} subject marks included in this example.</p>
          </div>
          <p className="mt-4 text-[9px] leading-4 text-white/45">
            No official grade band, division or qualification is calculated here.
          </p>
        </div>
      </div>
    </div>
  );
}
