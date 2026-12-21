{{-- Ilustrasi dekoratif hero (SVG buatan sendiri, bukan foto). Label memakai data asli dari master. --}}
<div class="pointer-events-none absolute inset-0 hidden lg:block" aria-hidden="true">

    {{-- Timbangan dengan jarum bergoyang --}}
    <div class="float-card glass-card absolute top-28 left-[3%] w-44 p-4 xl:left-[6%]">
        <svg viewBox="0 0 120 110" class="w-full">
            <defs>
                <linearGradient id="g-scale" x1="0" x2="0" y1="0" y2="1">
                    <stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#e6ecf5"/>
                </linearGradient>
            </defs>
            <rect x="22" y="14" width="76" height="8" rx="4" fill="#fde68a"/>
            <rect x="56" y="20" width="8" height="14" fill="#fcd34d"/>
            <rect x="14" y="32" width="92" height="70" rx="18" fill="url(#g-scale)"/>
            <circle cx="60" cy="66" r="26" fill="#fff" stroke="#b2c6e2" stroke-width="4"/>
            <g stroke="#94a3b8" stroke-width="2" stroke-linecap="round">
                <path d="M60 44v5M41 52l3 3M79 52l-3 3M36 66h5M84 66h-5"/>
            </g>
            <g class="needle" style="transform-origin: 60px 66px">
                <path d="M60 66 L60 46" stroke="#ef4444" stroke-width="3" stroke-linecap="round"/>
            </g>
            <circle cx="60" cy="66" r="4" fill="#1b3c6a"/>
        </svg>
        <p class="mt-1 text-center text-xs font-bold text-white">Satuan standar</p>
    </div>

    {{-- Wortel --}}
    <div class="float-card glass-card absolute top-80 left-[10%] w-36 p-3 [animation-delay:-2s] xl:left-[13%]">
        <svg viewBox="0 0 100 80" class="mx-auto h-16">
            <path d="M58 20c6-12 14-16 22-14-4 6-10 10-16 12M58 20c2-10-2-16-8-18 0 8 2 14 6 18M60 22c10-4 18-2 22 4-8 2-14 0-20-2" fill="#22c55e"/>
            <path d="M62 22c6 4 6 10 2 16L22 72c-4 3-8-1-5-5l33-44c4-4 8-4 12-1Z" fill="#fb923c"/>
            <path d="M40 40l6 4M32 52l5 3M48 30l5 3" stroke="#ea580c" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
        <p class="label-chip">1 buah ≈ 92 g</p>
    </div>

    {{-- Ikan --}}
    <div class="float-card glass-card absolute top-28 right-[3%] w-44 p-4 [animation-delay:-4s] xl:right-[6%]">
        <svg viewBox="0 0 120 70" class="w-full">
            <path d="M92 35l22-18v36Z" fill="#38bdf8"/>
            <ellipse cx="54" cy="35" rx="44" ry="22" fill="#7dd3fc"/>
            <path d="M20 35c10-16 50-22 72 0-22 20-62 16-72 0Z" fill="#bae6fd" opacity=".7"/>
            <path d="M50 14c6 6 6 14 0 21M64 15c5 6 5 13 0 20" stroke="#38bdf8" stroke-width="2.5" fill="none" stroke-linecap="round"/>
            <circle cx="26" cy="31" r="5" fill="#fff"/><circle cx="25" cy="31" r="2.5" fill="#0f172a"/>
            <path d="M44 56l8 8 6-8" fill="#38bdf8"/>
        </svg>
        <p class="label-chip">1 ekor ≈ 210 g</p>
    </div>

    {{-- Sayur ikat --}}
    <div class="float-card glass-card absolute top-80 right-[10%] w-36 p-3 [animation-delay:-1s] xl:right-[13%]">
        <svg viewBox="0 0 100 80" class="mx-auto h-16">
            <path d="M50 78V40" stroke="#16a34a" stroke-width="4" stroke-linecap="round"/>
            <path d="M44 78l4-36M56 78l-4-36" stroke="#15803d" stroke-width="3" stroke-linecap="round"/>
            <ellipse cx="34" cy="26" rx="14" ry="20" fill="#4ade80" transform="rotate(-25 34 26)"/>
            <ellipse cx="66" cy="26" rx="14" ry="20" fill="#22c55e" transform="rotate(25 66 26)"/>
            <ellipse cx="50" cy="20" rx="13" ry="20" fill="#86efac"/>
            <rect x="40" y="52" width="20" height="7" rx="3" fill="#f59e0b"/>
        </svg>
        <p class="label-chip">1 ikat ≈ 155 g</p>
    </div>

    {{-- Gelembung kecil: cabai & bungkus --}}
    <div class="float-card glass-card absolute top-[14rem] left-[22%] hidden size-16 place-items-center rounded-full p-3 [animation-delay:-3s] 2xl:grid">
        <svg viewBox="0 0 60 60" class="h-9">
            <path d="M40 12c4 0 6 4 4 6" stroke="#16a34a" stroke-width="4" fill="none" stroke-linecap="round"/>
            <path d="M42 18c4 14-8 34-30 36 14-8 20-22 22-34 2-4 6-4 8-2Z" fill="#ef4444"/>
        </svg>
    </div>
    <div class="float-card glass-card absolute top-[13rem] right-[22%] hidden size-16 place-items-center rounded-full p-3 [animation-delay:-5s] 2xl:grid">
        <svg viewBox="0 0 60 60" class="h-9">
            <path d="M14 10l4 3 4-3 4 3 4-3 4 3 4-3 4 3 4-3v42H14Z" fill="#fde68a"/>
            <rect x="20" y="24" width="20" height="14" rx="3" fill="#f97316"/>
            <path d="M20 44h20" stroke="#f59e0b" stroke-width="3" stroke-linecap="round"/>
        </svg>
    </div>

</div>
