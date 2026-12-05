<?php
session_start();

// If user is already logged in, load the Dashboard directly
if (isset($_SESSION['user_id'])) {
    require 'dashboard.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StoryFactory — Craft Your Next Great Novel</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=DM+Serif+Display&family=JetBrains+Mono:wght@400;600;700&family=League+Spartan:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-obsidian: #070A10;
            --bg-card: #0F172A;
            --warm-amber: #F59E0B;
            --amber-light: #FBBF24;
            --text-light: #F8FAFC;
            --text-dim: #94A3B8;
        }

        * { box-sizing: border-box; scroll-behavior: smooth; }
        body {
            margin: 0;
            background-color: var(--bg-obsidian);
            color: var(--text-light);
            font-family: 'League Spartan', sans-serif;
            overflow-x: hidden;
        }

        /* Top Navigation */
        .top-hud {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2.5rem;
            background: rgba(7, 10, 16, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.8rem;
        }
        .hud-brand {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            font-weight: 400;
            letter-spacing: 0;
            color: white;
            text-decoration: none;
            line-height: 1;
        }
        .hud-brand span { color: var(--warm-amber); }

        .hud-nav {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        .hud-nav a.nav-link {
            color: var(--text-dim);
            text-decoration: none;
            transition: color 0.2s;
        }
        .hud-nav a.nav-link:hover { color: white; }

        .btn-hud-login {
            color: white;
            text-decoration: none;
            padding: 8px 18px;
            border: 1px solid rgba(245, 158, 11, 0.6);
            border-radius: 6px;
            font-weight: 700;
            transition: all 0.25s;
        }
        .btn-hud-login:hover {
            background-color: var(--warm-amber);
            color: #070A10;
        }

        /* Main Hero Section */
        .hero-wrapper {
            position: relative;
            min-height: 100vh;
            padding: 6.5rem 2rem 4rem 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .bg-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 1180px;
            width: 100%;
        }

        .eyebrow {
            display: inline-block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--warm-amber);
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.3);
            padding: 6px 16px;
            border-radius: 999px;
            margin-bottom: 1rem;
        }

        .giant-title {
            font-family: 'DM Serif Display', serif;
            font-weight: 400;
            font-size: clamp(3.2rem, 7.5vw, 6.2rem);
            line-height: 1.05;
            letter-spacing: 0.5px;
            margin: 0 0 1rem 0;
            color: #FFFFFF;
            text-shadow: 0 8px 30px rgba(0, 0, 0, 0.45);
        }
        .giant-title span {
            color: var(--warm-amber);
        }

        .hero-subtitle {
            color: var(--text-dim);
            font-size: 1.12rem;
            line-height: 1.6;
            max-width: 650px;
            margin: 0 auto 2.5rem auto;
        }

        /* 4-Genre Illustration Showcase */
        .genre-showcase {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 1.75rem;
            perspective: 1000px;
        }

        .genre-card {
            background: linear-gradient(160deg, rgba(15, 23, 42, 0.92), rgba(7, 10, 16, 0.96));
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 1.25rem;
            text-align: left;
            cursor: pointer;
            transition: border-color 0.3s, box-shadow 0.3s, transform 0.15s ease-out;
            will-change: transform;
            position: relative;
            overflow: hidden;
        }
        .genre-card:hover, .genre-card.active {
            border-color: var(--warm-amber);
            box-shadow: 0 16px 36px rgba(245, 158, 11, 0.18);
        }

        .art-frame {
            width: 100%;
            height: 185px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 1rem;
            position: relative;
            background: #090D16;
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        .art-frame svg {
            width: 100%;
            height: 100%;
            display: block;
            transition: transform 0.5s ease;
        }
        .genre-card:hover .art-frame svg {
            transform: scale(1.06);
        }

        .genre-tag {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--warm-amber);
            display: block;
            margin-bottom: 0.35rem;
        }
        .genre-card h3 {
            font-family: 'Archivo Black', sans-serif;
            font-size: 1.15rem;
            margin: 0 0 0.4rem 0;
            color: white;
        }
        .genre-card p {
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.5;
            color: var(--text-dim);
        }

        .genre-caption {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.85rem;
            color: #E2E8F0;
            margin-bottom: 2rem;
            min-height: 1.4rem;
        }
        .genre-caption span { color: var(--warm-amber); font-weight: 700; }

        /* Primary CTA Button -> register.php */
        .cta-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.85rem;
        }
        .btn-lets-started {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: #070A10;
            font-family: 'Archivo Black', sans-serif;
            font-size: 1.15rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            text-decoration: none;
            padding: 18px 44px;
            border-radius: 999px;
            box-shadow: 0 10px 35px rgba(245, 158, 11, 0.4);
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }
        .btn-lets-started:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 16px 45px rgba(245, 158, 11, 0.65);
            background: linear-gradient(135deg, #FBBF24, #F59E0B);
        }
        .cta-subtext {
            font-size: 0.9rem;
            color: var(--text-dim);
        }
        .cta-subtext a {
            color: var(--warm-amber);
            text-decoration: none;
            font-weight: 700;
        }

        /* Bottom Overview Section */
        .about-strip {
            position: relative;
            z-index: 2;
            background: rgba(15, 23, 42, 0.75);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 4rem 2rem;
        }
        .about-grid {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }
        .about-item h4 {
            font-family: 'JetBrains Mono', monospace;
            color: var(--warm-amber);
            margin: 0 0 0.5rem 0;
            font-size: 0.95rem;
        }
        .about-item p {
            margin: 0;
            color: var(--text-dim);
            line-height: 1.6;
            font-size: 0.98rem;
        }

        footer {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 1.75rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.75rem;
            color: var(--text-dim);
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }

        @media (max-width: 980px) {
            .genre-showcase { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 580px) {
            .genre-showcase { grid-template-columns: 1fr; }
            .about-grid { grid-template-columns: 1fr; }
            .hud-nav a.nav-link { display: none; }
            .top-hud { padding: 1rem 1.25rem; }
        }
    </style>
</head>
<body>

    <canvas id="bg-particles" class="bg-canvas"></canvas>

    <!-- Top Bar -->
    <header class="top-hud">
        <a href="index.php" class="hud-brand">Story<span>Factory</span></a>
        <nav class="hud-nav">
            <a href="#about" class="nav-link">ABOUT</a>
            <a href="login.php" class="btn-hud-login">LOGIN</a>
        </nav>
    </header>

    <!-- Main Screen -->
    <main class="hero-wrapper">
        <div class="hero-content">
            <span class="eyebrow">Novel Writing Management Platform</span>
            <h1 class="giant-title" id="masthead-text">Story<span>Factory</span></h1>
            <p class="hero-subtitle">
                A dedicated digital workspace for authors to organize chapters, track word count goals automatically, and build rich character profiles across every novel genre in one place.
            </p>

            <!-- 4 Novel Genre Illustrations -->
            <div class="genre-showcase" id="genre-grid">

                <!-- Genre 1: Fantasy -->
                <div class="genre-card active" data-prompt="Fantasy Genre: Build magical kingdoms, intricate magic systems, and epic legends.">
                    <div class="art-frame">
                        <svg viewBox="0 0 320 200" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="skyFantasy" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#1E1B4B"/>
                                    <stop offset="100%" stop-color="#0F172A"/>
                                </linearGradient>
                            </defs>
                            <rect width="320" height="200" fill="url(#skyFantasy)"/>
                            <circle cx="245" cy="52" r="24" fill="#FDE68A" opacity="0.9"/>
                            <circle cx="236" cy="46" r="21" fill="#1E1B4B"/>
                            <circle cx="70" cy="40" r="2" fill="#FBBF24"/>
                            <circle cx="120" cy="28" r="1.5" fill="#FFF"/>
                            <circle cx="180" cy="65" r="2" fill="#FBBF24"/>
                            <path d="M0 155 L65 95 L125 145 L195 80 L265 140 L320 105 L320 200 L0 200 Z" fill="#1E293B"/>
                            <path d="M135 165 L135 105 L145 92 L155 105 L155 165 Z" fill="#F59E0B"/>
                            <path d="M120 165 L120 122 L128 112 L135 122 L135 165 Z" fill="#D97706"/>
                            <path d="M155 165 L155 118 L163 108 L171 118 L171 165 Z" fill="#D97706"/>
                            <rect x="115" y="158" width="62" height="42" fill="#0F172A"/>
                        </svg>
                    </div>
                    <span class="genre-tag">Genre 01</span>
                    <h3>Fantasy &amp; Epic</h3>
                    <p>Design enchanted realms, royal lineages, and sprawling adventures without losing your plot threads.</p>
                </div>

                <!-- Genre 2: Sci-Fi -->
                <div class="genre-card" data-prompt="Sci-Fi Genre: Chart distant galaxies, futuristic technology, and interstellar civilizations.">
                    <div class="art-frame">
                        <svg viewBox="0 0 320 200" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="skyScifi" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#042F2E"/>
                                    <stop offset="100%" stop-color="#090D16"/>
                                </linearGradient>
                            </defs>
                            <rect width="320" height="200" fill="url(#skyScifi)"/>
                            <circle cx="160" cy="95" r="42" fill="#0EA5E9" opacity="0.85"/>
                            <circle cx="148" cy="83" r="36" fill="#0369A1"/>
                            <ellipse cx="160" cy="98" rx="86" ry="18" fill="none" stroke="#38BDF8" stroke-width="4" transform="rotate(-16 160 98)"/>
                            <circle cx="55" cy="42" r="2" fill="#7DD3FC"/>
                            <circle cx="275" cy="50" r="2.5" fill="#F59E0B"/>
                            <circle cx="250" cy="155" r="1.8" fill="#FFF"/>
                            <polygon points="82,145 96,120 104,132" fill="#F8FAFC"/>
                            <line x1="62" y1="168" x2="88" y2="140" stroke="#F59E0B" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <span class="genre-tag">Genre 02</span>
                    <h3>Sci-Fi &amp; Futuristic</h3>
                    <p>Structure space-faring timelines, rival factions, and visionary worlds of tomorrow.</p>
                </div>

                <!-- Genre 3: Mystery & Thriller -->
                <div class="genre-card" data-prompt="Mystery Genre: Piece together hidden clues, suspect motives, and gripping plot twists.">
                    <div class="art-frame">
                        <svg viewBox="0 0 320 200" xmlns="http://www.w3.org/2000/svg">
                            <rect width="320" height="200" fill="#111827"/>
                            <circle cx="160" cy="95" r="72" fill="#1F2937"/>
                            <circle cx="150" cy="88" r="34" fill="none" stroke="#F59E0B" stroke-width="6"/>
                            <circle cx="150" cy="88" r="24" fill="#0F172A" opacity="0.7"/>
                            <line x1="176" y1="114" x2="212" y2="150" stroke="#F59E0B" stroke-width="8" stroke-linecap="round"/>
                            <path d="M75 165 Q160 130 245 165" stroke="#374151" stroke-width="2" fill="none" stroke-dasharray="6 6"/>
                            <circle cx="150" cy="82" r="5" fill="#EF4444"/>
                            <path d="M144 98 L156 98 L153 87 L147 87 Z" fill="#EF4444"/>
                        </svg>
                    </div>
                    <span class="genre-tag">Genre 03</span>
                    <h3>Mystery &amp; Thriller</h3>
                    <p>Map out concealed clues, character alibis, and suspenseful twists across every chapter.</p>
                </div>

                <!-- Genre 4: Romance & Drama -->
                <div class="genre-card" data-prompt="Romance Genre: Weave emotional character arcs, inner conflicts, and heartfelt stories.">
                    <div class="art-frame">
                        <svg viewBox="0 0 320 200" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="skyRomance" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#4C0519"/>
                                    <stop offset="100%" stop-color="#1E1B4B"/>
                                </linearGradient>
                            </defs>
                            <rect width="320" height="200" fill="url(#skyRomance)"/>
                            <circle cx="160" cy="115" r="46" fill="#FB7185" opacity="0.35"/>
                            <circle cx="160" cy="115" r="28" fill="#FDA4AF" opacity="0.75"/>
                            <path d="M160 95 C150 80, 128 86, 128 104 C128 122, 160 138, 160 138 C160 138, 192 122, 192 104 C192 86, 170 80, 160 95 Z" fill="#F43F5E"/>
                            <circle cx="95" cy="55" r="3" fill="#FECDD3" opacity="0.7"/>
                            <circle cx="225" cy="65" r="2.5" fill="#FBBF24" opacity="0.8"/>
                            <path d="M0 160 Q160 140 320 160 L320 200 L0 200 Z" fill="#0F172A"/>
                        </svg>
                    </div>
                    <span class="genre-tag">Genre 04</span>
                    <h3>Romance &amp; Drama</h3>
                    <p>Develop deep character dynamics, poignant dialogue, and unforgettable emotional journeys.</p>
                </div>

            </div>

            <!-- Dynamic Selected Genre Caption -->
            <div class="genre-caption" id="genre-caption">
                <span>Fantasy Genre:</span> Build magical kingdoms, intricate magic systems, and epic legends.
            </div>

            <!-- Primary CTA Button -> register.php -->
            <div class="cta-area">
                <a href="register.php" class="btn-lets-started">
                    LET'S GET STARTED &rarr;
                </a>
                <span class="cta-subtext">
                    Already have a writer account? <a href="login.php">Sign in here</a>
                </span>
            </div>
        </div>
    </main>

    <!-- Platform Overview -->
    <section class="about-strip" id="about">
        <div class="about-grid">
            <div class="about-item">
                <h4>01 // AUTOMATED CHAPTER EDITOR</h4>
                <p>Write chapter by chapter with automatic word counting and real-time target progress tracking.</p>
            </div>
            <div class="about-item">
                <h4>02 // CHARACTER CODEX</h4>
                <p>Store detailed character sheets covering roles, personality traits, and complete backstories.</p>
            </div>
            <div class="about-item">
                <h4>03 // PRIVATE WORKSPACE</h4>
                <p>Manage multiple novel projects inside a secure, neatly organized personal writer studio.</p>
            </div>
        </div>
    </section>

    <footer>
        STORYFACTORY &copy; <?= date('Y') ?> &mdash; NOVEL WRITING MANAGEMENT SYSTEM
    </footer>

    <script src="assets/landing.js"></script>
</body>
</html>