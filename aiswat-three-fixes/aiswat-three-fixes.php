<?php
/**
 * Plugin Name: AISWAT Three Fixes
 * Plugin URI:  https://aiswat.ai
 * Description: Three targeted fixes applied via output buffering:
 *
 *   Fix 1 — Rogue "n" character:
 *     A broken SVG <polygon> tag was split across a line break in the source
 *     HTML, causing the browser to render a stray "n" text node at the bottom
 *     of the Lane 2 service card. Patched by replacing "<polygo\n points=" with
 *     "<polygon points=".
 *
 *   Fix 2 — Animated SVG icons for AI Execution Deep Dive cards:
 *     Injects animated SVG icons above cards 2.1 (FastTrack PoVs — lightning bolt),
 *     2.2 (Agentic MVP Deployment — layered stack), and 2.3 (Automated Executive
 *     Decisions — neural mesh with orbiting signal). All icons use the brand
 *     gradient (teal #00d4ff → purple #7c3aed) and CSS keyframe animations.
 *
 *   Fix 3 — Agentic Gap orbital animation on mobile:
 *     The SVG orbital rings use transform-origin: 210px 210px (absolute SVG units).
 *     On iOS Safari when the SVG is CSS-scaled to a smaller size the rotation origin
 *     falls outside the element, making the animation appear static. Fixed by
 *     switching to transform-box: fill-box + transform-origin: 50% 50% on mobile
 *     via a media query and a JS fallback that forces a repaint.
 *
 * Version:     1.0.0
 * Author:      AISWAT / Manus AI
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'template_redirect', 'aiswat_three_ob_start', 3 );
add_action( 'shutdown', 'aiswat_three_ob_end', 997 );

function aiswat_three_ob_start() {
    if ( ! is_admin() ) ob_start( 'aiswat_three_fix_output' );
}

function aiswat_three_ob_end() {
    if ( ob_get_level() > 0 ) ob_end_flush();
}

function aiswat_three_fix_output( $html ) {
    if ( is_admin() ) return $html;

    /* ══════════════════════════════════════════════════════════════════════
       FIX 1: Remove rogue "n" — patch broken <polygo\n points= tag
       ══════════════════════════════════════════════════════════════════════ */
    $html = str_replace( "<polygo\n points=",   '<polygon points=', $html );
    $html = str_replace( "<polygo\r\n points=", '<polygon points=', $html );

    /* ══════════════════════════════════════════════════════════════════════
       FIX 2: Animated SVG icons for AI Execution Deep Dive cards 2.1/2.2/2.3
       ══════════════════════════════════════════════════════════════════════ */

    // ── Card 2.1: FastTrack PoVs — Lightning bolt with pulsing dots ──────────
    $icon_21 = '<div class="dd-icon dd-icon-21" aria-hidden="true">
<svg class="dd-icon-svg" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="dd-grad-21" x1="0" y1="0" x2="32" y2="32" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#00d4ff"/>
      <stop offset="100%" stop-color="#7c3aed"/>
    </linearGradient>
    <filter id="dd-glow-21">
      <feGaussianBlur stdDeviation="1.5" result="blur"/>
      <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
    </filter>
  </defs>
  <path d="M18 3L8 18h8l-2 11 14-15h-8z" fill="url(#dd-grad-21)" filter="url(#dd-glow-21)" opacity="0.9"/>
  <circle class="dd-pulse-1" cx="6" cy="10" r="2" fill="#00d4ff"/>
  <circle class="dd-pulse-2" cx="26" cy="22" r="2" fill="#7c3aed"/>
</svg>
</div>';

    // ── Card 2.2: Agentic MVP Deployment — Layered stack with ascending dot ───
    $icon_22 = '<div class="dd-icon dd-icon-22" aria-hidden="true">
<svg class="dd-icon-svg" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="dd-grad-22" x1="0" y1="0" x2="32" y2="32" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#00d4ff"/>
      <stop offset="100%" stop-color="#7c3aed"/>
    </linearGradient>
    <filter id="dd-glow-22">
      <feGaussianBlur stdDeviation="1.5" result="blur"/>
      <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
    </filter>
  </defs>
  <!-- Layer 1 (bottom) -->
  <ellipse cx="16" cy="24" rx="11" ry="3.5" stroke="url(#dd-grad-22)" stroke-width="1.5" fill="none" opacity="0.5"/>
  <!-- Layer 2 (middle) -->
  <ellipse cx="16" cy="17" rx="11" ry="3.5" stroke="url(#dd-grad-22)" stroke-width="1.5" fill="none" opacity="0.75"/>
  <!-- Layer 3 (top) -->
  <ellipse cx="16" cy="10" rx="11" ry="3.5" stroke="url(#dd-grad-22)" stroke-width="2" fill="none" filter="url(#dd-glow-22)"/>
  <!-- Ascending dot -->
  <circle class="dd-ascend" cx="16" cy="24" r="2.5" fill="#00d4ff" filter="url(#dd-glow-22)"/>
</svg>
</div>';

    // ── Card 2.3: Automated Executive Decisions — Neural mesh + orbiting signal
    $icon_23 = '<div class="dd-icon dd-icon-23" aria-hidden="true">
<svg class="dd-icon-svg" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="dd-grad-23" x1="0" y1="0" x2="32" y2="32" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#00d4ff"/>
      <stop offset="100%" stop-color="#7c3aed"/>
    </linearGradient>
    <filter id="dd-glow-23">
      <feGaussianBlur stdDeviation="1.5" result="blur"/>
      <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
    </filter>
  </defs>
  <!-- Outer orbit ring (dashed) -->
  <circle cx="16" cy="16" r="12" stroke="url(#dd-grad-23)" stroke-width="1" fill="none" opacity="0.3" stroke-dasharray="3 3"/>
  <!-- Centre node (pulsing) -->
  <circle class="dd-node-pulse" cx="16" cy="16" r="3" fill="url(#dd-grad-23)" filter="url(#dd-glow-23)"/>
  <!-- Satellite nodes -->
  <circle cx="16" cy="5"  r="2" fill="#00d4ff" opacity="0.8"/>
  <circle cx="25" cy="21" r="2" fill="#7c3aed" opacity="0.8"/>
  <circle cx="7"  cy="21" r="2" fill="#00d4ff" opacity="0.8"/>
  <!-- Connection lines -->
  <line x1="16" y1="16" x2="16" y2="7"  stroke="url(#dd-grad-23)" stroke-width="1" opacity="0.5"/>
  <line x1="16" y1="16" x2="24" y2="21" stroke="url(#dd-grad-23)" stroke-width="1" opacity="0.5"/>
  <line x1="16" y1="16" x2="8"  y2="21" stroke="url(#dd-grad-23)" stroke-width="1" opacity="0.5"/>
  <!-- Orbiting signal dot -->
  <circle class="dd-signal" cx="16" cy="4" r="2" fill="#00d4ff" filter="url(#dd-glow-23)"/>
</svg>
</div>';

    // ── CSS for icons and animations ─────────────────────────────────────────
    $icon_css = '<style id="aiswat-dd-icons">
.dd-icon {
    display: flex;
    align-items: center;
    margin-bottom: 0.75rem;
    width: fit-content;
}
.dd-icon-svg {
    width: 36px !important;
    height: 36px !important;
    flex-shrink: 0;
    overflow: visible;
}

/* 2.1 — Pulsing dots */
@keyframes dd-pulse {
    0%, 100% { r: 2; opacity: 1; }
    50%       { r: 3.5; opacity: 0.5; }
}
.dd-pulse-1 { animation: dd-pulse 1.4s ease-in-out infinite; }
.dd-pulse-2 { animation: dd-pulse 1.4s ease-in-out infinite 0.7s; }

/* 2.2 — Ascending dot */
@keyframes dd-ascend {
    0%   { transform: translateY(0px);   opacity: 1; }
    50%  { transform: translateY(-14px); opacity: 0.6; }
    51%  { transform: translateY(0px);   opacity: 0; }
    52%  { opacity: 0; }
    100% { transform: translateY(0px);   opacity: 1; }
}
.dd-ascend {
    animation: dd-ascend 2.2s ease-in-out infinite;
    transform-box: fill-box;
    transform-origin: center;
}

/* 2.3 — Pulsing centre node */
@keyframes dd-node-pulse {
    0%, 100% { r: 3;   opacity: 1; }
    50%       { r: 4.5; opacity: 0.7; }
}
.dd-node-pulse { animation: dd-node-pulse 2s ease-in-out infinite; }

/* 2.3 — Orbiting signal dot */
@keyframes dd-signal {
    0%   { transform: translate(0px,  -9px); opacity: 1;   }
    25%  { transform: translate(-10px, 0px); opacity: 0.8; }
    50%  { transform: translate(0px,   9px); opacity: 1;   }
    75%  { transform: translate(10px,  0px); opacity: 0.8; }
    100% { transform: translate(0px,  -9px); opacity: 1;   }
}
.dd-signal {
    animation: dd-signal 3s linear infinite;
    transform-box: fill-box;
    transform-origin: center;
}
</style>';

    // Inject icon CSS before </head>
    $html = str_replace( '</head>', $icon_css . "\n</head>", $html );

    // Inject icons before each card's number div
    $html = str_replace( '<div class="dd-num">2.1</div>', $icon_21 . '<div class="dd-num">2.1</div>', $html );
    $html = str_replace( '<div class="dd-num">2.2</div>', $icon_22 . '<div class="dd-num">2.2</div>', $html );
    $html = str_replace( '<div class="dd-num">2.3</div>', $icon_23 . '<div class="dd-num">2.3</div>', $html );

    /* ══════════════════════════════════════════════════════════════════════
       FIX 3: Agentic Gap orbital animation — mobile iOS Safari fix
       ══════════════════════════════════════════════════════════════════════ */
    $mobile_fix_css = '<style id="aiswat-orbital-mobile-fix">
/* Base: ensure transform-box is set for all browsers */
.ag-ring-1-group,
.ag-ring-2-group,
.ag-ring-3-group,
.ag-ring-4-group {
    transform-origin: 210px 210px !important;
    transform-box: fill-box !important;
}

/* Mobile: switch to percentage-based origin (works correctly on iOS Safari) */
@media (max-width: 1024px) {
    .ag-ring-1-group,
    .ag-ring-2-group,
    .ag-ring-3-group,
    .ag-ring-4-group {
        transform-box: fill-box !important;
        transform-origin: 50% 50% !important;
    }
    /* Re-declare animations to force repaint on iOS */
    .ag-ring-1-group { animation: ag-rotate-cw  60s linear infinite !important; }
    .ag-ring-2-group { animation: ag-rotate-ccw 45s linear infinite !important; }
    .ag-ring-3-group { animation: ag-rotate-cw  35s linear infinite !important; }
    .ag-ring-4-group { animation: ag-rotate-ccw 25s linear infinite !important; }
}

/* Ensure SVG container is visible and not clipped on mobile */
@media (max-width: 1024px) {
    .ag-orbital-svg { display: block !important; overflow: visible !important; }
    .about-orb      { overflow: visible !important; }
}

/* Slow down (don't stop) for users who prefer reduced motion */
@media (prefers-reduced-motion: reduce) {
    .ag-ring-1-group,
    .ag-ring-2-group,
    .ag-ring-3-group,
    .ag-ring-4-group {
        animation-duration: 120s !important;
        animation-iteration-count: infinite !important;
    }
}
</style>';

    $html = str_replace( '</head>', $mobile_fix_css . "\n</head>", $html );

    // JS fallback: patches dynamically injected SVG rings on mobile
    $mobile_fix_js = '<script id="aiswat-orbital-mobile-fix-js">
(function () {
    function fixOrbitalMobile() {
        if (window.innerWidth > 1024) return;
        var rings = document.querySelectorAll(
            ".ag-ring-1-group, .ag-ring-2-group, .ag-ring-3-group, .ag-ring-4-group"
        );
        rings.forEach(function (ring) {
            ring.style.transformBox = "fill-box";
            ring.style.transformOrigin = "50% 50%";
            // Force iOS repaint by toggling animation
            var anim = window.getComputedStyle(ring).animation;
            ring.style.animation = "none";
            ring.offsetHeight; // trigger reflow
            ring.style.animation = anim || "";
        });
        // Fix counter-rotating label groups inside rings
        document.querySelectorAll(
            ".ag-ring-1-group > g, .ag-ring-2-group > g, .ag-ring-3-group > g, .ag-ring-4-group > g"
        ).forEach(function (g) {
            g.style.transformBox = "fill-box";
            g.style.transformOrigin = "50% 50%";
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", function () {
            setTimeout(fixOrbitalMobile, 200);
        });
    } else {
        setTimeout(fixOrbitalMobile, 200);
    }
    window.addEventListener("resize", function () {
        setTimeout(fixOrbitalMobile, 100);
    });
})();
</script>';

    $html = str_replace( '</body>', $mobile_fix_js . "\n</body>", $html );

    return $html;
}
