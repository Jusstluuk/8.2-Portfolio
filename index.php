<?php
$name = "Your Name";
$title = "Full Stack Developer";
$tagline = "Crafting digital experiences from pixel to protocol.";
$email = "Luukpahlplatz2@gmail.com";
$github = "https://github.com/Jusstluuk";
$linkedin = "https://linkedin.com/in/yourname";

$skills = [
  "Frontend" => ["React", "Next.js", "Vue.js", "TypeScript", "Tailwind CSS", "GSAP"],
  "Backend"  => ["Node.js", "PHP", "Python", "Laravel", "Express", "REST & GraphQL"],
  "Database" => ["PostgreSQL", "MySQL", "MongoDB", "Redis", "Prisma", "Supabase"],
  "DevOps"   => ["Docker", "CI/CD", "AWS", "Vercel", "Nginx", "Linux"],
];

$projects = [
  [
    "title" => "Nexus Commerce",
    "desc"  => "A high-performance e-commerce platform built with Next.js and Stripe — handling 50k+ transactions monthly with sub-200ms response times.",
    "stack" => ["Next.js", "Node.js", "PostgreSQL", "Stripe"],
    "link"  => "#",
  ],
  [
    "title" => "Aether API",
    "desc"  => "RESTful & GraphQL microservice architecture serving mobile and web clients for a SaaS analytics dashboard with real-time websocket support.",
    "stack" => ["Node.js", "GraphQL", "Redis", "Docker"],
    "link"  => "#",
  ],
  [
    "title" => "Lumina CMS",
    "desc"  => "A headless CMS built on Laravel and Vue.js — custom role-based access, media pipeline, and a live preview editor for content teams.",
    "stack" => ["Laravel", "Vue.js", "MySQL", "AWS S3"],
    "link"  => "#",
  ],
];
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($name) ?> — <?= htmlspecialchars($title) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garant:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    /* ══════════════════════════════════════════
       THEME TOKENS
    ══════════════════════════════════════════ */

    /* DARK (default) — obsidian + steel blue + gold */
    [data-theme="dark"] {
      --bg-primary:   #0A0A0F;
      --bg-secondary: #141420;
      --bg-card:      #1E1E2E;
      --accent:       #C9A96E;
      --accent-light: #DFC28E;
      --accent-dim:   #7A6240;
      --text-primary: #E8E4DC;
      --text-secondary:#A09C94;
      --text-heading: #F5F2EE;
      --nav-bg:       rgba(10,10,15,0.95);
      --hero-glow1:   rgba(201,169,110,0.06);
      --hero-glow2:   rgba(201,169,110,0.04);
      --scrollbar-bg: #0A0A0F;
      --border-dim:   rgba(201,169,110,0.12);
      --border-hover: rgba(201,169,110,0.45);
      --btn-text:     #0A0A0F;
      --shadow:       0 20px 60px rgba(0,0,0,0.5);
      --cursor-color: #C9A96E;
    }

    /* LIGHT — white + beach-house blue */
    [data-theme="light"] {
      --bg-primary:   #F0F7FF;
      --bg-secondary: #FFFFFF;
      --bg-card:      #EAF3FB;
      --accent:       #2A7BB5;
      --accent-light: #4A9BD5;
      --accent-dim:   #8BBEDD;
      --text-primary: #1A2E3F;
      --text-secondary:#4A6780;
      --text-heading: #0F1E2B;
      --nav-bg:       rgba(240,247,255,0.95);
      --hero-glow1:   rgba(42,123,181,0.08);
      --hero-glow2:   rgba(42,123,181,0.05);
      --scrollbar-bg: #F0F7FF;
      --border-dim:   rgba(42,123,181,0.15);
      --border-hover: rgba(42,123,181,0.5);
      --btn-text:     #FFFFFF;
      --shadow:       0 20px 60px rgba(26,46,63,0.12);
      --cursor-color: #2A7BB5;
    }

    /* WARM — deep amber + brown + terracotta */
    [data-theme="warm"] {
      --bg-primary:   #1a1208;
      --bg-secondary: #241808;
      --bg-card:      #2e1f0d;
      --accent:       #e07b39;
      --accent-light: #e8975a;
      --accent-dim:   #7a4820;
      --text-primary: #f5ebe0;
      --text-secondary:#c4a882;
      --text-heading: #fdf6ee;
      --nav-bg:       rgba(26,18,8,0.95);
      --hero-glow1:   rgba(201,79,30,0.08);
      --hero-glow2:   rgba(224,123,57,0.05);
      --scrollbar-bg: #1a1208;
      --border-dim:   rgba(224,123,57,0.15);
      --border-hover: rgba(224,123,57,0.5);
      --btn-text:     #1a1208;
      --shadow:       0 20px 60px rgba(26,18,8,0.6);
      --cursor-color: #e07b39;
    }

    /* ══════════════════════════════════════════
       BASE
    ══════════════════════════════════════════ */
    html { scroll-behavior: smooth; }

    body {
      background: var(--bg-primary);
      color: var(--text-primary);
      font-family: 'Inter', sans-serif;
      font-weight: 300;
      line-height: 1.7;
      overflow-x: hidden;
      cursor: none;
      transition: background 0.5s ease, color 0.5s ease;
    }

    /* ─── Scrollbar ─── */
    ::-webkit-scrollbar { width: 3px; }
    ::-webkit-scrollbar-track { background: var(--scrollbar-bg); }
    ::-webkit-scrollbar-thumb { background: var(--accent-dim); border-radius: 2px; }

    /* ─── Custom Cursor ─── */
    #cursor-dot, #cursor-ring {
      position: fixed; border-radius: 50%;
      pointer-events: none; z-index: 9999;
      transform: translate(-50%, -50%);
      transition: opacity 0.3s, background 0.4s, border-color 0.4s;
    }
    #cursor-dot { width: 6px; height: 6px; background: var(--cursor-color); }
    #cursor-ring {
      width: 36px; height: 36px;
      border: 1px solid color-mix(in srgb, var(--cursor-color) 45%, transparent);
      transition: width 0.25s, height 0.25s, border-color 0.25s, background 0.4s;
    }
    body:has(a:hover) #cursor-ring,
    body:has(button:hover) #cursor-ring {
      width: 52px; height: 52px;
      border-color: var(--cursor-color);
    }

    /* ══════════════════════════════════════════
       THEME SWITCHER
    ══════════════════════════════════════════ */
    .theme-switcher {
      display: flex; align-items: center; gap: 0.3rem;
      background: var(--bg-card);
      border: 1px solid var(--border-dim);
      border-radius: 999px;
      padding: 0.28rem 0.35rem;
      transition: background 0.4s, border-color 0.4s;
    }
    .theme-btn {
      position: relative;
      width: 30px; height: 30px;
      border-radius: 50%;
      border: none; cursor: none;
      display: flex; align-items: center; justify-content: center;
      background: transparent;
      transition: background 0.25s, transform 0.2s;
      overflow: hidden;
    }
    .theme-btn:hover { transform: scale(1.12); }
    .theme-btn.active {
      background: var(--accent);
      box-shadow: 0 0 10px color-mix(in srgb, var(--accent) 40%, transparent);
    }
    .theme-btn svg {
      width: 14px; height: 14px;
      fill: var(--text-secondary);
      transition: fill 0.25s;
      flex-shrink: 0;
    }
    .theme-btn.active svg { fill: var(--btn-text); }
    .theme-btn:hover svg { fill: var(--text-primary); }

    /* Tooltip */
    .theme-btn::after {
      content: attr(data-tip);
      position: absolute; bottom: calc(100% + 8px); left: 50%;
      transform: translateX(-50%) translateY(4px);
      background: var(--bg-card);
      color: var(--text-secondary);
      font-family: 'Inter', sans-serif;
      font-size: 0.6rem; letter-spacing: 0.12em; text-transform: uppercase;
      padding: 0.25rem 0.6rem; border-radius: 4px;
      border: 1px solid var(--border-dim);
      white-space: nowrap; opacity: 0; pointer-events: none;
      transition: opacity 0.2s, transform 0.2s;
    }
    .theme-btn:hover::after { opacity: 1; transform: translateX(-50%) translateY(0); }

    /* ══════════════════════════════════════════
       NAV
    ══════════════════════════════════════════ */
    nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      display: flex; justify-content: space-between; align-items: center;
      padding: 1.4rem 5vw;
      background: var(--nav-bg);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid var(--border-dim);
      transition: background 0.5s, border-color 0.5s;
    }
    .nav-left { display: flex; align-items: center; gap: 2rem; }
    .nav-logo {
      font-family: 'Cormorant Garant', serif;
      font-size: 1.35rem; font-weight: 600;
      color: var(--accent); letter-spacing: 0.08em;
      text-decoration: none;
      transition: color 0.4s;
    }
    .nav-links { display: flex; gap: 2.5rem; list-style: none; }
    .nav-links a {
      font-size: 0.72rem; letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--text-secondary); text-decoration: none;
      position: relative; transition: color 0.3s;
    }
    .nav-links a::after {
      content: ''; position: absolute; bottom: -3px; left: 0;
      width: 0; height: 1px; background: var(--accent);
      transition: width 0.35s ease;
    }
    .nav-links a:hover { color: var(--accent); }
    .nav-links a:hover::after { width: 100%; }

    /* ══════════════════════════════════════════
       HERO
    ══════════════════════════════════════════ */
    #hero {
      min-height: 100vh;
      display: flex; flex-direction: column; justify-content: center;
      padding: 0 5vw; position: relative; overflow: hidden;
    }
    .hero-bg {
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 60% 70% at 70% 50%, var(--hero-glow1) 0%, transparent 70%),
        radial-gradient(ellipse 40% 50% at 20% 80%, var(--hero-glow2) 0%, transparent 60%);
      transition: background 0.6s;
    }
    .hero-line {
      position: absolute; left: 5vw; top: 0; bottom: 0;
      width: 1px;
      background: linear-gradient(to bottom, transparent, var(--accent-dim) 30%, var(--accent-dim) 70%, transparent);
      opacity: 0.35; transition: background 0.5s;
    }
    .hero-eyebrow {
      font-size: 0.7rem; letter-spacing: 0.3em; text-transform: uppercase;
      color: var(--accent); margin-bottom: 1.5rem;
      opacity: 0; transform: translateY(20px);
      animation: fadeUp 0.8s 0.3s ease forwards;
      transition: color 0.4s;
    }
    .hero-name {
      font-family: 'Cormorant Garant', serif;
      font-size: clamp(3.5rem, 9vw, 8rem);
      font-weight: 300; line-height: 1.0;
      color: var(--text-heading); letter-spacing: -0.01em;
      opacity: 0; transform: translateY(30px);
      animation: fadeUp 1s 0.5s ease forwards;
      transition: color 0.4s;
    }
    .hero-name em { font-style: italic; color: var(--accent); transition: color 0.4s; }
    .hero-title {
      font-family: 'Cormorant Garant', serif;
      font-size: clamp(1.2rem, 2.5vw, 1.8rem);
      font-weight: 300; font-style: italic;
      color: var(--text-secondary); margin-top: 0.6rem;
      opacity: 0; transform: translateY(25px);
      animation: fadeUp 0.9s 0.75s ease forwards;
      transition: color 0.4s;
    }
    .hero-tagline {
      margin-top: 2rem;
      font-size: clamp(0.85rem, 1.2vw, 1rem);
      color: var(--text-secondary); max-width: 480px; line-height: 1.8;
      opacity: 0; transform: translateY(20px);
      animation: fadeUp 0.8s 1s ease forwards;
      transition: color 0.4s;
    }
    .hero-cta {
      margin-top: 3rem; display: flex; gap: 1.2rem; align-items: center;
      opacity: 0; transform: translateY(20px);
      animation: fadeUp 0.8s 1.2s ease forwards;
    }
    .btn-primary {
      display: inline-block; padding: 0.85rem 2.4rem;
      background: var(--accent); color: var(--btn-text);
      font-size: 0.72rem; letter-spacing: 0.18em; text-transform: uppercase;
      font-weight: 600; text-decoration: none;
      transition: background 0.3s, transform 0.2s, box-shadow 0.3s, color 0.3s;
    }
    .btn-primary:hover {
      background: var(--accent-light);
      transform: translateY(-2px);
      box-shadow: 0 8px 30px color-mix(in srgb, var(--accent) 30%, transparent);
    }
    .btn-ghost {
      display: inline-block; padding: 0.85rem 2.4rem;
      border: 1px solid var(--accent-dim); color: var(--accent);
      font-size: 0.72rem; letter-spacing: 0.18em; text-transform: uppercase;
      text-decoration: none; transition: border-color 0.3s, color 0.3s, transform 0.2s;
    }
    .btn-ghost:hover {
      border-color: var(--accent); color: var(--accent-light);
      transform: translateY(-2px);
    }
    .hero-scroll {
      position: absolute; bottom: 2.5rem; left: 5vw;
      display: flex; align-items: center; gap: 0.8rem;
      font-size: 0.65rem; letter-spacing: 0.25em; text-transform: uppercase;
      color: var(--text-secondary);
      opacity: 0; animation: fadeUp 0.8s 1.5s ease forwards;
      transition: color 0.4s;
    }
    .scroll-line {
      width: 40px; height: 1px; background: var(--accent-dim);
      animation: expandLine 1.5s 2s ease forwards;
      transform-origin: left; transform: scaleX(0);
      transition: background 0.4s;
    }

    /* ══════════════════════════════════════════
       SECTIONS
    ══════════════════════════════════════════ */
    section { padding: 7rem 5vw; transition: background 0.5s; }
    .section-eyebrow {
      font-size: 0.68rem; letter-spacing: 0.3em; text-transform: uppercase;
      color: var(--accent); margin-bottom: 1rem; transition: color 0.4s;
    }
    .section-title {
      font-family: 'Cormorant Garant', serif;
      font-size: clamp(2.2rem, 5vw, 4rem);
      font-weight: 300; color: var(--text-heading); line-height: 1.15;
      margin-bottom: 1rem; transition: color 0.4s;
    }
    .section-divider {
      width: 60px; height: 1px; background: var(--accent);
      margin: 1.5rem 0 3rem; transition: background 0.4s;
    }

    /* ── About ── */
    #about { background: var(--bg-secondary); }
    .about-grid {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 5rem; align-items: center;
    }
    .about-text p {
      font-size: 1.05rem; color: var(--text-secondary); line-height: 1.9;
      margin-bottom: 1.4rem; transition: color 0.4s;
    }
    .about-text p strong { color: var(--text-primary); font-weight: 500; }
    .about-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
    .stat-box {
      border-left: 1px solid var(--accent-dim); padding-left: 1.4rem;
      transition: border-color 0.4s;
    }
    .stat-num {
      font-family: 'Cormorant Garant', serif;
      font-size: 3.2rem; font-weight: 300; color: var(--accent);
      line-height: 1; transition: color 0.4s;
    }
    .stat-label {
      font-size: 0.7rem; letter-spacing: 0.2em; text-transform: uppercase;
      color: var(--text-secondary); margin-top: 0.4rem; transition: color 0.4s;
    }

    /* ── Skills ── */
    #skills { background: var(--bg-primary); }
    .skills-grid {
      display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem;
      margin-top: 3rem;
    }
    .skill-card {
      background: var(--bg-card);
      border: 1px solid var(--border-dim);
      padding: 2rem 1.6rem;
      transition: border-color 0.35s, transform 0.3s, box-shadow 0.35s, background 0.5s;
      position: relative; overflow: hidden;
    }
    .skill-card::before {
      content: ''; position: absolute; inset: 0;
      background: linear-gradient(135deg, color-mix(in srgb, var(--accent) 6%, transparent) 0%, transparent 60%);
      opacity: 0; transition: opacity 0.4s;
    }
    .skill-card:hover {
      border-color: var(--border-hover);
      transform: translateY(-5px);
      box-shadow: var(--shadow), 0 0 0 1px color-mix(in srgb, var(--accent) 12%, transparent);
    }
    .skill-card:hover::before { opacity: 1; }
    .skill-category {
      font-size: 0.65rem; letter-spacing: 0.25em; text-transform: uppercase;
      color: var(--accent); margin-bottom: 1.2rem; transition: color 0.4s;
    }
    .skill-list { list-style: none; }
    .skill-list li {
      font-size: 0.95rem; color: var(--text-secondary); padding: 0.35rem 0;
      border-bottom: 1px solid color-mix(in srgb, var(--text-primary) 6%, transparent);
      transition: color 0.2s;
    }
    .skill-card:hover .skill-list li { color: var(--text-primary); }
    .skill-list li:last-child { border-bottom: none; }

    /* ── Projects ── */
    #projects { background: var(--bg-secondary); }
    .projects-list { display: flex; flex-direction: column; gap: 2rem; }
    .project-card {
      display: grid; grid-template-columns: 1fr auto;
      align-items: start; gap: 2rem;
      padding: 2.4rem 2.6rem;
      background: var(--bg-primary);
      border: 1px solid var(--border-dim);
      transition: border-color 0.35s, transform 0.3s, box-shadow 0.35s, background 0.5s;
      position: relative;
    }
    .project-card::after {
      content: ''; position: absolute;
      bottom: 0; left: 0; width: 0; height: 1px;
      background: linear-gradient(90deg, var(--accent), transparent);
      transition: width 0.5s ease;
    }
    .project-card:hover {
      border-color: var(--border-hover);
      transform: translateY(-3px);
      box-shadow: var(--shadow);
    }
    .project-card:hover::after { width: 100%; }
    .project-num {
      position: absolute; top: 2.4rem; right: 2.6rem;
      font-family: 'Cormorant Garant', serif;
      font-size: 5rem; font-weight: 300;
      color: color-mix(in srgb, var(--accent) 8%, transparent);
      line-height: 1; pointer-events: none; transition: color 0.4s;
    }
    .project-title {
      font-family: 'Cormorant Garant', serif;
      font-size: 1.8rem; font-weight: 400; color: var(--text-heading);
      margin-bottom: 0.8rem; transition: color 0.4s;
    }
    .project-desc {
      font-size: 0.9rem; color: var(--text-secondary); line-height: 1.8;
      max-width: 640px; transition: color 0.4s;
    }
    .project-stack { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1.5rem; }
    .stack-tag {
      font-size: 0.65rem; letter-spacing: 0.15em; text-transform: uppercase;
      color: var(--accent); border: 1px solid var(--accent-dim);
      padding: 0.25rem 0.7rem; transition: color 0.4s, border-color 0.4s;
    }
    .project-link {
      display: inline-flex; align-items: center; gap: 0.5rem;
      font-size: 0.7rem; letter-spacing: 0.2em; text-transform: uppercase;
      color: var(--accent); text-decoration: none; white-space: nowrap;
      margin-top: 2.4rem; transition: gap 0.2s, color 0.3s;
    }
    .project-link:hover { gap: 0.9rem; color: var(--accent-light); }
    .project-link svg { transition: transform 0.2s; }
    .project-link:hover svg { transform: translate(3px,-3px); }

    /* ── Contact ── */
    #contact {
      background: var(--bg-primary);
      text-align: center; position: relative; overflow: hidden;
    }
    #contact::before {
      content: ''; position: absolute; inset: 0;
      background: radial-gradient(ellipse 50% 60% at 50% 100%, color-mix(in srgb, var(--accent) 7%, transparent) 0%, transparent 70%);
      transition: background 0.5s;
    }
    .contact-email {
      display: inline-block;
      font-family: 'Cormorant Garant', serif;
      font-size: clamp(1.6rem, 4vw, 3rem);
      color: var(--text-heading); text-decoration: none; font-weight: 300;
      border-bottom: 1px solid var(--accent-dim);
      padding-bottom: 0.3rem;
      transition: color 0.3s, border-color 0.3s;
    }
    .contact-email:hover { color: var(--accent); border-color: var(--accent); }
    .social-links {
      display: flex; justify-content: center; gap: 2.5rem;
      margin-top: 3rem; list-style: none;
    }
    .social-links a {
      font-size: 0.68rem; letter-spacing: 0.25em; text-transform: uppercase;
      color: var(--text-secondary); text-decoration: none; transition: color 0.3s;
    }
    .social-links a:hover { color: var(--accent); }

    /* ── Footer ── */
    footer {
      padding: 2rem 5vw;
      border-top: 1px solid var(--border-dim);
      display: flex; justify-content: space-between; align-items: center;
      background: var(--bg-primary);
      transition: background 0.5s, border-color 0.5s;
    }
    footer p {
      font-size: 0.7rem; letter-spacing: 0.12em;
      color: color-mix(in srgb, var(--text-secondary) 50%, transparent);
      transition: color 0.4s;
    }

    /* ══════════════════════════════════════════
       ANIMATIONS
    ══════════════════════════════════════════ */
    @keyframes fadeUp {
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes expandLine {
      to { transform: scaleX(1); }
    }

    /* ══════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════ */
    @media (max-width: 900px) {
      .about-grid { grid-template-columns: 1fr; gap: 3rem; }
      .skills-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
      nav { padding: 1.2rem 5vw; flex-wrap: wrap; gap: 0.8rem; }
      .nav-links { gap: 1.5rem; }
      .skills-grid { grid-template-columns: 1fr; }
      .project-card { grid-template-columns: 1fr; }
      footer { flex-direction: column; gap: 0.5rem; text-align: center; }
    }
  </style>
</head>
<body>

<!-- Cursor -->
<div id="cursor-dot"></div>
<div id="cursor-ring"></div>

<!-- Nav -->
<nav>
  <div class="nav-left">
    <a href="#" class="nav-logo"><?= strtoupper(explode(' ', $name)[0]) ?></a>

    <!-- ─── Theme Switcher ─── -->
    <div class="theme-switcher" role="group" aria-label="Choose theme">

      <!-- Dark -->
      <button class="theme-btn active" data-theme="dark" data-tip="Dark" aria-label="Dark mode">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79z"/>
        </svg>
      </button>

      <!-- Light -->
      <button class="theme-btn" data-theme="light" data-tip="Light" aria-label="Light mode">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <circle cx="12" cy="12" r="5"/>
          <line x1="12" y1="1" x2="12" y2="3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <line x1="12" y1="21" x2="12" y2="23" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <line x1="1" y1="12" x2="3" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <line x1="21" y1="12" x2="23" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <line x1="4.22" y1="19.78" x2="5.64" y2="18.36" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <line x1="18.36" y1="5.64" x2="19.78" y2="4.22" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </button>

      <!-- Warm -->
      <button class="theme-btn" data-theme="warm" data-tip="Warm" aria-label="Warm mode">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2C8.13 2 5 5.13 5 9c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2.26c1.81-1.27 3-3.36 3-5.74 0-3.87-3.13-7-7-7z"/>
          <path d="M9 21h6M10 21v1h4v-1"/>
        </svg>
      </button>
    </div>
  </div>

  <ul class="nav-links">
    <li><a href="#about">About</a></li>
    <li><a href="#skills">Skills</a></li>
    <li><a href="#projects">Work</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
</nav>

<!-- Hero -->
<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-line"></div>
  <div style="padding-left: 3vw; position: relative; z-index: 1;">
    <p class="hero-eyebrow">Full Stack Developer — Available for hire</p>
    <h1 class="hero-name">
      <?php
        $parts = explode(' ', $name);
        echo htmlspecialchars($parts[0]);
        if (count($parts) > 1) {
          echo ' <em>' . htmlspecialchars(implode(' ', array_slice($parts, 1))) . '</em>';
        }
      ?>
    </h1>
    <p class="hero-title">Building the web, end to end.</p>
    <p class="hero-tagline"><?= htmlspecialchars($tagline) ?></p>
    <div class="hero-cta">
      <a href="#projects" class="btn-primary">View My Work</a>
      <a href="#contact" class="btn-ghost">Get in Touch</a>
    </div>
  </div>
  <div class="hero-scroll">
    <div class="scroll-line"></div>
    Scroll to explore
  </div>
</section>

<!-- About -->
<section id="about">
  <div data-aos="fade-up">
    <p class="section-eyebrow">About Me</p>
    <h2 class="section-title">The full picture,<br>front to back.</h2>
    <div class="section-divider"></div>
  </div>
  <div class="about-grid">
    <div class="about-text" data-aos="fade-right" data-aos-delay="100">
      <p>I'm a <strong>full stack developer</strong> who lives equally comfortably in a React component tree and a Postgres query plan. I care deeply about the craft — clean architecture, thoughtful UX, and code that the next developer won't hate.</p>
      <p>I've built everything from <strong>high-traffic APIs</strong> serving millions of requests to <strong>consumer-facing apps</strong> that needed to feel effortless. Whether the problem is a complex data pipeline or a pixel-perfect interface, I'm at home.</p>
      <p>I believe good software is invisible — it simply <em>works</em>, and works beautifully.</p>
    </div>
    <div class="about-stats" data-aos="fade-left" data-aos-delay="200">
      <div class="stat-box">
        <div class="stat-num">2+</div>
        <div class="stat-label">Years of experience</div>
      </div>
      <div class="stat-box">
        <div class="stat-num">10+</div>
        <div class="stat-label">Projects shipped</div>
      </div>
      <div class="stat-box">
        <div class="stat-num">5+</div>
        <div class="stat-label">Technologies</div>
      </div>
      <div class="stat-box">
        <div class="stat-num">∞</div>
        <div class="stat-label">Cups of coffee</div>
      </div>
    </div>
  </div>
</section>

<!-- Skills -->
<section id="skills">
  <div data-aos="fade-up">
    <p class="section-eyebrow">Capabilities</p>
    <h2 class="section-title">What I bring<br>to the table.</h2>
    <div class="section-divider"></div>
  </div>
  <div class="skills-grid">
    <?php foreach ($skills as $category => $items): ?>
    <div class="skill-card" data-aos="fade-up" data-aos-delay="<?= array_search($category, array_keys($skills)) * 80 ?>">
      <div class="skill-category"><?= htmlspecialchars($category) ?></div>
      <ul class="skill-list">
        <?php foreach ($items as $item): ?>
        <li><?= htmlspecialchars($item) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Projects -->
<section id="projects">
  <div data-aos="fade-up">
    <p class="section-eyebrow">Selected Work</p>
    <h2 class="section-title">Things I've built<br>that I'm proud of.</h2>
    <div class="section-divider"></div>
  </div>
  <div class="projects-list">
    <?php foreach ($projects as $i => $project): ?>
    <div class="project-card" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
      <div class="project-num">0<?= $i + 1 ?></div>
      <div>
        <h3 class="project-title"><?= htmlspecialchars($project['title']) ?></h3>
        <p class="project-desc"><?= htmlspecialchars($project['desc']) ?></p>
        <div class="project-stack">
          <?php foreach ($project['stack'] as $tech): ?>
          <span class="stack-tag"><?= htmlspecialchars($tech) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <a href="<?= htmlspecialchars($project['link']) ?>" class="project-link">
        View Project
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M1 13L13 1M13 1H5M13 1V9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Contact -->
<section id="contact">
  <div style="position: relative; z-index: 1;">
    <div data-aos="fade-up">
      <p class="section-eyebrow">Contact</p>
      <h2 class="section-title">Let's build something<br>remarkable together.</h2>
      <div class="section-divider" style="margin: 1.5rem auto 3rem;"></div>
    </div>
    <div data-aos="fade-up" data-aos-delay="100">
      <a href="mailto:<?= htmlspecialchars($email) ?>" class="contact-email">
        <?= htmlspecialchars($email) ?>
      </a>
    </div>
    <ul class="social-links" data-aos="fade-up" data-aos-delay="200">
      <li><a href="<?= htmlspecialchars($github) ?>" target="_blank" rel="noopener">GitHub</a></li>
      <li><a href="<?= htmlspecialchars($linkedin) ?>" target="_blank" rel="noopener">LinkedIn</a></li>
    </ul>
  </div>
</section>

<!-- Footer -->
<footer>
  <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($name) ?>. All rights reserved.</p>
  <p>Designed &amp; built with care.</p>
</footer>

<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800, easing: 'ease-out-cubic', once: true, offset: 60 });

  // ── Theme switcher
  const html    = document.documentElement;
  const btns    = document.querySelectorAll('.theme-btn');
  const STORAGE = 'portfolio-theme';

  function applyTheme(theme) {
    html.setAttribute('data-theme', theme);
    btns.forEach(b => b.classList.toggle('active', b.dataset.theme === theme));
    try { localStorage.setItem(STORAGE, theme); } catch(e) {}
  }

  // Restore saved theme
  try {
    const saved = localStorage.getItem(STORAGE);
    if (saved) applyTheme(saved);
  } catch(e) {}

  btns.forEach(btn => btn.addEventListener('click', () => applyTheme(btn.dataset.theme)));

  // ── Custom cursor
  const dot  = document.getElementById('cursor-dot');
  const ring = document.getElementById('cursor-ring');
  let mx = 0, my = 0, rx = 0, ry = 0;

  document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });
  (function animCursor() {
    rx += (mx - rx) * 0.12;
    ry += (my - ry) * 0.12;
    dot.style.left  = mx + 'px';  dot.style.top  = my + 'px';
    ring.style.left = rx + 'px';  ring.style.top = ry + 'px';
    requestAnimationFrame(animCursor);
  })();
  document.addEventListener('mouseleave', () => { dot.style.opacity='0'; ring.style.opacity='0'; });
  document.addEventListener('mouseenter', () => { dot.style.opacity='1'; ring.style.opacity='1'; });

  // ── Hero parallax
  const heroBg = document.querySelector('.hero-bg');
  document.getElementById('hero').addEventListener('mousemove', e => {
    const { left, top, width, height } = e.currentTarget.getBoundingClientRect();
    const x = ((e.clientX - left) / width  - 0.5) * 20;
    const y = ((e.clientY - top)  / height - 0.5) * 12;
    heroBg.style.transform = `translate(${x}px, ${y}px)`;
  });

  // ── Counter animation
  function animateCounter(el, target, duration = 1600) {
    if (el.textContent.trim() === '∞') return;
    const suffix = el.textContent.replace(/[0-9]/g, '');
    const start  = performance.now();
    (function step(now) {
      const t    = Math.min((now - start) / duration, 1);
      const ease = 1 - Math.pow(1 - t, 3);
      el.textContent = Math.floor(ease * target) + suffix;
      if (t < 1) requestAnimationFrame(step);
    })(start);
  }
  const statNums = document.querySelectorAll('.stat-num');
  const targets  = [2, 10, 5];
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        statNums.forEach((el, i) => { if (targets[i] !== undefined) animateCounter(el, targets[i]); });
        obs.disconnect();
      }
    });
  }, { threshold: 0.3 });
  if (document.querySelector('.about-stats')) obs.observe(document.querySelector('.about-stats'));
</script>

</body>
</html>