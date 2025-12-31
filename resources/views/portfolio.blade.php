<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seoTitle ?? 'fmoweb - Faysal Mahamud | Web Designer & Developer' }}</title>
    <meta name="description" content="{{ $seoDescription ?? 'Modern portfolio website for fmoweb (Faysal Mahamud) showing web design & development services, projects and contact details.' }}">
    <meta name="keywords" content="fmoweb, Faysal Mahamud, web developer, web designer, portfolio, Laravel, Tailwind CSS, Bangladesh">
    <meta name="author" content="Faysal Mahamud">
    <link rel="canonical" href="{{ url('/') }}">
    <meta name="robots" content="index,follow">
    <meta property="og:title" content="{{ $seoTitle ?? 'fmoweb - Faysal Mahamud' }}">
    <meta property="og:description" content="{{ $seoDescription ?? 'Modern responsive portfolio and services website built by fmoweb.' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('fMOWEB.png') }}">
    <meta property="og:site_name" content="fmoweb">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle ?? 'fmoweb - Faysal Mahamud' }}">
    <meta name="twitter:description" content="{{ $seoDescription ?? 'Modern responsive portfolio and services website built by fmoweb.' }}">
    <meta name="twitter:image" content="{{ asset('fMOWEB.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('fMOWEB.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.15.1/devicon.min.css" />
    <style>
        html,
        body {
            scroll-behavior: smooth;
            max-width: 100%;
            overflow-x: hidden;
        }

        .theme-toggle-btn {
            width: 1.6rem;
            height: 1.6rem;
            border-radius: 9999px;
            border-width: 1px;
            border-color: rgba(148, 163, 184, 0.8);
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .theme-toggle-btn:is(:hover, :focus-visible) {
            transform: scale(1.05);
            border-color: rgb(148, 163, 184);
        }

        .theme-toggle-btn.is-active-theme {
            box-shadow:
                0 0 0 2px rgba(15, 23, 42, 1),
                0 0 0 4px rgba(56, 189, 248, 0.9);
        }

        /* Skills badges keep the same base Tailwind background in every theme */
        .skills-badge {
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background-color 0.18s ease;
        }

        .skills-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.85);
            background-color: rgba(15, 23, 42, 0.95);
        }

        /* Theme-aware hover border color */
        .theme-border-hover {
            transition: border-color 0.18s ease;
        }

        body[data-theme='blue'] .theme-border-hover:hover {
            border-color: #38bdf8;
        }

        body[data-theme='orange'] .theme-border-hover:hover {
            border-color: #fb923c;
        }

        body[data-theme='green'] .theme-border-hover:hover {
            border-color: #22c55e;
        }

        body[data-theme='light'] .theme-border-hover:hover {
            border-color: #2563eb;
        }

        .header-nav-link {
            position: relative;
            transition: color 0.18s ease;
        }

        .header-nav-link.is-active {
            color: #38bdf8;
        }

        /* Theme change glow overlay */
        body.theme-transitioning::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 50;
            background:
                radial-gradient(circle at top, rgba(56, 189, 248, 0.32), transparent 55%),
                radial-gradient(circle at center, rgba(236, 72, 153, 0.22), transparent 60%),
                radial-gradient(circle at bottom, rgba(249, 115, 22, 0.32), transparent 55%);
            opacity: 0;
            animation: themeSwitchGlow 0.55s ease-out forwards;
        }

        @keyframes themeSwitchGlow {
            0% {
                opacity: 0;
            }
            25% {
                opacity: 0.6;
            }
            100% {
                opacity: 0;
            }
        }

        /* Orange theme overrides */
        body[data-theme='orange'] header nav a:hover {
            color: #fb923c;
        }

        body[data-theme='orange'] .header-nav-link.is-active {
            color: #fb923c;
        }

        body[data-theme='orange'] header {
            background-color: rgba(15, 23, 42, 0.98);
            border-color: rgba(248, 153, 72, 0.6);
        }

        body[data-theme='orange'] #skills {
            background-image: linear-gradient(to right, #020617, #7c2d12, #020617);
            border-color: rgba(248, 153, 72, 0.55);
        }

        body[data-theme='orange'] footer {
            background-color: #020617;
            border-color: rgba(248, 153, 72, 0.45);
        }

        body[data-theme='orange'] .hero-accent-label {
            color: rgba(251, 146, 60, 0.9);
        }

        body[data-theme='orange'] .hero-name-accent {
            color: #fb923c;
        }

        body[data-theme='orange'] .hero-contact-btn {
            background-color: #f97316;
            color: #0f172a;
            box-shadow: 0 12px 30px rgba(248, 153, 72, 0.4);
        }

        body[data-theme='orange'] .hero-contact-btn:hover {
            background-color: #fb923c;
        }

        body[data-theme='orange'] .hero-secondary-btn {
            border-color: rgba(251, 146, 60, 0.85);
            background: linear-gradient(to right, #020617, rgba(251, 146, 60, 0.18), #020617);
            box-shadow: 0 10px 26px rgba(251, 146, 60, 0.35);
        }

        body[data-theme='orange'] .hero-stat-number,
        body[data-theme='orange'] #completed-projects-count {
            color: #fb923c;
        }

        body[data-theme='orange'] .projects-label-bar {
            border-color: rgba(251, 146, 60, 0.85);
            background-image: linear-gradient(to right, #7c2d12, #fb923c, #7c2d12);
            color: #fefce8;
            box-shadow: 0 8px 24px rgba(251, 146, 60, 0.35);
        }

        /* Green theme overrides */
        body[data-theme='green'] header nav a:hover {
            color: #22c55e;
        }

        body[data-theme='green'] .header-nav-link.is-active {
            color: #22c55e;
        }

        body[data-theme='green'] header {
            background-color: rgba(6, 78, 59, 0.98);
            border-color: rgba(45, 212, 191, 0.6);
        }

        body[data-theme='green'] #skills {
            background-image: linear-gradient(to right, #020617, #064e3b, #020617);
            border-color: rgba(45, 212, 191, 0.6);
        }

        body[data-theme='green'] footer {
            background-color: #020617;
            border-color: rgba(45, 212, 191, 0.5);
        }

        body[data-theme='green'] .hero-accent-label {
            color: rgba(34, 197, 94, 0.9);
        }

        body[data-theme='green'] .hero-name-accent {
            color: #22c55e;
        }

        body[data-theme='green'] .hero-contact-btn {
            background-color: #22c55e;
            color: #022c22;
            box-shadow: 0 12px 30px rgba(34, 197, 94, 0.4);
        }

        body[data-theme='green'] .hero-contact-btn:hover {
            background-color: #4ade80;
        }

        body[data-theme='green'] .hero-secondary-btn {
            border-color: rgba(45, 212, 191, 0.9);
            background: linear-gradient(to right, #020617, rgba(45, 212, 191, 0.2), #020617);
            box-shadow: 0 10px 26px rgba(45, 212, 191, 0.35);
        }

        body[data-theme='green'] .hero-stat-number,
        body[data-theme='green'] #completed-projects-count {
            color: #22c55e;
        }

        body[data-theme='green'] .projects-label-bar {
            border-color: rgba(45, 212, 191, 0.9);
            background-image: linear-gradient(to right, #064e3b, #22c55e, #064e3b);
            color: #ecfdf3;
            box-shadow: 0 8px 24px rgba(45, 212, 191, 0.35);
        }

        /* Light theme overrides */
        body[data-theme='light'] {
            background-color: #f9fafb;
            color: #020617;
        }

        body[data-theme='light'] .min-h-screen {
            background-image: linear-gradient(to bottom right, #f9fafb, #e5e7eb, #f9fafb);
        }

        body[data-theme='light'] header {
            background-color: rgba(255, 255, 255, 0.9);
            border-color: rgba(148, 163, 184, 0.8);
        }

        body[data-theme='light'] header nav a {
            color: #020617;
        }

        /* Light theme mobile nav matches header */
        body[data-theme='light'] #mobile-nav {
            background-color: #f9fafb;
            border-color: rgba(148, 163, 184, 0.8);
        }

        body[data-theme='light'] #mobile-nav .mobile-nav-link {
            color: #020617;
        }

        body[data-theme='light'] .header-logo-text {
            color: #020617;
        }

        body[data-theme='light'] .header-logo-group {
        }

        body[data-theme='light'] .header-logo-group img {
            filter: drop-shadow(0 0 4px rgba(15, 23, 42, 0.35));
        }

        body[data-theme='light'] header nav a:hover {
            color: #2563eb;
        }

        body[data-theme='light'] .header-nav-link.is-active {
            color: #2563eb;
        }

        body[data-theme='light'] .hero-accent-label {
            color: rgba(37, 99, 235, 0.9);
        }

        body[data-theme='light'] .hero-heading-line {
            color: #0b1120;
        }

        body[data-theme='light'] .hero-name-accent {
            color: #2563eb;
        }

        body[data-theme='light'] .hero-contact-btn {
            background-color: #2563eb;
            color: #f9fafb;
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.35);
        }

        body[data-theme='light'] .hero-contact-btn:hover {
            background-color: #1d4ed8;
        }

        body[data-theme='light'] .hero-secondary-btn {
            border-color: rgba(148, 163, 184, 0.9);
            background: linear-gradient(to right, #e5e7eb, #f9fafb, #e5e7eb);
            color: #020617;
            box-shadow: 0 8px 24px rgba(148, 163, 184, 0.4);
        }

        body[data-theme='light'] .hero-intro {
            color: #4b5563;
        }

        body[data-theme='light'] .hero-stat-number,
        body[data-theme='light'] #completed-projects-count {
            color: #2563eb;
        }

        body[data-theme='light'] #about h2,
        body[data-theme='light'] #about .font-semibold {
            color: #020617;
        }

        body[data-theme='light'] #about p {
            color: #4b5563;
        }

        body[data-theme='light'] #projects .projects-subtitle {
            color: #4b5563;
        }

        body[data-theme='light'] #contact .contact-heading {
            color: #020617;
        }

        body[data-theme='light'] #contact .contact-subtitle {
            color: #4b5563;
        }

        body[data-theme='light'] #skills {
            background-color: #e5e7eb;
            border-color: rgba(148, 163, 184, 0.7);
        }

        body[data-theme='light'] #about,
        body[data-theme='light'] #projects,
        body[data-theme='light'] #contact {
            background-color: #f9fafb;
        }

        body[data-theme='light'] .projects-label-bar {
            border-color: rgba(37, 99, 235, 0.85);
            background-image: linear-gradient(to right, #dbeafe, #2563eb, #dbeafe);
            color: #0b1120;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.35);
        }

        /* Theme-colored base borders for project cards */
        body[data-theme='blue'] #projects [data-project-card] {
            border-color: #38bdf8;
        }

        body[data-theme='orange'] #projects [data-project-card] {
            border-color: #fb923c;
        }

        body[data-theme='green'] #projects [data-project-card] {
            border-color: #22c55e;
        }

        body[data-theme='light'] #projects [data-project-card] {
            border-color: #2563eb;
        }

        body[data-theme='light'] footer {
            background-color: #020617;
            border-color: rgba(15, 23, 42, 0.95);
            color: #e5e7eb;
        }

        body[data-theme='light'] footer span,
        body[data-theme='light'] footer a {
            color: #e5e7eb;
        }

        body[data-theme='light'] footer a:hover {
            color: #bfdbfe;
        }

        /* Smooth ring transition */
        .hero-ring-glow,
        .hero-ring-bg,
        .hero-ring-conic {
            transition: background 0.4s ease, background-image 0.4s ease, opacity 0.4s ease;
        }

        /* Orange theme hero ring */
        body[data-theme='orange'] .hero-ring-glow {
            background-image: linear-gradient(to top right, #7c2d12, #f97316, #fed7aa);
        }

        body[data-theme='orange'] .hero-ring-bg {
            background-image: linear-gradient(to top right, #ea580c, #f97316, #facc15);
        }

        body[data-theme='orange'] .hero-ring-conic {
            background-image: conic-gradient(from 0deg, rgba(255,255,255,0.95), #f97316, #facc15, #22c55e, transparent 65%, transparent 100%);
        }

        /* Green theme hero ring */
        body[data-theme='green'] .hero-ring-glow {
            background-image: linear-gradient(to top right, #064e3b, #22c55e, #bbf7d0);
        }

        body[data-theme='green'] .hero-ring-bg {
            background-image: linear-gradient(to top right, #16a34a, #22c55e, #a3e635);
        }

        body[data-theme='green'] .hero-ring-conic {
            background-image: conic-gradient(from 0deg, rgba(255,255,255,0.95), #22c55e, #a3e635, #14b8a6, transparent 65%, transparent 100%);
        }

        /* Light theme hero ring (softer blue) */
        body[data-theme='light'] .hero-ring-glow {
            background-image: linear-gradient(to top right, #bfdbfe, #60a5fa, #e0f2fe);
        }

        body[data-theme='light'] .hero-ring-bg {
            background-image: linear-gradient(to top right, #60a5fa, #2563eb, #38bdf8);
        }

        body[data-theme='light'] .hero-ring-conic {
            background-image: conic-gradient(from 0deg, rgba(255,255,255,0.95), #2563eb, #38bdf8, #818cf8, transparent 65%, transparent 100%);
        }

        /* Scroll animation base styles */
        [data-scroll-animate] {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
            will-change: opacity, transform;
        }

        /* Direction + type variants */
        [data-scroll-animate='fade-up'] {
            transform: translateY(24px);
        }

        [data-scroll-animate='fade-down'] {
            transform: translateY(-24px);
        }

        [data-scroll-animate='fade-left'] {
            transform: translateX(32px);
        }

        [data-scroll-animate='fade-right'] {
            transform: translateX(-32px);
        }

        [data-scroll-animate='zoom-in'] {
            transform: scale(0.9);
        }

        [data-scroll-animate='zoom-in-up'] {
            transform: translateY(24px) scale(0.9);
        }

        [data-scroll-animate].is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Hero ring + image entry animation on page load */
        .hero-ring-outer-anim {
            opacity: 0;
            transform: translateY(-40px);
            animation: heroRingDrop 0.9s ease-out 0.15s forwards;
        }

        .hero-image-outer-anim {
            opacity: 0;
            transform: translateY(80px) scale(0.96);
            animation: heroImageRise 1s ease-out 0.3s forwards;
        }

        @keyframes heroRingDrop {
            0% {
                opacity: 0;
                transform: translateY(-40px) scale(0.98);
            }
            60% {
                opacity: 1;
                transform: translateY(6px) scale(1);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroImageRise {
            0% {
                opacity: 0;
                transform: translateY(80px) scale(0.9);
            }
            60% {
                opacity: 1;
                transform: translateY(-8px) scale(1.03);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 overflow-x-hidden" data-theme="blue">
    <div class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 flex flex-col">
        <!-- Top navigation -->
        <header class="fixed top-0 inset-x-0 z-40 border-b border-slate-800/80 bg-slate-900/95 backdrop-blur">
            <div class="w-full px-4 md:px-14 lg:px-28 py-4 flex items-center justify-between gap-6">
                <a href="#home" class="header-logo-group flex items-center gap-3 cursor-pointer">
                    <img src="{{ asset('fMOWEB.png') }}" alt="fmoweb logo" class="h-8 w-auto">
                    <span class="header-logo-text text-sm md:text-base font-semibold tracking-wide uppercase text-slate-200">fmoweb</span>
                </a>

                <div class="flex md:hidden items-center gap-1.5">
                    <button type="button" data-theme-toggle="blue" class="theme-toggle-btn bg-gradient-to-tr from-sky-500 to-cyan-400" aria-label="Blue theme"></button>
                    <button type="button" data-theme-toggle="orange" class="theme-toggle-btn bg-gradient-to-tr from-orange-500 to-amber-400" aria-label="Orange theme"></button>
                    <button type="button" data-theme-toggle="green" class="theme-toggle-btn bg-gradient-to-tr from-emerald-500 to-lime-400" aria-label="Green theme"></button>
                    <button type="button" data-theme-toggle="light" class="theme-toggle-btn bg-gradient-to-tr from-slate-100 to-slate-300" aria-label="Light theme"></button>
                </div>

                <div class="flex items-center gap-3 md:gap-4">
                    <nav class="hidden md:flex items-center gap-8 text-sm md:text-base font-semibold text-slate-300">
                        <a href="#home" data-nav-target="home" class="header-nav-link hover:text-sky-400 transition">Home</a>
                        <a href="#about" data-nav-target="about" class="header-nav-link hover:text-sky-400 transition">Services</a>
                        <a href="#about" data-nav-target="about" class="header-nav-link hover:text-sky-400 transition">About me</a>
                        <a href="#projects" data-nav-target="projects" class="header-nav-link hover:text-sky-400 transition">Projects</a>
                        <a href="#contact" data-nav-target="contact" class="header-nav-link hover:text-sky-400 transition">Contact</a>
                    </nav>
                    <!-- Mobile menu toggle -->
                    <button type="button" data-mobile-nav-toggle class="md:hidden inline-flex items-center justify-center rounded-full border border-slate-700/80 bg-slate-900/90 p-2 text-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500/60" aria-expanded="false" aria-label="Toggle navigation">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5">
                            <path fill="currentColor" d="M4 7.25A.75.75 0 0 1 4.75 6.5h14.5a.75.75 0 0 1 0 1.5H4.75A.75.75 0 0 1 4 7.25Zm0 4.75c0-.414.336-.75.75-.75h14.5a.75.75 0 0 1 0 1.5H4.75a.75.75 0 0 1-.75-.75Zm.75 4a.75.75 0 0 0 0 1.5h14.5a.75.75 0 0 0 0-1.5H4.75Z" />
                        </svg>
                    </button>
                    <div class="hidden md:flex items-center gap-1.5">
                        <button type="button" data-theme-toggle="blue" class="theme-toggle-btn bg-gradient-to-tr from-sky-500 to-cyan-400" aria-label="Blue theme"></button>
                        <button type="button" data-theme-toggle="orange" class="theme-toggle-btn bg-gradient-to-tr from-orange-500 to-amber-400" aria-label="Orange theme"></button>
                        <button type="button" data-theme-toggle="green" class="theme-toggle-btn bg-gradient-to-tr from-emerald-500 to-lime-400" aria-label="Green theme"></button>
                        <button type="button" data-theme-toggle="light" class="theme-toggle-btn bg-gradient-to-tr from-slate-100 to-slate-300" aria-label="Light theme"></button>
                    </div>
                </div>
            </div>

            <!-- Mobile nav -->
            <div id="mobile-nav" class="md:hidden border-t border-slate-800/80 bg-slate-950/98 hidden">
                <div class="px-4 py-3 flex flex-col gap-2 text-sm font-semibold text-slate-200">
                    <a href="#home" class="mobile-nav-link header-nav-link py-1.5" data-nav-target="home">Home</a>
                    <a href="#about" class="mobile-nav-link header-nav-link py-1.5" data-nav-target="about">Services</a>
                    <a href="#about" class="mobile-nav-link header-nav-link py-1.5" data-nav-target="about">About me</a>
                    <a href="#projects" class="mobile-nav-link header-nav-link py-1.5" data-nav-target="projects">Projects</a>
                    <a href="#contact" class="mobile-nav-link header-nav-link py-1.5" data-nav-target="contact">Contact</a>

                    <div class="pt-2 flex items-center gap-2">
                        <span class="text-[11px] uppercase tracking-[0.18em] text-slate-400">Theme</span>
                        <div class="flex items-center gap-1.5">
                            <button type="button" data-theme-toggle="blue" class="theme-toggle-btn bg-gradient-to-tr from-sky-500 to-cyan-400" aria-label="Blue theme"></button>
                            <button type="button" data-theme-toggle="orange" class="theme-toggle-btn bg-gradient-to-tr from-orange-500 to-amber-400" aria-label="Orange theme"></button>
                            <button type="button" data-theme-toggle="green" class="theme-toggle-btn bg-gradient-to-tr from-emerald-500 to-lime-400" aria-label="Green theme"></button>
                            <button type="button" data-theme-toggle="light" class="theme-toggle-btn bg-gradient-to-tr from-slate-100 to-slate-300" aria-label="Light theme"></button>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main id="home" class="flex-1 flex flex-col pt-16 scroll-mt-16 md:scroll-mt-20">
            <!-- Hero section -->
            <section data-scroll-animate="fade-up" class="w-full px-4 md:px-14 lg:px-28 py-12 md:py-20 grid md:grid-cols-2 gap-12 md:gap-20 items-center md:items-end overflow-hidden order-1 md:order-1">
                <div class="space-y-6 order-2 md:order-1">
                    <p class="hero-accent-label text-xs md:text-sm font-semibold tracking-[0.35em] uppercase text-sky-400/90">Hello</p>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight">
                        <span class="hero-heading-line block text-slate-200">I'm <span class="hero-name-accent text-sky-400">Faysal</span></span>
                        <span class="hero-heading-line block text-slate-50 mt-1">Software &amp; Web Developer</span>
                    </h1>
                    <p class="hero-intro text-sm md:text-base text-slate-300 max-w-xl hidden md:block">
                        I am a full stack web developer with experience in building responsive and modern websites.
                        I create admin dashboards, business and eCommerce websites, custom API systems, and
                        authentication features. Clean code, quick delivery and good communication are my priorities.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="#contact" class="hero-contact-btn inline-flex items-center justify-center px-6 py-2.5 rounded-full bg-sky-500 text-slate-950 text-sm md:text-base font-semibold shadow-lg shadow-sky-500/30 hover:bg-sky-400 transition">
                            Contact me
                        </a>
                        <a href="#projects" class="hero-secondary-btn inline-flex items-center justify-center px-6 py-2.5 rounded-full border border-sky-400/70 bg-gradient-to-r from-slate-950 via-indigo-700/70 to-slate-950 text-slate-50 text-sm md:text-base font-semibold shadow-md shadow-sky-500/30 hover:from-sky-600 hover:via-indigo-500 hover:to-cyan-400 transition">
                            See my work
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-2.5 pt-6 text-[11px] md:text-base md:flex md:flex-wrap md:gap-8">
                        <div class="text-center md:text-left">
                            <p id="completed-projects-count" class="hero-stat-number text-xl md:text-3xl font-bold text-sky-400">10+</p>
                            <p class="text-slate-400 text-xs md:text-sm">Completed projects</p>
                        </div>
                        <div class="text-center md:text-left">
                            <p id="client-satisfaction-count" class="hero-stat-number text-xl md:text-3xl font-bold text-sky-400">100%</p>
                            <p class="text-slate-400 text-xs md:text-sm">Client satisfaction</p>
                        </div>
                        <div class="text-center md:text-left">
                            <p id="experience-months-count" class="hero-stat-number text-xl md:text-3xl font-bold text-sky-400">5+</p>
                            <p class="text-slate-400 text-[10px] md:text-sm">Months of experience</p>
                        </div>
                    </div>
                </div>

                <div class="relative flex justify-center order-1 md:order-2 md:self-end">
                    <div class="hero-ring-outer-anim relative">
                        <!-- Outer subtle glow -->
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="hero-ring-glow w-[20rem] h-[20rem] sm:w-[24rem] sm:h-[24rem] md:w-[40rem] md:h-[40rem] rounded-full bg-gradient-to-tr from-sky-700 via-indigo-700 to-sky-500 blur-3xl opacity-40"></div>
                        </div>

                        <!-- Main circle + image -->
                        <div class="relative w-[18rem] h-[18rem] sm:w-[22rem] sm:h-[22rem] md:w-[30rem] md:h-[30rem] flex items-center justify-center md:-translate-x-4">
                            <!-- Circular ring background (slightly larger than container for outer growth) -->
                            <div class="hero-ring-bg absolute w-[115%] h-[115%] rounded-full bg-gradient-to-tr from-sky-600 via-indigo-500 to-sky-400 opacity-90"></div>
                            <!-- Rotating multi-color light effect around the ring -->
                            <div class="hero-ring-conic absolute w-[115%] h-[115%] rounded-full bg-[conic-gradient(from_0deg,rgba(255,255,255,0.9),#0ea5e9,#22d3ee,#6366f1,transparent_65%,transparent_100%)] mix-blend-screen opacity-80 animate-[spin_6s_linear_infinite]"></div>
                            <!-- Inner cut-out: white center inside the ring -->
                            <div class="absolute w-[88%] h-[88%] rounded-full bg-white"></div>

                            <!-- Foreground image (bg removed) -->
                            <div class="hero-image-outer-anim relative w-full h-full flex items-center justify-center">
                                <img src="{{ asset('111.webp') }}" alt="Faysal Mahamud" class="w-full h-full object-contain transform scale-[1.25] translate-y-9">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Skills strip -->
            <section id="skills" data-scroll-animate="fade-right" class="border-y border-slate-800 bg-slate-900/80 order-2 md:order-2">
                <div class="w-full px-4 md:px-14 lg:px-28 py-3 md:py-4 flex flex-wrap items-center justify-center gap-2.5 md:gap-3 text-[11px] md:text-sm text-slate-300">
                    <span class="skills-badge theme-border-hover px-2.5 py-1 md:px-3 md:py-1.5 rounded-full bg-slate-800/80 border border-slate-700 flex items-center gap-2">
                        <i class="devicon-html5-plain colored text-base md:text-lg"></i>
                        <span>HTML5</span>
                    </span>
                    <span class="skills-badge theme-border-hover px-2.5 py-1 md:px-3 md:py-1.5 rounded-full bg-slate-800/80 border border-slate-700 flex items-center gap-2">
                        <i class="devicon-css3-plain colored text-base md:text-lg"></i>
                        <span>CSS</span>
                    </span>
                    <span class="skills-badge theme-border-hover px-2.5 py-1 md:px-3 md:py-1.5 rounded-full bg-slate-800/80 border border-slate-700 flex items-center gap-2">
                        <i class="devicon-javascript-plain colored text-base md:text-lg"></i>
                        <span>JavaScript</span>
                    </span>
                    <span class="skills-badge theme-border-hover px-2.5 py-1 md:px-3 md:py-1.5 rounded-full bg-slate-800/80 border border-slate-700 flex items-center gap-2">
                        <i class="devicon-php-plain colored text-base md:text-lg"></i>
                        <i class="devicon-laravel-plain colored text-base md:text-lg"></i>
                        <span>PHP / Laravel</span>
                    </span>
                    <span class="skills-badge theme-border-hover px-2.5 py-1 md:px-3 md:py-1.5 rounded-full bg-slate-800/80 border border-slate-700 flex items-center gap-2">
                        <i class="devicon-python-plain colored text-base md:text-lg"></i>
                        <span>Python</span>
                    </span>
                    <span class="skills-badge theme-border-hover px-2.5 py-1 md:px-3 md:py-1.5 rounded-full bg-slate-800/80 border border-slate-700 flex items-center gap-2">
                        <i class="devicon-nodejs-plain colored text-base md:text-lg"></i>
                        <span>Node.js</span>
                    </span>
                    <span class="skills-badge theme-border-hover px-2.5 py-1 md:px-3 md:py-1.5 rounded-full bg-slate-800/80 border border-slate-700 flex items-center gap-2">
                        <i class="devicon-nextjs-original text-base md:text-lg"></i>
                        <span>Next.js</span>
                    </span>
                    <span class="skills-badge theme-border-hover px-2.5 py-1 md:px-3 md:py-1.5 rounded-full bg-slate-800/80 border border-slate-700 flex items-center gap-2">
                        <i class="devicon-postman-plain colored text-base md:text-lg"></i>
                        <span>REST APIs</span>
                    </span>
                </div>
            </section>

            <!-- About & services -->
            <section id="about" class="w-full px-4 md:px-14 lg:px-28 py-12 md:py-16 grid md:grid-cols-[minmax(0,1.1fr)_minmax(0,1.4fr)] gap-10 md:gap-16 scroll-mt-16 md:scroll-mt-20 order-3 md:order-3">
                <div class="space-y-6" data-scroll-animate="fade-right">
                    <h2 class="text-2xl md:text-3xl font-semibold text-slate-50">Services</h2>
                    <div class="space-y-5 text-sm md:text-base text-slate-300">
                        <div class="flex items-start gap-4">
                            <div class="mt-1 w-8 h-8 rounded-full border border-orange-500 flex items-center justify-center text-orange-400 text-xs">&lt;/&gt;</div>
                            <div>
                                <p class="font-semibold text-slate-100">Website Development</p>
                                <p class="text-slate-400 text-xs md:text-sm">Responsive, modern websites and admin dashboards built with Laravel and modern frontend tools.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="mt-1 w-8 h-8 rounded-full border border-orange-500 flex items-center justify-center text-orange-400 text-xs">APP</div>
                            <div>
                                <p class="font-semibold text-slate-100">App Development</p>
                                <p class="text-slate-400 text-xs md:text-sm">Custom web applications, business tools and eCommerce solutions tailored to your needs.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="mt-1 w-8 h-8 rounded-full border border-orange-500 flex items-center justify-center text-orange-400 text-xs">HOST</div>
                            <div>
                                <p class="font-semibold text-slate-100">Website Hosting</p>
                                <p class="text-slate-400 text-xs md:text-sm">Secure, fast and reliable deployment setups for your Laravel and Node.js projects.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6" data-scroll-animate="fade-left">
                    <h2 class="text-2xl md:text-3xl font-semibold text-slate-50">About me</h2>
                    <p class="text-sm md:text-base text-slate-300 leading-relaxed">
                        I am a full stack web developer with experience in building responsive and modern websites.
                        I create admin dashboards, business and eCommerce websites, custom API systems, and user
                        authentication features. I work with modern tools and frameworks to ensure fast, secure and
                        high-quality web solutions.
                    </p>
                    <p class="text-sm md:text-base text-slate-300 leading-relaxed">
                        Clean code, quick delivery and good communication are my priorities. I enjoy working closely
                        with clients to understand their ideas and turn them into polished, production-ready products.
                    </p>
                </div>
            </section>

            <!-- What I can build -->
            <section data-scroll-animate="fade-down" class="w-full px-4 md:px-14 lg:px-28 py-14 md:py-20 bg-slate-900 order-5 md:order-4">
                <div class="w-full space-y-6">
                    <div class="w-full flex flex-col items-center text-center gap-2">
                        <p class="text-xs md:text-sm tracking-[0.25em] uppercase text-orange-300">What I can build</p>
                        <h2 class="text-2xl md:text-3xl font-semibold text-slate-50">Web solutions for your ideas</h2>
                        <p class="mt-1 text-sm md:text-base text-slate-300 max-w-3xl">From simple portfolio sites to complex dashboards, I design and develop complete web experiences tailored to your business.</p>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-5">
                        <!-- Business / portfolio websites -->
                        <div class="rounded-2xl border border-slate-800 theme-border-hover bg-gradient-to-br from-slate-950 via-orange-500/18 to-slate-900/80 p-5 md:p-6 min-h-[190px] flex flex-col gap-3 justify-center hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(15,23,42,0.9)] transition">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-orange-500/15 border border-orange-400/70 flex items-center justify-center text-orange-400">
                                    <!-- Globe / website icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5">
                                        <path fill="currentColor" d="M12 2.25A9.75 9.75 0 1 0 21.75 12 9.76 9.76 0 0 0 12 2.25Zm0 1.5a8.22 8.22 0 0 1 2.25.32 13.38 13.38 0 0 0-1.86 3.68H9.61A8.26 8.26 0 0 1 12 3.75Zm-3.4.74A6.8 6.8 0 0 0 7 8.75H4.53A8.28 8.28 0 0 1 8.6 4.49Zm-4.07 9.76A8.25 8.25 0 0 1 4.53 9.5H7a10.9 10.9 0 0 0 1.6 4.76 10.9 10.9 0 0 0-1.6 4.74H4.53a8.25 8.25 0 0 1-0.99-4.75Zm1.94 6.02H7a6.8 6.8 0 0 0 1.6 3.52A8.28 8.28 0 0 1 4.47 20.27ZM12 20.25a8.26 8.26 0 0 1-2.39-.35 13.42 13.42 0 0 0 1.88-3.89h2.78A13.42 13.42 0 0 0 14.39 19.9 8.26 8.26 0 0 1 12 20.25Zm3.8-1.24A6.81 6.81 0 0 0 17 16.25h2.47a8.28 8.28 0 0 1-4.07 2.76ZM17 14.25a6.79 6.79 0 0 0-1.2-3.75h3.17a8.25 8.25 0 0 1 .96 3.75Zm-2.21-5.75A12 12 0 0 1 15.9 8.75H8.1A12 12 0 0 1 9.21 6.5Z" />
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-sm md:text-base font-semibold text-slate-50">Business & portfolio sites</p>
                                    <p class="text-[12px] md:text-xs text-slate-400">Modern, responsive websites for brands, agencies and personal portfolios.</p>
                                </div>
                            </div>
                        </div>

                        <!-- E-commerce sites -->
                        <div class="rounded-2xl border border-slate-800 theme-border-hover bg-gradient-to-br from-slate-950 via-emerald-500/18 to-slate-900/80 p-5 md:p-6 min-h-[190px] flex flex-col gap-3 justify-center hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(15,23,42,0.9)] transition">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-400/70 flex items-center justify-center text-emerald-400">
                                    <!-- Shopping cart icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5">
                                        <path fill="currentColor" d="M4.25 4.75A.75.75 0 0 1 5 4h1.38a1.75 1.75 0 0 1 1.7 1.34l.26 1.06h9.66a1.5 1.5 0 0 1 1.45 1.9l-1.17 4.1a2.25 2.25 0 0 1-2.17 1.62H10a2.25 2.25 0 0 1-2.17-1.72L6.16 5.55a.25.25 0 0 0-.24-.19H5a.75.75 0 0 1-.75-.75Zm4.1 3.25 1.16 4.55a.75.75 0 0 0 .72.56h6.16a.75.75 0 0 0 .72-.54L18.3 8H8.35ZM10 18.25a1.25 1.25 0 1 1-2.5 0 1.25 1.25 0 0 1 2.5 0Zm7.75 1.25a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5Z" />
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-sm md:text-base font-semibold text-slate-50">E-commerce platforms</p>
                                    <p class="text-[12px] md:text-xs text-slate-400">Product catalog, cart and checkout experiences with secure payments.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Admin dashboards -->
                        <div class="rounded-2xl border border-slate-800 theme-border-hover bg-gradient-to-br from-slate-950 via-sky-500/18 to-slate-900/80 p-5 md:p-6 min-h-[190px] flex flex-col gap-3 justify-center hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(15,23,42,0.9)] transition">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-sky-500/15 border border-sky-400/70 flex items-center justify-center text-sky-400">
                                    <!-- Dashboard icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5">
                                        <path fill="currentColor" d="M4.75 4A1.75 1.75 0 0 0 3 5.75v4.5A1.75 1.75 0 0 0 4.75 12h4.5A1.75 1.75 0 0 0 11 10.25v-4.5A1.75 1.75 0 0 0 9.25 4h-4.5Zm0 8A1.75 1.75 0 0 0 3 13.75v4.5A1.75 1.75 0 0 0 4.75 20h4.5A1.75 1.75 0 0 0 11 18.25v-4.5A1.75 1.75 0 0 0 9.25 12h-4.5Zm9.5-8A1.75 1.75 0 0 0 12 5.75v2.5A1.75 1.75 0 0 0 13.75 10h5.5A1.75 1.75 0 0 0 21 8.25v-2.5A1.75 1.75 0 0 0 19.25 4h-5.5Zm0 8A1.75 1.75 0 0 0 12 13.75v4.5A1.75 1.75 0 0 0 13.75 20h5.5A1.75 1.75 0 0 0 21 18.25v-4.5A1.75 1.75 0 0 0 19.25 12h-5.5Z" />
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-sm md:text-base font-semibold text-slate-50">Admin dashboards</p>
                                    <p class="text-[12px] md:text-xs text-slate-400">Custom dashboards and panels to manage users, orders, content and reports.</p>
                                </div>
                            </div>
                        </div>

                        <!-- APIs & authentication -->
                        <div class="rounded-2xl border border-slate-800 theme-border-hover bg-gradient-to-br from-slate-950 via-rose-500/20 to-slate-900/80 p-5 md:p-6 min-h-[190px] flex flex-col gap-3 justify-center hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(15,23,42,0.9)] transition">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-400/70 flex items-center justify-center text-rose-400">
                                    <!-- Lock / API icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5">
                                        <path fill="currentColor" d="M8.25 10V7.75a3.75 3.75 0 0 1 7.5 0V10H17A1.75 1.75 0 0 1 18.75 11.75v6.5A1.75 1.75 0 0 1 17 20H7a1.75 1.75 0 0 1-1.75-1.75v-6.5A1.75 1.75 0 0 1 7 10h1.25Zm1.5 0h4.5V7.75a2.25 2.25 0 0 0-4.5 0V10Zm2.25 3a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5Z" />
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-sm md:text-base font-semibold text-slate-50">APIs & authentication</p>
                                    <p class="text-[12px] md:text-xs text-slate-400">REST APIs, login/registration, secure auth and integrations for your systems.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Projects -->
            <section id="projects" data-scroll-animate="fade-up" class="w-full px-4 md:px-14 lg:px-28 py-10 md:py-16 border-t border-slate-800/80 bg-slate-900/80 scroll-mt-16 md:scroll-mt-20 order-4 md:order-5">
                <div class="w-full space-y-4">
                    <div class="w-full flex flex-col items-center text-center gap-2">
                        <p class="projects-label-bar w-full px-4 py-2 rounded-full border border-fuchsia-400/70 bg-gradient-to-r from-fuchsia-700/60 via-rose-500/70 to-orange-500/70 text-[10px] md:text-xs tracking-[0.25em] uppercase text-slate-50 text-center shadow-md shadow-fuchsia-500/30">Projects</p>
                        <h2 class="hidden">Selected work</h2>
                        <p class="projects-subtitle mt-1 text-sm md:text-base text-slate-300 max-w-2xl">
                            A glimpse of the websites I have designed and built for clients.
                        </p>
                        <div class="mt-3 h-[2px] w-16 md:w-20 bg-gradient-to-r from-orange-500 via-rose-400 to-orange-300 rounded-full"></div>
                    </div>

                    <div class="grid gap-6 items-stretch justify-center w-full grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
                        @forelse(($projects ?? []) as $project)
                            <article data-project-card="true" data-scroll-animate="zoom-in-up" class="group relative overflow-hidden w-full h-full border-2 border-slate-500/90 theme-border-hover bg-slate-950 rounded-md shadow-[0_0_0_1px_rgba(15,23,42,0.7)] hover:shadow-[0_18px_45px_rgba(15,23,42,0.9),0_0_0_1px_rgba(249,115,22,0.8)] hover:-translate-y-1 transition">
                                <div class="pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-tr from-orange-500/15 via-rose-500/10 to-transparent transition-opacity"></div>

                                <div class="relative overflow-hidden bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950">
                                    <img
                                        src="{{ $project->image_path ? asset('storage/'.$project->image_path) : asset('image.png') }}"
                                        alt="{{ $project->title }} preview"
                                        class="w-full h-56 md:h-64 object-contain object-top">
                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/70 to-transparent opacity-90 group-hover:opacity-80 transition-opacity"></div>

                                    <div class="absolute inset-x-0 bottom-0 p-2.5 md:p-3 space-y-1.5">
                                        <div class="space-y-0.5">
                                            <h3 class="text-[13px] md:text-sm font-semibold text-slate-50 group-hover:text-orange-400 transition">
                                                {{ $project->title }}
                                            </h3>
                                            @if ($project->short_description)
                                                <p class="text-[11px] md:text-xs text-slate-200 leading-snug">
                                                    {{ $project->short_description }}
                                                </p>
                                            @endif
                                        </div>

                                        <div class="flex items-center justify-between pt-0.5">
                                            <div class="inline-flex items-center gap-1.5 rounded-full border border-slate-700/80 bg-slate-900/90 px-2.5 py-1 text-[10px] md:text-[11px] uppercase tracking-wide text-slate-300">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                                <span>{{ $project->live_url ? 'Live project' : 'Showcase project' }}</span>
                                            </div>

                                            @if ($project->live_url)
                                                <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-2.5 py-1 rounded-full bg-orange-500 text-slate-900 text-[10px] md:text-[11px] font-semibold hover:bg-orange-400 transition">
                                                    Live preview
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <p class="col-span-full text-center text-sm md:text-base text-slate-300">
                                Projects will appear here after you add them from the admin panel.
                            </p>
                        @endforelse
                    </div>
                </div>
            </section>

            <!-- Contact / CTA -->
            <section id="contact" data-scroll-animate="fade-up" class="w-full px-4 md:px-14 lg:px-28 py-10 md:py-12 bg-slate-900/80 border-t border-slate-800/80 scroll-mt-16 md:scroll-mt-20 order-6 md:order-6">
                <div class="w-full space-y-8">
                    <div class="w-full flex flex-col items-center text-center gap-2">
                        <p class="text-xs md:text-sm tracking-[0.25em] uppercase text-orange-300">Contact</p>
                        <h3 class="contact-heading text-xl md:text-2xl font-semibold text-slate-50">Let's build something great together</h3>
                        <p class="contact-subtitle text-sm md:text-base text-slate-300 max-w-2xl">
                            Tell me about your website, dashboard or application idea. I usually reply within 24 hours.
                        </p>
                    </div>

                    <div class="grid lg:grid-cols-[minmax(0,1.3fr)_minmax(0,0.9fr)] gap-6 items-stretch">
                        <!-- Send message form (right on desktop, bottom on mobile) -->
                        <div data-scroll-animate="zoom-in" class="rounded-2xl bg-slate-950/70 border border-slate-800 px-4 py-4 md:px-5 md:py-5 shadow-[0_14px_36px_rgba(15,23,42,0.85)] w-full h-full flex flex-col justify-center order-2 lg:order-2">
                            <form id="contact-form" class="space-y-3">
                                <div class="space-y-1.5">
                                    <label for="contact_name" class="block text-xs md:text-sm text-slate-300">Name</label>
                                    <input id="contact_name" name="Name" type="text" placeholder="Enter your name" class="w-full rounded-xl bg-slate-900/80 border border-slate-700/80 px-3 py-2.5 md:py-3 text-sm md:text-base text-slate-100 placeholder:text-slate-500 focus:outline-none focus:border-orange-400 focus:ring-2 focus:ring-rose-500/40 transition" />
                                </div>
                                <div class="space-y-1.5">
                                    <label for="contact_email" class="block text-xs md:text-sm text-slate-300">Email</label>
                                    <input id="contact_email" name="Email" type="email" placeholder="Enter your email" class="w-full rounded-xl bg-slate-900/80 border border-slate-700/80 px-3 py-2.5 md:py-3 text-sm md:text-base text-slate-100 placeholder:text-slate-500 focus:outline-none focus:border-orange-400 focus:ring-2 focus:ring-rose-500/40 transition" />
                                </div>
                                <div class="space-y-1.5">
                                    <label for="contact_message" class="block text-xs md:text-sm text-slate-300">Message</label>
                                    <textarea id="contact_message" name="Message" rows="3" placeholder="Enter message" class="w-full rounded-xl bg-slate-900/80 border border-slate-700/80 px-3 py-2.5 md:py-3 text-sm md:text-base text-slate-100 placeholder:text-slate-500 focus:outline-none focus:border-orange-400 focus:ring-2 focus:ring-rose-500/40 resize-none transition"></textarea>
                                </div>
                                <button type="submit" class="inline-flex items-center justify-center px-6 md:px-8 py-2.5 md:py-3 rounded-xl bg-gradient-to-r from-fuchsia-500 via-rose-500 to-orange-400 text-slate-50 text-sm md:text-base font-semibold shadow-lg shadow-fuchsia-500/30 hover:from-fuchsia-400 hover:via-rose-400 hover:to-orange-300 transition w-full mx-auto">
                                    Send Message
                                </button>
                            </form>
                        </div>

                        <!-- Contact options cards (left on desktop, top on mobile) -->
                        <div class="flex flex-col space-y-4 h-full order-1 lg:order-1">
                            <!-- Email card -->
                            <div data-scroll-animate="fade-right" class="relative overflow-hidden rounded-xl border border-slate-700 theme-border-hover bg-gradient-to-br from-slate-950 via-fuchsia-500/22 to-slate-900/90 p-4 md:p-5 flex flex-col gap-3 justify-center hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(15,23,42,0.9)] transition flex-1">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-orange-500 via-rose-500 to-amber-400 flex items-center justify-center text-slate-900 shadow-lg shadow-orange-500/40">
                                        <!-- Email envelope icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5">
                                            <path fill="currentColor" d="M4 6.75A2.75 2.75 0 0 1 6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75Zm2.75-.25a.75.75 0 0 0-.75.75v.262l6 3.75 6-3.75V7.25a.75.75 0 0 0-.75-.75H6.75Zm-.75 3.238v7.512c0 .414.336.75.75.75h10.5a.75.75 0 0 0 .75-.75v-7.512l-5.52 3.45a1.75 1.75 0 0 1-1.86 0l-5.52-3.45Z" />
                                        </svg>
                                    </div>
                                    <div class="space-y-0.5">
                                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Email</p>
                                        <p class="text-sm md:text-base font-semibold text-slate-50">fmoweb mail</p>
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[13px] md:text-sm text-slate-300">For any kind of website or custom software project, please reach out to me by email.</p>
                                    <a href="mailto:fmosweb@gmail.com" class="inline-flex items-center gap-2 text-orange-400 hover:text-orange-300 text-sm md:text-base">
                                        <span class="select-all">fmosweb@gmail.com</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Fiverr card -->
                            <div data-scroll-animate="fade-left" class="relative overflow-hidden rounded-xl border border-slate-700 theme-border-hover bg-gradient-to-br from-slate-950 via-teal-400/22 to-slate-900/90 p-4 md:p-5 flex flex-col gap-3 justify-center hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(15,23,42,0.9)] transition flex-1">
                                <div class="flex items-center gap-3">
                                    <!-- Fiverr-style logo box -->
                                    <div class="w-10 h-10 rounded-xl bg-[#1dbf73] flex items-center justify-center text-white font-semibold text-base">
                                        <span class="leading-none lowercase tracking-tight">fi</span>
                                    </div>
                                    <div class="space-y-0.5">
                                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Freelance</p>
                                        <p class="text-sm md:text-base font-semibold text-slate-50">fmoweb on Fiverr</p>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-[13px] md:text-sm text-slate-300">Order your website, admin panel or custom web app through my Fiverr profile.</p>
                                    <a href="https://www.fiverr.com/faysal_mahamud_?public_mode=true" target="_blank" class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-orange-500 text-slate-900 text-xs md:text-sm font-semibold shadow-md shadow-orange-500/30 hover:bg-orange-400 transition w-max">
                                        Visit Fiverr profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-800/80 bg-slate-950/80">
            <div class="w-full px-4 md:px-14 lg:px-28 py-5 md:py-6 flex flex-col sm:flex-row items-center justify-between gap-3 md:gap-4 text-[11px] md:text-xs text-slate-400">
                <div class="flex flex-col sm:flex-row items-center gap-1 sm:gap-3 text-center sm:text-left">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('fMOWEB.png') }}" alt="fmoweb logo" class="h-4 w-auto">
                        <span class="font-semibold text-slate-200">© {{ date('Y') }} Faysal Mahamud · fmoweb</span>
                    </div>
                    <span class="hidden sm:inline-block h-1 w-1 rounded-full bg-slate-600"></span>
                    <span>Software &amp; Web Developer</span>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-[11px] md:text-xs">
                    <a href="mailto:fmosweb@gmail.com" class="hover:text-orange-400 transition">Email</a>
                    <a href="https://www.fiverr.com/faysal_mahamud_?public_mode=true" target="_blank" class="hover:text-orange-400 transition">Fiverr</a>
                </div>
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function animateCounter(el, target, options) {
                if (!el) return;
                options = options || {};
                var duration = options.duration || 900;
                var suffix = options.suffix || '';
                var startTimestamp = null;
                var start = 0;

                function step(timestamp) {
                    if (!startTimestamp) startTimestamp = timestamp;
                    var progress = Math.min((timestamp - startTimestamp) / duration, 1);
                    var current = Math.floor(start + (target - start) * progress);
                    el.textContent = current + suffix;
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    }
                }

                window.requestAnimationFrame(step);
            }

            // Completed projects counter
            var cards = document.querySelectorAll('[data-project-card]');
            var countEl = document.getElementById('completed-projects-count');
            if (countEl) {
                var base = 10; // starting number shown as 10+
                var extra = Math.max(0, cards.length - 1);
                var total = base + extra;
                animateCounter(countEl, total, { suffix: '+' });
            }

            // Experience months counter (auto-increases every month)
            var experienceEl = document.getElementById('experience-months-count');
            if (experienceEl) {
                // Approximate start date for professional experience (August 2025)
                var startDate = new Date(2025, 7, 1); // year, month (0-based), day
                var now = new Date();

                var yearDiff = now.getFullYear() - startDate.getFullYear();
                var monthDiff = now.getMonth() - startDate.getMonth();
                var totalMonths = yearDiff * 12 + monthDiff + 1; // +1 to count starting month

                if (totalMonths < 5) {
                    totalMonths = 5; // never show less than 5+ as requested
                }

                animateCounter(experienceEl, totalMonths, { suffix: '+' });
            }

            // Client satisfaction counter
            var satisfactionEl = document.getElementById('client-satisfaction-count');
            if (satisfactionEl) {
                animateCounter(satisfactionEl, 100, { suffix: '%' });
            }

            // Theme switcher
            var rootBody = document.body;
            var themeButtons = document.querySelectorAll('[data-theme-toggle]');

            function applyTheme(theme) {
                rootBody.setAttribute('data-theme', theme);

                // Update active state on theme buttons
                themeButtons.forEach(function (btn) {
                    if (btn.getAttribute('data-theme-toggle') === theme) {
                        btn.classList.add('is-active-theme');
                    } else {
                        btn.classList.remove('is-active-theme');
                    }
                });

                // Play a short glow animation across the page when theme changes
                rootBody.classList.remove('theme-transitioning');
                void rootBody.offsetWidth; // force reflow to restart animation
                rootBody.classList.add('theme-transitioning');

                window.setTimeout(function () {
                    rootBody.classList.remove('theme-transitioning');
                }, 600);
            }

            var savedTheme = window.localStorage.getItem('fmoweb_theme');
            if (savedTheme === 'orange' || savedTheme === 'green' || savedTheme === 'blue' || savedTheme === 'light') {
                applyTheme(savedTheme);
            } else {
                applyTheme('blue');
            }

            themeButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var theme = btn.getAttribute('data-theme-toggle');
                    applyTheme(theme);
                    window.localStorage.setItem('fmoweb_theme', theme);
                });
            });

            // Mobile nav toggle
            var mobileNavToggle = document.querySelector('[data-mobile-nav-toggle]');
            var mobileNav = document.getElementById('mobile-nav');
            if (mobileNavToggle && mobileNav) {
                mobileNavToggle.addEventListener('click', function () {
                    var isHidden = mobileNav.classList.contains('hidden');
                    if (isHidden) {
                        mobileNav.classList.remove('hidden');
                        mobileNavToggle.setAttribute('aria-expanded', 'true');
                    } else {
                        mobileNav.classList.add('hidden');
                        mobileNavToggle.setAttribute('aria-expanded', 'false');
                    }
                });

                var mobileNavLinks = mobileNav.querySelectorAll('.mobile-nav-link[href^="#"]');
                mobileNavLinks.forEach(function (link) {
                    link.addEventListener('click', function () {
                        mobileNav.classList.add('hidden');
                        mobileNavToggle.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            // Auto-rotate theme colors every 30 seconds
            var themeOrder = ['blue', 'orange', 'green', 'light'];

            function getNextTheme(currentTheme) {
                var idx = themeOrder.indexOf(currentTheme);
                if (idx === -1) {
                    return 'blue';
                }
                return themeOrder[(idx + 1) % themeOrder.length];
            }

            var themeRotateIntervalMs = 30000; // 30 seconds
            setInterval(function () {
                var current = rootBody.getAttribute('data-theme') || 'blue';
                var next = getNextTheme(current);
                applyTheme(next);
                window.localStorage.setItem('fmoweb_theme', next);
            }, themeRotateIntervalMs);

            // Header nav scroll-spy (active link on current section)
            var navLinks = document.querySelectorAll('.header-nav-link[data-nav-target]');
            var sectionIds = ['home', 'about', 'projects', 'contact'];

            function updateActiveNav() {
                var scrollPos = window.scrollY || window.pageYOffset || 0;
                var headerOffset = 120;
                var currentId = 'home';

                sectionIds.forEach(function (id) {
                    var section = document.getElementById(id);
                    if (!section) return;

                    var top = section.offsetTop - headerOffset;
                    var height = section.offsetHeight;

                    if (scrollPos >= top && scrollPos < top + height) {
                        currentId = id;
                    }
                });

                navLinks.forEach(function (link) {
                    if (link.getAttribute('data-nav-target') === currentId) {
                        link.classList.add('is-active');
                    } else {
                        link.classList.remove('is-active');
                    }
                });
            }

            updateActiveNav();
            window.addEventListener('scroll', updateActiveNav);

            // Contact form: open email client with filled details
            var contactForm = document.getElementById('contact-form');
            if (contactForm) {
                contactForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    var nameInput = document.getElementById('contact_name');
                    var emailInput = document.getElementById('contact_email');
                    var messageInput = document.getElementById('contact_message');

                    var name = nameInput && nameInput.value ? nameInput.value.trim() : '';
                    var email = emailInput && emailInput.value ? emailInput.value.trim() : '';
                    var message = messageInput && messageInput.value ? messageInput.value.trim() : '';

                    var subject = encodeURIComponent('New message from ' + (name || 'fmoweb visitor'));
                    var bodyLines = [
                        'Name: ' + name,
                        'Email: ' + email,
                        '',
                        'Message:',
                        message
                    ];
                    var body = encodeURIComponent(bodyLines.join('\n'));

                    window.location.href = 'mailto:fmosweb@gmail.com?subject=' + subject + '&body=' + body;
                });
            }

            // Scroll animations for sections and cards
            var scrollAnimatedEls = document.querySelectorAll('[data-scroll-animate]');
            if ('IntersectionObserver' in window && scrollAnimatedEls.length > 0) {
                var scrollObserver = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                        } else {
                            entry.target.classList.remove('is-visible');
                        }
                    });
                }, { threshold: 0.15 });

                scrollAnimatedEls.forEach(function (el) {
                    scrollObserver.observe(el);
                });
            } else {
                scrollAnimatedEls.forEach(function (el) {
                    el.classList.add('is-visible');
                });
            }
        });
    </script>
</body>
</html>
