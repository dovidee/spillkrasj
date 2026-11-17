# Palette
- Bright (main): #fdc700 #f54900
- Opposite (error/urgent): #ff637e #c800de
- Rare (ok): #05df72 #7ccf00

# SpillKrasj: Master Aesthetic & Design Blueprint

## 1. Core Visual Directives & Vibe
- **Retro-Terminal & CRT Realism:** Heavy reliance on dark neon/phosphor color palettes, subtle CRT scanlines (`body::after` styling), and authentic low-fi grit. Completely rejecting sterile, over-polished modern web frameworks or "AI slop" design.
- **Thematic Hardware-Software Fusion:** System errors, crashes, and thermal spikes are treated as physical, in-game narrative elements (e.g., the mascot's sun-halo glowing into an aggressive heat-spike indicator when the database drops).
- **"Black Mirror"-Inspired Vaporwave Dread:** Deceptively cute, bright colors and mascot sprites paired with a dystopian, unhinged recursive loop where system failures feel like survival horror.

## 2. Typography Strategy (Non-AI Slop)
- **Primary Fonts:** Authentic terminal and 8-bit/retro console fonts (VT323, Share Tech Mono, and JetBrains Mono).
- **Application:** Zero generic sans-serif body text; everything from logs to error headers must look like a raw, high-contrast hacker console or a vintage arcade interface.

## 3. Art Direction & Direct Inspirations: Darius Twin (SNES / Arcade Sci-Fi)
- **Biological-Mechanical Hybridization:** Integrating mechanical armor with organic, aquatic, or celestial forms, inspired by iconic Darius Twin bosses (like mechanical space-coelacanths, metallic cephalopods, and cosmic dreadnoughts).
- **Retro Box Art & Color Gradients:** Rich, dramatic contrasts (deep space reds, burning oranges, and electric ocean blues) mirroring classic 16-bit shoot-'em-up cover art and dense, layered sprite details.
- **The Mascot & Boss Identity:** Blending the project's jagged-K sun logo mascot with intimidating, high-contrast retro arcade styling to give UI states the weight of a boss encounter.

# How it is used in the code
- **Fonts:** Share Tech Mono for all text, VT323 for page titles (`h1`) and the title in the hero, JetBrains Mono for codes, IDs and timestamps (`font-mono`). Set as `--skrift-tekst`, `--skrift-tittel` and `--skrift-data` in frontend/css/app.css.
- **Scanlines:** `body::after` in frontend/css/app.css, on all pages.
- **Mascot:** the sun in frontend/mascot.svg. When a step fails on the start screen, the halo pulses red (`.mascot-heat` in frontend/css/start-screen.css).
