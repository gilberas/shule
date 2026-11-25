<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#792B91] to-[#397FD0] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-[#792B91]/30 focus:ring-offset-2 disabled:opacity-50 active:scale-[0.99]']) }}>
    {{ $slot }}
</button>
