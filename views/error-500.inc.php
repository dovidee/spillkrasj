    <svg class="terminator" viewBox="0 0 320 380" role="img" aria-label="SpillKrasj-maskoten som kyborg med halve ansiktet i metall, røde øyne og et gevær, stående på en haug med grå hodeskaller av seg selv">
      <defs>
        <radialGradient id="terminator-hode" cx="35%" cy="35%" r="65%">
          <stop offset="0%" stop-color="#ffea79"/>
          <stop offset="50%" stop-color="#ff8c00"/>
          <stop offset="100%" stop-color="#b45309"/>
        </radialGradient>
        <linearGradient id="terminator-krom" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0%" stop-color="#f5f5f4"/>
          <stop offset="45%" stop-color="#a8a29e"/>
          <stop offset="100%" stop-color="#44403c"/>
        </linearGradient>
        <radialGradient id="terminator-skalle" cx="35%" cy="30%" r="70%">
          <stop offset="0%" stop-color="#d6d3d1"/>
          <stop offset="100%" stop-color="#57534e"/>
        </radialGradient>
        <radialGradient id="terminator-brann">
          <stop offset="0%" stop-color="#f54900" stop-opacity="0.35"/>
          <stop offset="100%" stop-color="#f54900" stop-opacity="0"/>
        </radialGradient>
        <filter id="terminator-glod" x="-100%" y="-100%" width="300%" height="300%">
          <feGaussianBlur stdDeviation="2.5" result="blur"/>
          <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
        </filter>
        <symbol id="hodeskalle" viewBox="-24 -24 48 48">
          <circle r="22" fill="url(#terminator-skalle)" stroke="#44403c" stroke-width="1.5"/>
          <ellipse cx="-8" cy="-3" rx="6" ry="7" fill="#1c1917"/>
          <ellipse cx="8" cy="-3" rx="6" ry="7" fill="#1c1917"/>
          <path d="M0 4 L-3 9 L3 9 Z" fill="#1c1917"/>
          <rect x="-9" y="12" width="18" height="6" fill="#e7e5e4" stroke="#44403c"/>
          <path d="M-6 12 V18 M-3 12 V18 M0 12 V18 M3 12 V18 M6 12 V18" stroke="#44403c" stroke-width="0.8"/>
          <path d="M7 -21 L3 -13 L8 -9" stroke="#44403c" stroke-width="1.2" fill="none"/>
        </symbol>
      </defs>

      <ellipse cx="160" cy="360" rx="160" ry="120" fill="url(#terminator-brann)"/>

      <g class="terminator-gnister" fill="#fdc700">
        <circle cx="40" cy="250" r="1.5"/>
        <circle cx="280" cy="230" r="1.5"/>
        <circle cx="70" cy="200" r="1"/>
        <circle cx="250" cy="270" r="1"/>
        <circle cx="300" cy="190" r="1"/>
      </g>

      <use href="#hodeskalle" x="18" y="330" width="48" height="48"/>
      <use href="#hodeskalle" x="58" y="334" width="44" height="44" transform="rotate(-14 80 356)"/>
      <use href="#hodeskalle" x="98" y="330" width="48" height="48" transform="rotate(8 122 354)"/>
      <use href="#hodeskalle" x="138" y="332" width="46" height="46"/>
      <use href="#hodeskalle" x="176" y="330" width="48" height="48" transform="rotate(-6 200 354)"/>
      <use href="#hodeskalle" x="216" y="334" width="44" height="44" transform="rotate(12 238 356)"/>
      <use href="#hodeskalle" x="254" y="330" width="48" height="48"/>
      <use href="#hodeskalle" x="56" y="294" width="46" height="46" transform="rotate(10 79 317)"/>
      <use href="#hodeskalle" x="96" y="292" width="48" height="48"/>
      <use href="#hodeskalle" x="136" y="290" width="48" height="48" transform="rotate(-8 160 314)"/>
      <use href="#hodeskalle" x="176" y="292" width="48" height="48"/>
      <use href="#hodeskalle" x="216" y="294" width="46" height="46" transform="rotate(-12 239 317)"/>

      <rect x="132" y="262" width="22" height="34" fill="#292524"/>
      <rect x="166" y="262" width="22" height="34" fill="#292524"/>
      <rect x="128" y="292" width="28" height="9" rx="2" fill="#0c0a09"/>
      <rect x="164" y="292" width="28" height="9" rx="2" fill="#0c0a09"/>

      <polygon points="126,192 194,192 206,266 114,266" fill="#1d1510" stroke="#57534e" stroke-width="2"/>
      <polygon points="140,192 160,222 148,236" fill="#2b2118"/>
      <polygon points="180,192 160,222 172,236" fill="#2b2118"/>
      <line x1="160" y1="222" x2="160" y2="266" stroke="#57534e" stroke-width="1.5"/>
      <rect x="116" y="250" width="88" height="7" fill="#0c0a09"/>
      <rect x="154" y="249" width="12" height="9" fill="none" stroke="#a8a29e" stroke-width="1.5"/>

      <line x1="130" y1="200" x2="146" y2="242" stroke="#1d1510" stroke-width="15" stroke-linecap="round"/>
      <line x1="190" y1="200" x2="210" y2="238" stroke="#1d1510" stroke-width="15" stroke-linecap="round"/>

      <g transform="rotate(-6 160 238)">
        <polygon points="104,240 136,232 140,248 110,254" fill="#3a2c20"/>
        <rect x="136" y="230" width="56" height="15" rx="2" fill="#292524"/>
        <rect x="192" y="232" width="66" height="6" fill="#57534e"/>
        <rect x="192" y="238" width="58" height="4" fill="#44403c"/>
        <rect x="204" y="238" width="24" height="7" rx="1" fill="#78716c"/>
        <path d="M158 245 Q160 254 166 252" stroke="#57534e" stroke-width="2" fill="none"/>
        <rect x="170" y="226" width="14" height="4" fill="#44403c"/>
        <circle cx="146" cy="242" r="7" fill="#0c0a09"/>
        <circle cx="214" cy="244" r="7" fill="#0c0a09"/>
        <line class="terminator-laser" x1="258" y1="235" x2="330" y2="230" stroke="#ff2a2a" stroke-width="1.2" stroke-opacity="0.8"/>
      </g>

      <circle cx="160" cy="148" r="46" fill="url(#terminator-hode)" stroke="#ffb703" stroke-width="3"/>
      <path d="M160 102 L155 112 L163 122 L156 134 L164 146 L157 160 L163 172 L159 184 L160 194 A46 46 0 0 0 160 102 Z" fill="url(#terminator-krom)"/>
      <path d="M160 102 L155 112 L163 122 L156 134 L164 146 L157 160 L163 172 L159 184 L160 194" stroke="#7c2d12" stroke-width="3" fill="none" stroke-linejoin="round"/>
      <path d="M190 112 L196 122 M200 150 L204 146" stroke="#57534e" stroke-width="1.5"/>
      <line x1="196" y1="156" x2="199" y2="176" stroke="#78716c" stroke-width="3"/>
      <circle cx="196" cy="156" r="2" fill="#44403c"/>
      <circle cx="199" cy="176" r="2" fill="#44403c"/>
      <circle cx="184" cy="114" r="1.3" fill="#57534e"/>
      <circle cx="192" cy="166" r="1.3" fill="#57534e"/>

      <ellipse cx="144" cy="138" rx="5.5" ry="8" fill="#fff"/>
      <ellipse cx="176" cy="138" rx="7.5" ry="10" fill="#0c0a09"/>
      <ellipse class="terminator-oye" cx="176" cy="138" rx="5.5" ry="8" fill="#ff2a2a" filter="url(#terminator-glod)"/>
      <ellipse cx="176" cy="136" rx="1.8" ry="2.6" fill="#ffd0d0"/>
      <path d="M144 166 Q160 157 176 166" stroke="#451a03" stroke-width="4.5" stroke-linecap="round" fill="none"/>
    </svg>
