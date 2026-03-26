<?php
/**
 * Plugin Name: AISWAT Design Enhancement v1
 * Plugin URI:  https://aiswat.ai
 * Description: Implements all 13 design improvements benchmarked against Apple.com
 *              and fundamental.tech:
 *              (1)  Frosted-glass nav that becomes opaque on scroll
 *              (2)  Full pill-shaped primary/secondary buttons
 *              (3)  Card depth + hover lift with spring easing
 *              (4)  Gradient stat numbers with accent underline
 *              (5)  Section eyebrow labels with left border accent
 *              (6)  Platform strip scroll/marquee animation
 *              (7)  Animated underline on CTA links
 *              (8)  Keyboard focus states (accessibility)
 *              (9)  Scroll-to-top button refinement
 *              (10) Scroll-triggered fade-in for cards (IntersectionObserver)
 *              (11) Animated stat counter on first viewport entry
 *              (12) Card 3D tilt on desktop hover
 *              (13) Button ripple click effect
 * Version:     1.0.0
 * Author:      AISWAT / Manus AI
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_enqueue_scripts', 'aiswat_design_enqueue' );

function aiswat_design_enqueue() {
    // Register a dummy handle so we can attach inline CSS/JS
    wp_register_style( 'aiswat-design-enhancement', false );
    wp_enqueue_style( 'aiswat-design-enhancement' );
    wp_add_inline_style( 'aiswat-design-enhancement', aiswat_design_css() );

    wp_register_script( 'aiswat-design-enhancement', false, array(), false, true );
    wp_enqueue_script( 'aiswat-design-enhancement' );
    wp_add_inline_script( 'aiswat-design-enhancement', aiswat_design_js() );
}

/* ═══════════════════════════════════════════════════════════════════════════
   CSS
   ═══════════════════════════════════════════════════════════════════════════ */
function aiswat_design_css() {
    return '
/* ── 1. NAV — Frosted glass, transparent at top ─────────────────────────── */
#main-nav,
.site-header,
header.site-header {
    position: fixed !important;
    top: 0 !important; left: 0 !important; right: 0 !important;
    z-index: 9999 !important;
    background: transparent !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    border-bottom: 1px solid transparent !important;
    transition:
        background 0.35s cubic-bezier(0.4,0,0.2,1),
        backdrop-filter 0.35s cubic-bezier(0.4,0,0.2,1),
        border-color 0.35s cubic-bezier(0.4,0,0.2,1),
        box-shadow 0.35s cubic-bezier(0.4,0,0.2,1) !important;
}
/* JS adds .scrolled when window.scrollY > 20 */
#main-nav.scrolled,
.site-header.scrolled {
    background: rgba(6,8,15,0.82) !important;
    backdrop-filter: blur(20px) saturate(200%) !important;
    -webkit-backdrop-filter: blur(20px) saturate(200%) !important;
    border-bottom-color: rgba(255,255,255,0.07) !important;
    box-shadow: 0 1px 40px rgba(0,0,0,0.4) !important;
}

/* ── 2. BUTTONS — Full pill shape ────────────────────────────────────────── */
.hero-cta-primary,
.btn-primary,
a.hero-cta-primary {
    border-radius: 980px !important;
    background: linear-gradient(135deg, #3b82f6 0%, #7c3aed 100%) !important;
    border: none !important;
    color: #fff !important;
    font-weight: 700 !important;
    letter-spacing: 0.01em !important;
    padding: 0.75rem 1.75rem !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease !important;
    box-shadow: 0 4px 20px rgba(59,130,246,0.35) !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.4rem !important;
}
.hero-cta-primary:hover,
.btn-primary:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 30px rgba(59,130,246,0.5) !important;
    opacity: 0.95 !important;
}
.hero-cta-secondary,
.btn-secondary,
a.hero-cta-secondary {
    border-radius: 980px !important;
    border: 1px solid rgba(255,255,255,0.25) !important;
    background: transparent !important;
    color: rgba(255,255,255,0.85) !important;
    font-weight: 600 !important;
    padding: 0.75rem 1.75rem !important;
    transition: border-color 0.2s, background 0.2s, transform 0.2s !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.4rem !important;
}
.hero-cta-secondary:hover,
.btn-secondary:hover {
    border-color: rgba(255,255,255,0.6) !important;
    background: rgba(255,255,255,0.06) !important;
    transform: translateY(-2px) !important;
}

/* ── 3. CARDS — Depth + hover lift ──────────────────────────────────────── */
.industry-card,
.dd-card,
.uc-card,
.service-card,
.process-step {
    background: rgba(255,255,255,0.035) !important;
    border: 1px solid rgba(255,255,255,0.08) !important;
    border-radius: 16px !important;
    transition:
        transform 0.3s cubic-bezier(0.34,1.56,0.64,1),
        box-shadow 0.3s ease,
        border-color 0.3s ease !important;
    will-change: transform !important;
}
.industry-card:hover,
.dd-card:hover,
.uc-card:hover {
    transform: translateY(-6px) !important;
    box-shadow: 0 20px 50px rgba(0,212,255,0.1), 0 8px 20px rgba(0,0,0,0.3) !important;
    border-color: rgba(0,212,255,0.2) !important;
}

/* ── 4. STATS — Gradient numbers + accent underline ─────────────────────── */
.stat-value,
.stat-number {
    background: linear-gradient(135deg, #00d4ff 0%, #7c3aed 100%) !important;
    -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
    background-clip: text !important;
    font-weight: 900 !important;
    font-size: clamp(2rem, 4vw, 3rem) !important;
    line-height: 1 !important;
    display: block !important;
}
.stat-card {
    position: relative !important;
    padding-bottom: 1.25rem !important;
}
.stat-card::after {
    content: "" !important;
    position: absolute !important;
    bottom: 0 !important; left: 0 !important;
    width: 40px !important; height: 2px !important;
    background: linear-gradient(90deg, #00d4ff, #7c3aed) !important;
    border-radius: 2px !important;
}

/* ── 5. SECTION LABELS — Eyebrow text with left border ──────────────────── */
.section-label,
.eyebrow,
[class*="section-label"],
[class*="eyebrow"] {
    border-left: 2px solid #00d4ff !important;
    padding-left: 0.6rem !important;
    letter-spacing: 0.15em !important;
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    color: rgba(255,255,255,0.45) !important;
    margin-bottom: 1rem !important;
    display: block !important;
}

/* ── 6. PLATFORM STRIP — Marquee scroll animation ───────────────────────── */
.tech-stack-row {
    overflow: hidden !important;
    mask-image: linear-gradient(90deg, transparent 0%, black 8%, black 92%, transparent 100%) !important;
    -webkit-mask-image: linear-gradient(90deg, transparent 0%, black 8%, black 92%, transparent 100%) !important;
}
.tech-stack-inner {
    display: flex !important;
    gap: 2rem !important;
    animation: ade-marquee 30s linear infinite !important;
    width: max-content !important;
}
@keyframes ade-marquee {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
}

/* ── 7. CTA LINKS — Animated underline on hover ─────────────────────────── */
.service-cta,
a.service-cta,
.hero-cta-link {
    position: relative !important;
    text-decoration: none !important;
    display: inline-block !important;
}
.service-cta::after,
.hero-cta-link::after {
    content: "" !important;
    position: absolute !important;
    bottom: -2px !important; left: 0 !important;
    width: 0 !important; height: 1.5px !important;
    background: currentColor !important;
    transition: width 0.3s ease !important;
}
.service-cta:hover::after,
.hero-cta-link:hover::after {
    width: 100% !important;
}

/* ── 8. FOCUS STATES — Keyboard accessibility ───────────────────────────── */
a:focus-visible,
button:focus-visible,
input:focus-visible,
textarea:focus-visible,
select:focus-visible {
    outline: 2px solid #00d4ff !important;
    outline-offset: 4px !important;
    border-radius: 4px !important;
}

/* ── 9. SCROLL-TO-TOP BUTTON ────────────────────────────────────────────── */
#ast-scroll-top {
    border-radius: 50% !important;
    background: linear-gradient(135deg, #3b82f6, #7c3aed) !important;
    border: none !important;
    box-shadow: 0 4px 20px rgba(59,130,246,0.4) !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease !important;
}
#ast-scroll-top:hover {
    transform: translateY(-3px) scale(1.05) !important;
    box-shadow: 0 8px 30px rgba(59,130,246,0.6) !important;
}

/* ── 10. SCROLL FADE-IN (class added by JS IntersectionObserver) ─────────── */
.ade-fade-in {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}
.ade-fade-in.ade-visible {
    opacity: 1;
    transform: translateY(0);
}

/* ── Mobile refinements ─────────────────────────────────────────────────── */
@media (max-width: 768px) {
    .hero-headline, h1.hero-headline {
        font-size: clamp(2.2rem, 8vw, 4rem) !important;
        letter-spacing: -0.03em !important;
    }
    .stat-card { padding: 1rem !important; }
    .stats-bar { grid-template-columns: 1fr 1fr !important; gap: 1rem !important; }
    .industry-card, .dd-card, .uc-card { padding: 1.25rem !important; }
}
@media (max-width: 480px) {
    .stats-bar { grid-template-columns: 1fr !important; }
}
';
}

/* ═══════════════════════════════════════════════════════════════════════════
   JavaScript
   ═══════════════════════════════════════════════════════════════════════════ */
function aiswat_design_js() {
    return <<<'JS'
(function () {
    "use strict";

    /* ── 1. NAV SCROLL STATE ─────────────────────────────────────────────── */
    var nav = document.getElementById("main-nav") || document.querySelector(".site-header");
    if (nav) {
        var onScroll = function () {
            nav.classList.toggle("scrolled", window.scrollY > 20);
        };
        window.addEventListener("scroll", onScroll, { passive: true });
        onScroll(); // run once immediately on page load
    }

    /* ── 2. INTERSECTION OBSERVER — Fade-in cards on scroll ─────────────── */
    if ("IntersectionObserver" in window) {
        var fadeEls = document.querySelectorAll(
            ".industry-card, .dd-card, .uc-card, .service-card, .process-step, .stat-card"
        );
        fadeEls.forEach(function (el, i) {
            el.classList.add("ade-fade-in");
            el.style.transitionDelay = (i % 4) * 0.08 + "s";
        });
        var fadeObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("ade-visible");
                    fadeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        fadeEls.forEach(function (el) { fadeObserver.observe(el); });
    }

    /* ── 3. STAT COUNTER ANIMATION ───────────────────────────────────────── */
    // Animates numeric stat values from 0 to their final value when the
    // stats bar first enters the viewport.
    var statsBar = document.querySelector(".stats-bar");
    if (statsBar && "IntersectionObserver" in window) {
        var statsObserver = new IntersectionObserver(function (entries) {
            if (!entries[0].isIntersecting) return;
            var statValues = document.querySelectorAll(".stat-value, .stat-number");
            statValues.forEach(function (el) {
                var text = el.textContent.trim();
                // Matches patterns like "95%", "+200", "3x", "12k"
                var match = text.match(/^([+<>~]?)(\d+\.?\d*)([%+xk]?)$/i);
                if (!match) return;
                var prefix = match[1], value = parseFloat(match[2]), suffix = match[3];
                var startTime = null, duration = 1800;
                var easeOut = function (t) { return 1 - Math.pow(1 - t, 3); };
                var tick = function (now) {
                    if (!startTime) startTime = now;
                    var progress = Math.min((now - startTime) / duration, 1);
                    var current = value * easeOut(progress);
                    el.textContent = prefix + (value % 1 === 0 ? Math.round(current) : current.toFixed(1)) + suffix;
                    if (progress < 1) requestAnimationFrame(tick);
                };
                requestAnimationFrame(tick);
            });
            statsObserver.disconnect();
        }, { threshold: 0.5 });
        statsObserver.observe(statsBar);
    }

    /* ── 4. CARD 3D TILT (desktop / pointer devices only) ───────────────── */
    if (window.matchMedia("(hover: hover) and (pointer: fine)").matches) {
        document.querySelectorAll(".service-card, .uc-card").forEach(function (card) {
            card.addEventListener("mousemove", function (e) {
                var r = card.getBoundingClientRect();
                var x = (e.clientX - r.left) / r.width - 0.5;
                var y = (e.clientY - r.top) / r.height - 0.5;
                card.style.transform =
                    "translateY(-5px) perspective(800px) rotateX(" + (y * -6) + "deg) rotateY(" + (x * 6) + "deg)";
            });
            card.addEventListener("mouseleave", function () {
                card.style.transform = "";
            });
        });
    }

    /* ── 5. ACTIVE NAV LINK HIGHLIGHTING ────────────────────────────────── */
    var sections = document.querySelectorAll("section[id]");
    var navLinks = document.querySelectorAll("#main-nav .nav-links a[href^='#']");
    if (sections.length && navLinks.length) {
        var sectionObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var id = entry.target.id;
                navLinks.forEach(function (link) {
                    var active = link.getAttribute("href") === "#" + id;
                    link.style.color = active ? "rgba(255,255,255,0.95)" : "";
                    link.style.background = active ? "rgba(255,255,255,0.08)" : "";
                });
            });
        }, { threshold: 0.35 });
        sections.forEach(function (s) { sectionObserver.observe(s); });
    }

    /* ── 6. FORM CHARACTER COUNTER ───────────────────────────────────────── */
    var textarea = document.getElementById("scopingProblem");
    if (textarea) {
        var counter = document.createElement("div");
        counter.style.cssText =
            "font-size:11px;color:rgba(255,255,255,0.28);text-align:right;" +
            "margin-top:4px;letter-spacing:0.04em;font-family:inherit;transition:color 0.2s;";
        counter.textContent = "0 / 500";
        textarea.parentNode.insertBefore(counter, textarea.nextSibling);
        textarea.addEventListener("input", function () {
            var len = textarea.value.length;
            counter.textContent = len + " / 500";
            counter.style.color = len > 450 ? "rgba(239,68,68,0.7)" : "rgba(255,255,255,0.28)";
        });
    }

    /* ── 7. BUTTON RIPPLE EFFECT ─────────────────────────────────────────── */
    var rippleStyle = document.createElement("style");
    rippleStyle.textContent = "@keyframes ade-ripple { to { transform: scale(1); opacity: 0; } }";
    document.head.appendChild(rippleStyle);

    document.querySelectorAll(
        ".hero-cta-primary, .hero-cta-secondary, .form-submit, #scopingSubmit, .uc-watch-btn"
    ).forEach(function (btn) {
        btn.style.position = "relative";
        btn.style.overflow = "hidden";
        btn.addEventListener("click", function (e) {
            var r = btn.getBoundingClientRect();
            var size = Math.max(r.width, r.height) * 2;
            var ripple = document.createElement("span");
            ripple.style.cssText =
                "position:absolute;border-radius:50%;background:rgba(255,255,255,0.18);" +
                "width:" + size + "px;height:" + size + "px;" +
                "left:" + (e.clientX - r.left - size / 2) + "px;" +
                "top:" + (e.clientY - r.top - size / 2) + "px;" +
                "transform:scale(0);animation:ade-ripple 0.55s ease-out forwards;pointer-events:none;";
            btn.appendChild(ripple);
            setTimeout(function () { ripple.remove(); }, 600);
        });
    });

})();
JS;
}
