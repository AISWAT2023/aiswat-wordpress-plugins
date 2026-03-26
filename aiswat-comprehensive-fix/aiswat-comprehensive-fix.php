<?php
/**
 * Plugin Name: AISWAT Comprehensive Layout & Unicode Fix
 * Plugin URI:  https://aiswat.ai
 * Description: Output-buffer plugin that fixes multiple layout issues:
 *              (1) Watch Demo buttons moved below description text (not inline),
 *              (2) 01/02 service number + title displayed inline,
 *              (3) Industry card icon + title on same line,
 *              (4) Deep-dive card number + title on same line,
 *              (5) Em dash → comma replacement in 1.1 description.
 * Version:     1.0.0
 * Author:      AISWAT / Manus AI
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'template_redirect', 'aiswat_comp_ob_start', 1 );
add_action( 'shutdown', 'aiswat_comp_ob_end', 999 );

function aiswat_comp_ob_start() {
    if ( ! is_admin() ) {
        ob_start( 'aiswat_comp_fix_output' );
    }
}

function aiswat_comp_ob_end() {
    if ( ob_get_level() > 0 ) ob_end_flush();
}

function aiswat_comp_fix_output( $html ) {
    if ( is_admin() ) return $html;

    // ── 1. Inject CSS fixes ───────────────────────────────────────────────────
    $css = '<style id="aiswat-comp-fix">
/* Watch Demo button: always below description, never inline */
.uc-watch-btn {
    display: block !important;
    margin-top: 1rem !important;
    width: fit-content !important;
    clear: both !important;
}
.uc-desc {
    display: block !important;
}

/* Service description: larger font for readability */
.service-desc {
    font-size: 1.05rem !important;
    line-height: 1.75 !important;
    color: rgba(255,255,255,0.75) !important;
}

/* Industry cards: icon + title on same line */
.industry-card .industry-icon {
    display: inline-flex !important;
    align-items: center !important;
    margin-bottom: 0 !important;
    margin-right: 0.6rem !important;
    vertical-align: middle !important;
    font-size: 1.5rem !important;
}
.industry-card .industry-name {
    display: inline !important;
    vertical-align: middle !important;
    margin-bottom: 0 !important;
}
.industry-card-top {
    display: flex !important;
    align-items: center !important;
    gap: 0.6rem !important;
    margin-bottom: 0.75rem !important;
    flex-wrap: nowrap !important;
}
.industry-card .industry-desc {
    display: block !important;
    margin-top: 0 !important;
}

/* Deep-dive cards: number + title on same line */
.dd-card .dd-num {
    display: inline !important;
    font-size: 0.65rem !important;
    margin-bottom: 0 !important;
    margin-right: 0.5rem !important;
    vertical-align: baseline !important;
}
.dd-card .dd-title {
    display: inline !important;
    font-size: 0.9rem !important;
    margin-bottom: 0 !important;
    vertical-align: baseline !important;
}
.dd-card-header {
    display: block;
    margin-bottom: 0.6rem;
}

/* Mobile */
@media (max-width: 768px) {
    .industry-card-top { flex-wrap: wrap !important; }
    .service-card .service-num { font-size: 1.8rem !important; }
    .service-card .service-title { font-size: 1.2rem !important; }
}
</style>';

    $html = str_replace( '</head>', $css . '</head>', $html );

    // ── 2. Move Watch Demo buttons outside <p> tags ───────────────────────────
    // Before: <p class="uc-desc">...text...<a class="uc-watch-btn"...>...</a></p>
    // After:  <p class="uc-desc">...text...</p><a class="uc-watch-btn"...>...</a>
    $html = preg_replace(
        '/(<p class="uc-desc">)(.*?)(<a[^>]+class="uc-watch-btn"[^>]*>.*?<\/a>)(<\/p>)/s',
        '$1$2$4$3',
        $html
    );

    // ── 3. Wrap industry icon + name in .industry-card-top ────────────────────
    $html = preg_replace(
        '/(<span class="industry-icon">.*?<\/span>)\s*\n?\s*(<div class="industry-name">)/s',
        '<div class="industry-card-top">$1$2',
        $html
    );
    $html = preg_replace(
        '/(<div class="industry-card-top">.*?<\/div>)\s*\n?\s*(<div class="industry-desc">)/s',
        '$1</div>$2',
        $html
    );

    // ── 4. Wrap service number + title in .service-card-header ────────────────
    $html = preg_replace(
        '/(<div class="service-num">.*?<\/div>)\s*\n?\s*(<div class="service-title">)/s',
        '<div class="service-card-header">$1$2',
        $html
    );
    $html = preg_replace(
        '/(<div class="service-card-header">.*?<\/div>\s*<\/div>)\s*\n?\s*(<p class="service-desc">)/s',
        '$1</div>$2',
        $html
    );

    // ── 5. Wrap deep-dive number + title in .dd-card-header ──────────────────
    $html = preg_replace(
        '/(<div class="dd-num">.*?<\/div>)\s*\n?\s*(<div class="dd-title">)/s',
        '<div class="dd-card-header">$1$2',
        $html
    );
    $html = preg_replace(
        '/(<div class="dd-card-header">.*?<\/div>\s*<\/div>)\s*\n?\s*(<p class="dd-desc">)/s',
        '$1</div>$2',
        $html
    );

    // ── 6. Replace em dash with comma in 1.1 description ─────────────────────
    // Handles HTML entity, named entity, raw UTF-8, and literal escape variants
    $em = chr(0xe2) . chr(0x80) . chr(0x94);
    foreach ( array(
        'informed strategic decisions &#8212; covering AI solution providers',
        'informed strategic decisions &mdash; covering AI solution providers',
        'informed strategic decisions ' . $em . ' covering AI solution providers',
        'informed strategic decisions \u2014 covering AI solution providers',
    ) as $pattern ) {
        $html = str_replace( $pattern, 'informed strategic decisions, covering AI solution providers', $html );
    }

    return $html;
}
