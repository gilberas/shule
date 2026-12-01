import { useMemo, useState } from "react";
import regionData from "../data/tanzaniaRegions.json";

const REGIONS = regionData.features;
const displayName = (name) => name.replaceAll("-", " ");

export function InteractiveMap() {
  const [activeRegion, setActiveRegion] = useState(REGIONS.find((region) => region.name === "Dar-es-salaam") || REGIONS[0]);
  const [query, setQuery] = useState("");
  const filteredRegions = useMemo(
    () => REGIONS.filter((region) => displayName(region.name).toLowerCase().includes(query.trim().toLowerCase())),
    [query],
  );

  return (
    <div className="grid overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white shadow-[0_24px_70px_-48px_rgba(32,36,58,.42)] lg:grid-cols-[0.93fr_1.07fr]">
      <div className="flex min-w-0 flex-col border-b border-slate-200 p-5 sm:p-7 lg:border-b-0 lg:border-r">
        <div className="flex items-start justify-between gap-4">
          <div>
            <p className="text-[10px] font-bold uppercase tracking-[0.17em] text-[#792B91]">Regional reference</p>
            <h3 className="mt-2 text-xl font-semibold tracking-tight text-[#20243A]">Select a region</h3>
          </div>
          <span className="rounded-full bg-[#eef7f6] px-3 py-1 text-[10px] font-semibold text-[#168b85]">31 regions</span>
        </div>
        <label htmlFor="region-search" className="sr-only">Search regions</label>
        <input
          id="region-search"
          type="search"
          value={query}
          onChange={(event) => setQuery(event.target.value)}
          placeholder="Find a region"
          className="mt-5 w-full rounded-xl border border-slate-200 bg-[#fafbfc] px-3.5 py-2.5 text-sm text-[#20243A] outline-none transition placeholder:text-slate-400 focus:border-[#792B91] focus:ring-2 focus:ring-[#792B91]/10"
        />
        <div className="mt-3 grid max-h-[19rem] grid-cols-2 gap-2 overflow-y-auto pr-1 sm:grid-cols-3 lg:grid-cols-2 xl:grid-cols-3">
          {filteredRegions.map((region) => (
            <button
              key={region.name}
              type="button"
              aria-pressed={activeRegion.name === region.name}
              onClick={() => setActiveRegion(region)}
              className={`rounded-lg border px-2.5 py-2 text-left text-[11px] font-semibold capitalize transition-colors ${
                activeRegion.name === region.name
                  ? "border-[#792B91] bg-[#792B91] text-white"
                  : "border-slate-200 bg-white text-slate-600 hover:border-[#792B91]/40 hover:bg-[#faf7fb] hover:text-[#792B91]"
              }`}
            >
              {displayName(region.name)}
            </button>
          ))}
          {filteredRegions.length === 0 && (
            <p className="col-span-2 py-4 text-sm text-slate-500">No regions match that search.</p>
          )}
        </div>
        <div className="mt-5 rounded-xl bg-[#f7f5f8] p-4">
          <p className="text-[9px] font-bold uppercase tracking-[0.16em] text-slate-500">Selected region</p>
          <p className="mt-1 text-lg font-semibold capitalize text-[#20243A]">{displayName(activeRegion.name)}</p>
          <p className="mt-1 text-xs leading-5 text-slate-500">Geographic reference only. This map does not show Shule customer locations or adoption.</p>
        </div>
      </div>

      <div className="relative flex min-w-0 flex-col justify-center bg-[#20243A] p-4 sm:p-7">
        <div className="flex items-start justify-between gap-3">
          <div>
            <p className="text-[10px] font-bold uppercase tracking-[0.17em] text-[#8be0d9]">Tanzania · administrative regions</p>
            <p className="mt-1 text-sm text-white/65">Choose a shape or use the region list.</p>
          </div>
          <span className="shrink-0 rounded-full border border-white/15 px-2.5 py-1 text-[9px] font-medium text-white/60">2019 boundary data</span>
        </div>
        <div className="mx-auto mt-3 w-full max-w-[35rem]">
          <svg
            viewBox="0 0 520 560"
            role="img"
            aria-labelledby="tanzania-map-title tanzania-map-description"
            className="block h-auto w-full overflow-visible"
          >
            <title id="tanzania-map-title">Interactive map of Tanzania administrative regions</title>
            <desc id="tanzania-map-description">
              Select one of the 31 regions to highlight it. The map shows boundaries only, not Shule customer locations.
            </desc>
            <defs>
              <filter id="region-shadow" x="-20%" y="-20%" width="140%" height="140%">
                <feDropShadow dx="0" dy="7" stdDeviation="6" floodColor="#0d1120" floodOpacity="0.28" />
              </filter>
            </defs>
            <g filter="url(#region-shadow)">
              {REGIONS.map((region) => {
                const selected = activeRegion.name === region.name;
                return (
                  <path
                    key={region.name}
                    d={region.path}
                    fill={selected ? "#792B91" : "#38415b"}
                    fillRule="evenodd"
                    stroke={selected ? "#e6c9ef" : "#aeb8cf"}
                    strokeWidth={selected ? "1.6" : "1"}
                    vectorEffect="non-scaling-stroke"
                    className="cursor-pointer outline-none transition-colors hover:fill-[#397FD0] focus:fill-[#397FD0]"
                    role="button"
                    tabIndex="0"
                    aria-label={`${displayName(region.name)} region`}
                    aria-pressed={selected}
                    onClick={() => setActiveRegion(region)}
                    onKeyDown={(event) => {
                      if (event.key === "Enter" || event.key === " ") {
                        event.preventDefault();
                        setActiveRegion(region);
                      }
                    }}
                  />
                );
              })}
            </g>
          </svg>
        </div>
        <div className="mt-2 flex flex-wrap items-center justify-between gap-2 border-t border-white/10 pt-3 text-[9px] text-white/45">
          <span>Administrative boundaries · 2019</span>
          <a
            href="https://www.geoboundaries.org/"
            target="_blank"
            rel="noreferrer"
            className="font-medium text-white/65 underline decoration-white/30 underline-offset-2 hover:text-white"
          >
            Source: geoBoundaries, CC BY 4.0
          </a>
        </div>
      </div>
    </div>
  );
}
