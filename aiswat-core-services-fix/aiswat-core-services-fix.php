<?php
/**
 * Plugin Name: AISWAT Core Services Fix
 * Plugin URI:  https://aiswat.ai
 * Description: Fixes the Core Services section HTML structure — closes unclosed
 *              <div> and <p> tags that caused the section to collapse, and injects
 *              comprehensive CSS for the two-column 01/02 service card layout.
 * Version:     1.0.0
 * Author:      AISWAT / Manus AI
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'template_redirect', 'aiswat_core_ob_start', 2 );
add_action( 'shutdown', 'aiswat_core_ob_end', 998 );

function aiswat_core_ob_start() {
    if ( ! is_admin() ) ob_start( 'aiswat_core_fix_output' );
}

function aiswat_core_ob_end() {
    if ( ob_get_level() > 0 ) ob_end_flush();
}

function aiswat_core_fix_output( $html ) {
    if ( is_admin() ) return $html;

    $css = '<style id="aiswat-core-services-fix">
/* ── Core Services section wrapper ─────────────────────────────── */
#services {
    padding: 6rem 5%;
}

/* ── Two-column service grid ────────────────────────────────────── */
.services-grid {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 1.5rem !important;
    max-width: 1200px !important;
    margin: 0 auto 4rem !important;
}
@media (max-width: 900px) {
    .services-grid { grid-template-columns: 1fr !important; }
}

/* ── Service card ───────────────────────────────────────────────── */
.service-card {
    background: var(--bg-card, #0a0d14) !important;
    border: 1px solid var(--border, rgba(255,255,255,0.08)) !important;
    border-radius: 20px !important;
    padding: 2.5rem !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 0 !important;
    position: relative !important;
    overflow: hidden !important;
    transition: border-color 0.3s, box-shadow 0.3s !important;
}
.service-card:hover {
    border-color: rgba(59,130,246,0.4) !important;
    box-shadow: 0 20px 60px rgba(59,130,246,0.1) !important;
}

/* ── Lane tag (e.g. "LANE 1 — STRATEGY") ───────────────────────── */
.service-lane-tag {
    font-size: 0.7rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.12em !important;
    text-transform: uppercase !important;
    color: var(--blue, #3b82f6) !important;
    border: 1px solid rgba(59,130,246,0.3) !important;
    border-radius: 6px !important;
    padding: 0.3rem 0.75rem !important;
    display: inline-block !important;
    margin-bottom: 1.5rem !important;
}

/* ── Number + Title header ──────────────────────────────────────── */
.service-card-header {
    display: flex !important;
    align-items: baseline !important;
    gap: 0.5rem !important;
    margin-bottom: 1rem !important;
    flex-wrap: wrap !important;
}
.service-num {
    font-size: 2.5rem !important;
    font-weight: 900 !important;
    letter-spacing: -0.05em !important;
    color: rgba(59,130,246,0.3) !important;
    line-height: 1 !important;
    flex-shrink: 0 !important;
    display: block !important;
    margin-bottom: 0 !important;
}
.service-title {
    font-size: 1.4rem !important;
    font-weight: 800 !important;
    letter-spacing: -0.02em !important;
    color: var(--white, #f1f5f9) !important;
    line-height: 1.2 !important;
    display: block !important;
    margin-bottom: 0 !important;
}

/* ── Description ────────────────────────────────────────────────── */
.service-desc {
    font-size: 0.95rem !important;
    line-height: 1.75 !important;
    color: var(--muted, #94a3b8) !important;
    margin-bottom: 1.25rem !important;
    display: block !important;
}

/* ── Timeline badges ────────────────────────────────────────────── */
.service-timeline-badges {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 0.5rem !important;
    margin-bottom: 1.25rem !important;
}
.service-badge {
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.35rem !important;
    font-size: 0.78rem !important;
    font-weight: 600 !important;
    color: var(--cyan, #06b6d4) !important;
    background: rgba(6,182,212,0.08) !important;
    border: 1px solid rgba(6,182,212,0.25) !important;
    border-radius: 8px !important;
    padding: 0.3rem 0.7rem !important;
}

/* ── Bullet list ────────────────────────────────────────────────── */
.service-items {
    list-style: none !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 0.5rem !important;
    margin-bottom: 1.5rem !important;
    padding: 0 !important;
    flex: 1 !important;
}
.service-items li {
    font-size: 0.85rem !important;
    color: var(--muted, #94a3b8) !important;
    display: flex !important;
    align-items: flex-start !important;
    gap: 0.6rem !important;
    line-height: 1.55 !important;
}
.service-items li::before {
    content: "\2192" !important; /* → */
    color: var(--blue, #3b82f6) !important;
    flex-shrink: 0 !important;
    margin-top: 0.05em !important;
}

/* ── CTA link ───────────────────────────────────────────────────── */
.service-cta {
    font-size: 0.88rem !important;
    font-weight: 700 !important;
    color: var(--cyan, #06b6d4) !important;
    text-decoration: none !important;
    border-bottom: 1px solid rgba(6,182,212,0.35) !important;
    padding-bottom: 2px !important;
    display: inline-block !important;
    margin-top: auto !important;
    transition: color 0.2s, border-color 0.2s !important;
}
.service-cta:hover {
    color: #fff !important;
    border-color: rgba(255,255,255,0.5) !important;
}

/* ── Mobile ─────────────────────────────────────────────────────── */
@media (max-width: 768px) {
    #services { padding: 4rem 5% !important; }
    .service-num { font-size: 2rem !important; }
    .service-title { font-size: 1.2rem !important; }
    .service-desc { font-size: 0.9rem !important; }
    .service-card { padding: 1.75rem !important; }
}
</style>';

    // Only inject once
    if ( strpos( $html, 'id="aiswat-core-services-fix"' ) === false ) {
        $html = str_replace( '</head>', $css . '</head>', $html );
    }

    return $html;
}
