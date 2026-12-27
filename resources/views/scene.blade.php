<svg class="sk-backdrop" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMax slice">
    <defs>
        <linearGradient id="hb-beam" x1="1" x2="0">
            <stop stop-color="var(--sk-glow)" stop-opacity=".42" />
            <stop offset="1" stop-color="var(--sk-glow)" stop-opacity="0" />
        </linearGradient>
        <linearGradient id="hb-beam-2" x1="0" x2="1">
            <stop stop-color="var(--sk-glow)" stop-opacity=".42" />
            <stop offset="1" stop-color="var(--sk-glow)" stop-opacity="0" />
        </linearGradient>
        <radialGradient id="hb-lamp">
            <stop stop-color="var(--sk-glow)" stop-opacity=".55" />
            <stop offset="1" stop-color="var(--sk-glow)" stop-opacity="0" />
        </radialGradient>
    </defs>
    <path d="M1212 338 0 120V470Z" fill="url(#hb-beam)" />
    <path d="M1212 338 1440 292V392Z" fill="url(#hb-beam-2)" />
    <circle cx="1212" cy="338" r="150" fill="url(#hb-lamp)" />
    <path d="M1080 800q36-74 132-78 104 2 140 78Z" fill="var(--rock)" />
    <path d="M1186 372h52l16 372h-84Z" fill="var(--tower)" />
    <path d="M1183 442h58l3.500 72h-65ZM1176.800 586h70.400l3.200 72h-76.800Z" fill="var(--sk-glow)" opacity=".85" />
    <path d="M1174 358h76v14h-76ZM1190 318h44v40h-44Z" fill="var(--tower)" />
    <path d="M1196 324h32v30h-32Z" fill="var(--sk-glow)" />
    <path d="M1184 318q28-34 56 0Z" fill="var(--tower)" />
    <path d="M0 772q90-26 180 0t180 0 180 0 180 0 180 0 180 0 180 0 180 0V900H0Z" fill="var(--sea-1)" />
    <path d="M0 812q120-28 240 0t240 0 240 0 240 0 240 0 240 0V900H0Z" fill="var(--sea-2)" />
    <path d="M0 856q90-22 180 0t180 0 180 0 180 0 180 0 180 0 180 0 180 0V900H0Z" fill="var(--sea-3)" />
</svg>
@if ($code)
    <svg class="sk-figure" viewBox="0 0 600 250">
        <defs>
            <clipPath id="hb-dry">
                <path d="M0 0H600V196q-37.500-18-75 0t-75 0-75 0-75 0-75 0-75 0-75 0-75 0Z" />
            </clipPath>
        </defs>
        <text
            x="300"
            y="226"
            text-anchor="middle"
            font-size="272"
            font-weight="600"
            letter-spacing="-6"
            fill="var(--sea-mark)"
            clip-path="url(#hb-dry)"
        >
            {{ $code }}
        </text>
        <g fill="none" stroke-width="5" stroke-linecap="round">
            <path d="M40 197q32.500-17 65 0t65 0 65 0 65 0 65 0 65 0 65 0 65 0" stroke="var(--sk-glow)" />
            <path
                d="M120 220q30-15 60 0t60 0 60 0 60 0 60 0 60 0M210 241q30-14 60 0t60 0 60 0"
                stroke="var(--sea-mark)"
                opacity=".4"
            />
        </g>
    </svg>
@endif
