@php($demo = config('logbook.demo'))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Digital LogBook+ | Universiti Kebangsaan Malaysia</title>
    <meta name="description" content="Digital LogBook+, the weekly Final Year Project logbook for Universiti Kebangsaan Malaysia students, supervisors and the Ketua Program (KP).">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/png" href="{{ asset('images/ukm-crest.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ukm-crest.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    <style>
        :root {
            --navy: #0f2c5c;
            --navy-2: #163b78;
            --blue: #1d4f9c;
            --blue-soft: #eef4fb;
            --gold: #f5b41a;
            --gold-dark: #dc9f0b;
            --red: #c8102e;
            --green: #0f8a5f;
            --ink: #18181b;
            --muted: #52525b;
            --line: #dfe6ef;
            --page: #e9eef5;
        }
        * { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0;
            background: var(--page);
            color: var(--ink);
            font: 400 16px/1.6 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
        }
        img { display: block; max-width: 100%; height: auto; }
        a { color: inherit; }
        a:focus-visible { outline: 2px solid var(--gold); outline-offset: 3px; border-radius: 10px; }
        .wrap { width: min(1240px, 100% - 40px); margin: 0 auto; }

        /* Hero: cream page with a navy "logbook page" panel on the right */
        .shot { border-radius: 14px; overflow: hidden; background: #fff; border: 1px solid var(--line); }
        .hero { position: relative; display: flex; flex-direction: column; min-height: 100vh; min-height: 100svh; background: #f7f5ef; overflow: hidden; }
        .ribbon { display: flex; height: 5px; }
        .ribbon span { flex: 1; }
        .ribbon span:nth-child(1) { background: var(--red); }
        .ribbon span:nth-child(2) { background: var(--gold); }
        .ribbon span:nth-child(3) { background: var(--blue); }

        .top { position: relative; z-index: 2; }
        .top .wrap { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 0; }
        .brand { display: flex; align-items: center; gap: 12px; color: var(--navy); text-decoration: none; }
        .brand img { width: 48px; height: 48px; padding: 5px; border: 1px solid #e6e1d3; border-radius: 12px; background: #fff; object-fit: contain; }
        .brand strong { display: block; font-size: 17px; line-height: 1.2; }
        .brand strong span { color: var(--gold-dark); }
        .brand small { display: block; color: var(--muted); font-size: 13px; }
        .top-note { display: flex; align-items: center; gap: 8px; color: var(--muted); font-size: 13px; }
        .top-note b { color: var(--navy); font-weight: 600; }

        .hero-body { position: relative; z-index: 1; flex: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 56px; align-items: center; padding: 20px 0 48px; }
        h1 { margin: 0; color: var(--navy); font-size: clamp(34px, 3.9vw, 54px); line-height: 1.06; letter-spacing: -0.03em; }
        h1 .sign { position: relative; display: inline-block; white-space: nowrap; }
        h1 .sign svg { position: absolute; left: -4%; bottom: -0.22em; width: 108%; height: 0.42em; overflow: visible; }
        h1 .sign path { fill: none; stroke: var(--gold); stroke-width: 5; stroke-linecap: round; stroke-linejoin: round; }
        .lead { margin: 22px 0 0; max-width: 31em; color: #44474f; font-size: 18px; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 30px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 52px; padding: 0 28px;
            border-radius: 14px; font-weight: 700; font-size: 16px; text-decoration: none; transition: background-color 0.15s, border-color 0.15s, color 0.15s;
        }
        button.btn { border: 0; cursor: pointer; font-family: inherit; }
        .actions form { display: contents; }
        .btn-main { background: var(--navy); color: #fff; box-shadow: 0 14px 28px -14px rgba(15, 44, 92, 0.7); }
        .btn-main:hover { background: var(--blue); }
        .btn-main svg { color: var(--gold); }
        .btn-line { border: 1.5px solid #cfd6e2; color: var(--navy); background: #fff; }
        .btn-line:hover { border-color: var(--navy); }
        .btn svg { width: 18px; height: 18px; }

        .facts { display: grid; grid-template-columns: repeat(3, auto); justify-content: start; gap: 0; margin: 34px 0 0; padding: 0; list-style: none; }
        .facts li { padding: 0 22px; border-left: 1px solid #e0dccf; }
        .facts li:first-child { padding-left: 0; border-left: 0; }
        .facts b { display: block; color: var(--navy); font-size: 26px; line-height: 1.1; letter-spacing: -0.02em; }
        .facts span { display: block; color: var(--muted); font-size: 13px; }

        /* The panel looks like a ruled logbook page: faint lines and a red margin */
        .page-panel {
            position: relative; display: grid; place-items: center; padding: 76px 36px 76px 64px;
            border-radius: 28px; background-color: var(--navy);
            background-image: linear-gradient(90deg, transparent 38px, rgba(200, 16, 46, 0.55) 38px, rgba(200, 16, 46, 0.55) 40px, transparent 40px),
                repeating-linear-gradient(180deg, transparent 0 31px, rgba(255, 255, 255, 0.07) 31px 32px);
        }
        .page-panel .shot { width: 100%; border-radius: 14px; overflow: hidden; background: #fff; box-shadow: 0 34px 60px -26px rgba(0, 0, 0, 0.7); transform: rotate(-1.5deg); }
        .chip {
            position: absolute; display: flex; align-items: center; gap: 10px; padding: 10px 14px 10px 10px; border-radius: 14px;
            background: #fff; color: var(--ink); box-shadow: 0 18px 36px -16px rgba(0, 0, 0, 0.55); font-size: 13px; line-height: 1.35;
        }
        .chip i { display: grid; place-items: center; flex: none; width: 36px; height: 36px; border-radius: 10px; }
        .chip i svg { width: 18px; height: 18px; }
        .chip b { display: block; font-size: 14px; }
        .chip span span { color: var(--muted); }
        .chip-ok { top: 22px; left: -26px; }
        .chip-ok i { background: #dcf3ea; color: var(--green); }
        .chip-sign { right: -18px; bottom: 26px; flex-direction: column; align-items: flex-start; gap: 2px; padding: 12px 16px; }
        .chip-sign svg { width: 150px; height: 40px; }
        .chip-sign svg path { fill: none; stroke: var(--navy); stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
        .chip-sign small { padding-top: 4px; border-top: 1px dashed #cfd6e2; color: var(--muted); font-size: 12px; }
        .weeks { position: absolute; top: 24px; right: 24px; display: grid; grid-template-columns: repeat(7, 14px); gap: 4px; padding: 10px; border-radius: 12px; background: rgba(255, 255, 255, 0.1); }
        .weeks span { width: 14px; height: 14px; border-radius: 4px; background: rgba(255, 255, 255, 0.18); }
        .weeks .ok { background: #22c38e; }
        .weeks .wait { background: var(--gold); }
        .weeks .fix { background: #f97316; }
        .weeks .now { background: transparent; box-shadow: inset 0 0 0 1.5px var(--gold); }

        @media (max-width: 1020px) {
            .hero-body { grid-template-columns: 1fr; gap: 40px; }
            .page-panel { padding: 64px 20px 72px 52px; }
            .chip-ok { left: 10px; top: 10px; }
            .chip-sign { right: 10px; bottom: 10px; }
        }
        @media (max-width: 640px) {
            .top-note { display: none; }
            .hero-body { padding: 8px 0 32px; }
            .lead { font-size: 16px; }
            .btn { flex: 1 1 auto; }
            .facts li { padding: 0 12px; }
            .facts b { font-size: 21px; }
            .page-panel { padding: 64px 14px 70px 46px; border-radius: 20px; }
            .weeks { display: none; }
            .chip-sign svg { width: 110px; height: 30px; }
        }

        .hero-foot { position: relative; z-index: 1; border-top: 1px solid #e6e1d3; background: rgba(255, 255, 255, 0.6); }
        .hero-foot ul { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); margin: 0 auto; padding: 0; list-style: none; }
        .hero-foot li { display: flex; align-items: center; gap: 12px; padding: 16px 20px; border-left: 1px solid #e6e1d3; }
        .hero-foot li:first-child { padding-left: 0; border-left: 0; }
        .hero-foot i { display: grid; place-items: center; flex: none; width: 38px; height: 38px; border-radius: 11px; color: #fff; }
        .hero-foot i svg { width: 19px; height: 19px; }
        .hero-foot b { display: block; color: var(--navy); font-size: 15px; line-height: 1.25; }
        .hero-foot span { display: block; color: var(--muted); font-size: 13px; line-height: 1.4; }
        @media (max-width: 820px) {
            .hero-foot ul { grid-template-columns: 1fr; }
            .hero-foot li { padding: 12px 0; border-left: 0; border-top: 1px solid #e6e1d3; }
            .hero-foot li:first-child { border-top: 0; }
        }

        @media (min-width: 1600px) and (min-height: 820px) {
            .hero .wrap { width: min(1440px, 100% - 80px); }
            h1 { font-size: 64px; }
            .lead { font-size: 20px; }
            .btn { min-height: 56px; padding: 0 32px; font-size: 17px; }
            .facts b { font-size: 30px; }
            .page-panel { padding: 88px 44px 88px 72px; }
        }
        @media (max-height: 760px) and (min-width: 1021px) {
            .hero-foot { display: none; }
        }

        /* Sections */
        section { padding: 56px 0 0; }
        .head { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 10px 24px; margin-bottom: 18px; }
        h2 { margin: 0; font-size: clamp(24px, 2.6vw, 32px); line-height: 1.15; letter-spacing: -0.02em; }
        .head p { margin: 0; max-width: 36em; color: var(--muted); }

        /* Accounts */
        .roles { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .role { overflow: hidden; border-radius: 16px; background: #fff; border: 1px solid var(--line); }
        .role-top { display: flex; align-items: center; gap: 12px; padding: 18px 18px 0; }
        .role-top i { display: grid; place-items: center; flex: none; width: 42px; height: 42px; border-radius: 12px; color: #fff; }
        .role-top i svg { width: 22px; height: 22px; }
        .role h3 { margin: 0; font-size: 18px; line-height: 1.2; }
        .role-top small { display: block; color: var(--muted); font-size: 13px; }
        .role ul { margin: 12px 0 0; padding: 0 18px 16px; list-style: none; color: var(--muted); font-size: 14px; }
        .role li { display: flex; gap: 8px; padding: 3px 0; }
        .role li::before { content: ''; flex: none; width: 6px; height: 6px; margin-top: 9px; border-radius: 50%; background: currentColor; opacity: 0.5; }
        .role-shot { height: 190px; overflow: hidden; margin: 0 18px; border: 1px solid var(--line); border-bottom: 0; border-radius: 10px 10px 0 0; }
        .role-shot img { width: 165%; max-width: none; }
        .role.student i { background: var(--blue); }
        .role.student .role-shot { background: var(--blue-soft); }
        .role.supervisor i { background: var(--gold); color: #1c1503; }
        .role.coordinator i { background: var(--red); }
        .role.student { border-top: 4px solid var(--blue); }
        .role.supervisor { border-top: 4px solid var(--gold); }
        .role.coordinator { border-top: 4px solid var(--red); }

        /* One week, start to finish */
        .flow { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 28px; align-items: center; padding: 24px; border-radius: 18px; background: #fff; border: 1px solid var(--line); }
        .flow .shot { border-color: var(--line); box-shadow: 0 20px 40px -26px rgba(15, 44, 92, 0.45); }
        .steps { margin: 0; padding: 0; list-style: none; counter-reset: step; }
        .steps li { position: relative; display: grid; grid-template-columns: 40px 1fr; gap: 14px; padding: 0 0 18px; }
        .steps li:not(:last-child)::after { content: ''; position: absolute; left: 19px; top: 42px; bottom: 2px; width: 2px; background: var(--line); }
        .steps i { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 12px; font-style: normal; font-weight: 700; }
        .steps li:nth-child(1) i { background: #e3edfa; color: var(--blue); }
        .steps li:nth-child(2) i { background: #fdf1d6; color: #8a5b00; }
        .steps li:nth-child(3) i { background: #fde4e8; color: var(--red); }
        .steps li:nth-child(4) i { background: #dcf3ea; color: var(--green); }
        .steps b { display: block; font-size: 16px; }
        .steps span { display: block; color: var(--muted); font-size: 14px; }

        /* Features: one sheet, thin dividers */
        .features { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); border-radius: 18px; overflow: hidden; background: #fff; border: 1px solid var(--line); }
        .feature { display: flex; gap: 14px; padding: 20px 20px 18px; border-top: 1px solid var(--line); border-left: 1px solid var(--line); }
        .feature:nth-child(-n+3) { border-top: 0; }
        .feature:nth-child(3n+1) { border-left: 0; }
        .feature i { display: grid; place-items: center; flex: none; width: 40px; height: 40px; border-radius: 12px; background: var(--blue-soft); color: var(--blue); }
        .feature i svg { width: 20px; height: 20px; }
        .feature b { display: block; font-size: 16px; }
        .feature span { display: block; margin-top: 2px; color: var(--muted); font-size: 14px; }

        footer { margin-top: 56px; background: var(--navy); color: #c9d6ea; font-size: 13px; }
        footer .wrap { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 20px; padding: 18px 0; }
        footer .who { display: flex; align-items: center; gap: 10px; }
        footer img { width: 28px; height: 28px; padding: 3px; border-radius: 8px; background: #fff; }
        footer a { color: #fff; }

        /* Scroll motion: replays each time a block comes back into view */
        .js [data-in] { opacity: 0; transform: translateY(18px); transition: opacity 0.45s ease, transform 0.45s ease; transition-delay: var(--d, 0s); }
        .js [data-in].is-in { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            .js [data-in] { opacity: 1; transform: none; transition: none; }
        }

        @media (max-width: 1020px) {
            .flow { grid-template-columns: 1fr; }
            .roles { grid-template-columns: 1fr; }
            .role-shot { height: 220px; }
            .features { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .feature:nth-child(-n+3) { border-top: 1px solid var(--line); }
            .feature:nth-child(-n+2) { border-top: 0; }
            .feature:nth-child(3n+1) { border-left: 1px solid var(--line); }
            .feature:nth-child(2n+1) { border-left: 0; }
        }
        @media (max-width: 640px) {
            section { padding-top: 40px; }
            .flow { padding: 16px; }
            .features { grid-template-columns: 1fr; }
            .feature:nth-child(n) { border-left: 0; border-top: 1px solid var(--line); }
            .feature:first-child { border-top: 0; }
        }
    </style>
</head>
<body>
    <div class="hero">
        <div class="ribbon" aria-hidden="true"><span></span><span></span><span></span></div>

        <header class="top">
            <div class="wrap">
                <a class="brand" href="{{ route('home') }}">
                    <img src="{{ asset('images/ukm-crest.png') }}" alt="Universiti Kebangsaan Malaysia crest" width="48" height="48">
                    <span>
                        <strong>Digital LogBook<span>+</span></strong>
                        <small>Universiti Kebangsaan Malaysia</small>
                    </span>
                </a>
                <span class="top-note">Final Year Project @if ($semester)<b>{{ $semester->name }}</b>@endif</span>
            </div>
        </header>

        <div class="wrap hero-body">
            <div data-in>
                <h1>Every FYP week, written, <span class="sign">signed<svg viewBox="0 0 200 20" preserveAspectRatio="none" aria-hidden="true"><path d="M3 14c30-9 62-11 96-7s68 6 98-4"/></svg></span> and approved in one place.</h1>
                <p class="lead">Students fill in the weekly logbook and sign it. Supervisors approve and sign, or send it back with a comment. The Ketua Program (KP) sees every student's progress.</p>
                <div class="actions">
                    @if ($demo)
                        <form method="POST" action="{{ route('demo.enter', 'student') }}" data-demo-enter="student">
                            @csrf
                            <button type="submit" class="btn btn-main">
                                View demo
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </button>
                        </form>
                        <a class="btn btn-line" href="{{ route('login') }}">Log in</a>
                    @else
                        <a class="btn btn-main" href="{{ route('login') }}">
                            Log in
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    @endif
                </div>
                <ul class="facts">
                    <li><b>14</b><span>weeks a semester</span></li>
                    <li><b>2</b><span>signatures an entry</span></li>
                    <li><b>3</b><span>accounts</span></li>
                </ul>
            </div>

            <div class="page-panel" data-in style="--d: 0.1s">
                <div class="weeks" aria-hidden="true">
                    <span class="ok"></span><span class="ok"></span><span class="wait"></span><span class="ok"></span><span class="fix"></span><span class="now"></span><span></span>
                    <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                </div>
                <div class="shot">
                    <img src="{{ asset('images/landing/entry.png') }}" alt="A week 4 logbook entry, approved and signed by the student and the supervisor" width="1440" height="900">
                </div>
                <div class="chip chip-ok">
                    <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></i>
                    <span><b>Week 4 approved</b><span>28 Nov 2026, 9:40 am</span></span>
                </div>
                <div class="chip chip-sign">
                    <svg viewBox="0 0 150 40" aria-hidden="true"><path d="M4 30c6-14 10-22 13-20s-3 20 2 19 8-24 12-22-1 21 4 20 7-16 11-15 1 13 6 12 6-10 10-9 2 8 7 7 8-6 12-5M60 34c25-3 55-4 86-3"/></svg>
                    <small>Signed by Dr. Aisyah Rahman</small>
                </div>
            </div>
        </div>
        <div class="hero-foot">
            <ul class="wrap">
                <li><i style="background: var(--blue)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg></i><div><b>Student</b><span>Writes and signs the logbook each week</span></div></li>
                <li><i style="background: var(--gold); color: #1c1503"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg></i><div><b>Supervisor</b><span>Approves and signs, or sends it back</span></div></li>
                <li><i style="background: var(--red)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 15v2M11 11v6M15 7v10M19 12v5"/></svg></i><div><b>Ketua Program (KP)</b><span>Follows every student in the programme</span></div></li>
            </ul>
        </div>
    </div>

    <main class="wrap">
        <section aria-labelledby="roles-title">
            <div class="head" data-in>
                <h2 id="roles-title">Three accounts, one logbook</h2>
                <p>Each person signs in to the view they need.@if ($demo) The demo bar at the bottom of every page switches between them.@endif</p>
            </div>
            <div class="roles">
                <article class="role student" data-in>
                    <div class="role-top">
                        <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg></i>
                        <div><h3>Student</h3><small>Writes and signs each week</small></div>
                    </div>
                    <ul>
                        <li>Weekly entry with meeting details and files</li>
                        <li>Due dates, late tags and overdue weeks</li>
                        <li>Printable full logbook for submission</li>
                    </ul>
                    <div class="role-shot"><img src="{{ asset('images/landing/student.png') }}" alt="Student dashboard" loading="lazy" width="1440" height="900"></div>
                </article>
                <article class="role supervisor" data-in style="--d: 0.08s">
                    <div class="role-top">
                        <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg></i>
                        <div><h3>Supervisor</h3><small>Reviews, signs or sends back</small></div>
                    </div>
                    <ul>
                        <li>Review queue of entries waiting for a signature</li>
                        <li>Students falling behind, with missing weeks</li>
                        <li>Progress report for each student</li>
                    </ul>
                    <div class="role-shot"><img src="{{ asset('images/landing/supervisor.png') }}" alt="Supervisor dashboard" loading="lazy" width="1440" height="900"></div>
                </article>
                <article class="role coordinator" data-in style="--d: 0.16s">
                    <div class="role-top">
                        <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 15v2M11 11v6M15 7v10M19 12v5"/></svg></i>
                        <div><h3>Ketua Program (KP)</h3><small>Runs the semester</small></div>
                    </div>
                    <ul>
                        <li>All accounts, with CSV import</li>
                        <li>Semesters, weeks and deadlines</li>
                        <li>Programme-wide reports and Excel export</li>
                    </ul>
                    <div class="role-shot"><img src="{{ asset('images/landing/kp.png') }}" alt="Ketua Program dashboard" loading="lazy" width="1440" height="900"></div>
                </article>
            </div>
        </section>

        <section aria-labelledby="flow-title">
            <div class="flow">
                <div class="shot" data-in>
                    <img src="{{ asset('images/landing/review.png') }}" alt="A supervisor reviewing a pending week 5 entry, with the comment box and signature pad" loading="lazy" width="1440" height="900">
                </div>
                <div data-in style="--d: 0.08s">
                    <h2 id="flow-title">One entry, start to finish</h2>
                    <p style="margin: 8px 0 20px; color: var(--muted);">The picture shows the supervisor's review screen for a week waiting to be signed.</p>
                    <ol class="steps">
                        <li><i>1</i><div><b>Student writes the week</b><span>Progress, current status, problems and next week's task, with the meeting date and place.</span></div></li>
                        <li><i>2</i><div><b>Student signs and submits</b><span>Signed on the signature pad and sent to the supervisor.</span></div></li>
                        <li><i>3</i><div><b>Supervisor reviews</b><span>Approves and signs, or sends it back with a comment to fix.</span></div></li>
                        <li><i>4</i><div><b>Approved and locked</b><span>Both signatures are kept, with every change in the entry's history.</span></div></li>
                    </ol>
                </div>
            </div>
        </section>

        <section aria-labelledby="features-title">
            <div class="head" data-in>
                <h2 id="features-title">What else it handles</h2>
                <p>The parts of the FYP logbook that used to be done on paper.</p>
            </div>
            <div class="features" data-in>
                <div class="feature"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></i><div><b>Weekly deadlines</b><span>Each week has a due date. Late entries are tagged and missing weeks show as overdue.</span></div></div>
                <div class="feature"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 15-6.5-6.5a2.1 2.1 0 0 0-3 3L18 18a1.4 1.4 0 0 1-2 2l-7-7a3.5 3.5 0 0 1 5-5l6 6"/></svg></i><div><b>Evidence files</b><span>Attach documents and images to each week as proof of work.</span></div></div>
                <div class="feature"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></i><div><b>Full history</b><span>Every edit, send-back and approval is kept with the old and new text.</span></div></div>
                <div class="feature"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/></svg></i><div><b>Notifications</b><span>In-app and email notices, a reminder on each due date and a Monday summary for supervisors.</span></div></div>
                <div class="feature"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V3h12v6"/><rect x="3" y="9" width="18" height="8" rx="2"/><path d="M6 14h12v7H6z"/></svg></i><div><b>Printable logbook</b><span>The full semester in the faculty layout, ready to print or save as PDF.</span></div></div>
                <div class="feature"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></i><div><b>Role-based access</b><span>Students see only their own logbook. Supervisors see only their own students.</span></div></div>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap">
            <span class="who"><img src="{{ asset('images/ukm-crest.png') }}" alt="" width="28" height="28">Digital LogBook+, Final Year Project, Universiti Kebangsaan Malaysia</span>
            <span>Built with Laravel 12, Blade and Tailwind CSS 4. <a href="https://github.com/Mierul01/LogBookDigital-">Source code on GitHub</a></span>
        </div>
    </footer>

    <script>
        (function () {
            var items = document.querySelectorAll('[data-in]');
            if (!('IntersectionObserver' in window)) return;
            document.documentElement.classList.add('js');
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) { e.target.classList.toggle('is-in', e.isIntersecting); });
            }, { threshold: 0.12 });
            items.forEach(function (el) { io.observe(el); });
        })();
    </script>
</body>
</html>
