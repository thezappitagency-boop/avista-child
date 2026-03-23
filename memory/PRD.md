# Avista / Skew Slider Project — PRD

## Original Problem Statement
Two projects for the same user:

### Project 1: V3 Skew Slider Widget (COMPLETE)
Fix all bugs in the `v3` Elementor slider widget to restore `v1` scroll behavior and animation feel, while keeping it as a "blank canvas" for content via Elementor template dropdown.

### Project 2: Avista Elementor JSON Templates (COMPLETE)
Create Elementor-importable JSON skeletons for a header, hero section, and bottom bar based on the Oppenheim Group reference site, adapted for the Avista project with custom locations and color palette.

## Architecture

### V3 Plugin Structure
```
cool-slide-skew-widget-v3/
├── cool-slide-skew-widget-v3.php
├── widgets/class-skew-slider-v3-widget.php
└── assets/{css,js,img,fonts}
```

### Avista Elementor Templates
```
avista-elementor-templates/
├── header-hero-bottombar.json   (combined page template)
├── header-only.json             (header section only)
├── hero-only.json               (hero section only)
├── bottombar-only.json          (bottom bar only)
└── README.md                    (import instructions)
```

## What Was Implemented

### Session 1 (2026-02) — V3 Slider (Complete)
- Directory restructure, asset fixes, GSAP CDN loading
- Restored V1 scroll physics and animation feel
- Transparent backgrounds, template dropdown per slide
- Navigation queue for fast scrolling
- Chevron SVGs, fonts, responsive CSS

### Session 2 (2026-03-23) — Avista Elementor Templates (Complete)
- Analyzed Oppenheim Group reference site (index.html, global.css, homepage.css)
- Created 4 Elementor JSON files for import:
  - **Header**: 80px, #13294B bg, logo placeholder (360px) + 3 nav placeholders, Barlow Condensed typography
  - **Hero**: 100vh, video-ready bg with overlay, centered "BUY WITH US"/"SELL WITH US" CTAs with divider underlines, "Our Turf" block (absolute bottom-right) with Cerritos/Playa Sur/Zona Dorada/El Cid
  - **Bottom Bar**: 80px (matches header), #13294B bg, 4 transparent white-outline buttons (LIFESTYLE/PROPERTY TYPE/PRICE/LOCATION) with chevron-down icons and #FF5F0F orange hover
- All files validated as proper JSON, Flexbox Container layout (Elementor 3.6+)
- README with structure diagrams and import instructions

## Color Palette (Avista)
| Token   | Hex       | Usage                    |
|---------|-----------|--------------------------|
| Primary | #13294B   | Header, bottom bar bg    |
| Accent  | #FF5F0F   | Hover states, highlights |
| Text    | #FFFFFF   | All text on dark bg      |

## Backlog
- [ ] P2: Slider skip-2nd-to-last-slide fix (deferred, workaround: duplicate last slide)
- [ ] Keyboard arrow key navigation for slider
- [ ] Auto-play with configurable interval for slider
- [ ] Mobile swipe improvements for slider
