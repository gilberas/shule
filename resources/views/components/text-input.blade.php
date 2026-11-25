@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border border-[#E5E7EB] bg-white px-3.5 py-2.5 text-sm text-[#252633] placeholder-[#858795]/70 shadow-xs transition focus:border-[#792B91] focus:outline-none focus:ring-2 focus:ring-[#792B91]/20 disabled:bg-[#F5F5F8]']) }}>
