<?php
/**
 * Plugin Name: AISWAT Output Buffer Unicode Fix
 * Plugin URI:  https://aiswat.ai
 * Description: Fixes Unicode escape sequences (u2014, u2197, etc.) appearing as
 *              literal text in rendered HTML. Uses output buffering to intercept
 *              the full page and replace all known sequences with real UTF-8 chars.
 * Version:     1.0.0
 * Author:      AISWAT / Manus AI
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// Start output buffering as early as possible (priority 1 = very early)
add_action( 'init', 'aiswat_ob_start', 1 );
add_action( 'shutdown', 'aiswat_ob_end', 999 );

function aiswat_ob_start() {
    ob_start( 'aiswat_fix_unicode_output' );
}

function aiswat_ob_end() {
    if ( ob_get_level() > 0 ) {
        ob_end_flush();
    }
}

/**
 * Replace all known literal Unicode escape sequences with real UTF-8 characters.
 *
 * @param  string $html  The full rendered HTML of the page.
 * @return string        The corrected HTML.
 */
function aiswat_fix_unicode_output( $html ) {
    // Only fix on frontend pages, not admin
    if ( is_admin() ) return $html;

    // ── Map of literal Unicode escape sequences → actual UTF-8 bytes ──────────
    // Add new entries here in the format: 'uXXXX' => "\xHH\xHH\xHH"
    $replacements = array(
        'u2014' => "\xe2\x80\x94",  // — em dash
        'u2013' => "\xe2\x80\x93",  // – en dash
        'u2192' => "\xe2\x86\x92",  // → right arrow
        'u2197' => "\xe2\x86\x97",  // ↗ diagonal arrow
        'u2193' => "\xe2\x86\x93",  // ↓ down arrow
        'u00b7' => "\xc2\xb7",      // · middle dot
        'u25cf' => "\xe2\x97\x8f",  // ● bullet
        'u25b6' => "\xe2\x96\xb6",  // ▶ play triangle
        'u00b0' => "\xc2\xb0",      // ° degree
        'u2032' => "\xe2\x80\xb2",  // ′ prime
        'u2019' => "\xe2\x80\x99",  // ' right single quote
        'u2018' => "\xe2\x80\x98",  // ' left single quote
        'u201c' => "\xe2\x80\x9c",  // " left double quote
        'u201d' => "\xe2\x80\x9d",  // " right double quote
        'u00a9' => "\xc2\xa9",      // © copyright
        'u2550' => "\xe2\x95\x90",  // ═ box drawing
        'u2500' => "\xe2\x94\x80",  // ─ box drawing
        'u2713' => "\xe2\x9c\x93",  // ✓ check mark
        'u26a1' => "\xe2\x9a\xa1",  // ⚡ lightning
        'u26a0' => "\xe2\x9a\xa0",  // ⚠ warning
        'u2728' => "\xe2\x9c\xa8",  // ✨ sparkles
        'u00d7' => "\xc3\x97",      // × multiply
        'u200b' => "\xe2\x80\x8b",  // ​ zero-width space
        'u2026' => "\xe2\x80\xa6",  // … ellipsis
        'u00ae' => "\xc2\xae",      // ® registered
        'u2122' => "\xe2\x84\xa2",  // ™ trademark
        'u2551' => "\xe2\x95\x91",  // ║ box drawing
        'u2554' => "\xe2\x95\x94",  // ╔ box drawing
        'u2557' => "\xe2\x95\x97",  // ╗ box drawing
        'u255a' => "\xe2\x95\x9a",  // ╚ box drawing
        'u255d' => "\xe2\x95\x9d",  // ╝ box drawing
    );

    foreach ( $replacements as $seq => $char ) {
        $html = str_replace( $seq, $char, $html );
    }

    // ── Special rule: replace em dash with comma in 1.1 card description ─────
    // "informed strategic decisions — covering AI solution providers"
    // → "informed strategic decisions, covering AI solution providers"
    $em_dash = "\xe2\x80\x94";
    $html = str_replace(
        'informed strategic decisions ' . $em_dash . ' covering AI solution providers',
        'informed strategic decisions, covering AI solution providers',
        $html
    );

    return $html;
}
