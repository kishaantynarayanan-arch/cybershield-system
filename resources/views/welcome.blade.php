<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberShield — AI-Powered Confidential File Protection</title>
    <meta name="description" content="CyberShield scans, classifies, encrypts, and controls access to organizational files using malware detection, AI analysis, and AES-256-GCM encryption.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-void: #050B18;
            --bg-base: #081225;
            --bg-panel: #0D1930;
            --bg-panel-raised: #111F3A;
            --line: rgba(148, 176, 219, 0.14);
            --line-strong: rgba(148, 176, 219, 0.28);
            --blue-primary: #3B82F6;
            --blue-bright: #60A5FA;
            --blue-deep: #2563EB;
            --blue-glow: rgba(59, 130, 246, 0.25);
            --blue-dim: rgba(59, 130, 246, 0.12);
            --amber: #E8A93A;
            --danger: #EF4D4D;
            --text-primary: #F5F9FF;
            --text-secondary: #B8C7DC;
            --text-muted: #71819A;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            background: var(--bg-base);
            color: var(--text-primary);
            font-family: 'Inter', -apple-system, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .brand-mark { font-family: 'Space Grotesk', 'Inter', sans-serif; }
        .mono { font-family: 'JetBrains Mono', monospace; }
        a { text-decoration: none; }
        ::selection { background: var(--blue-dim); color: var(--text-primary); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
        }

        /* ================= BACKGROUND ================= */
        .grid-field {
            position: fixed; inset: 0; z-index: 0;
            background-image:
                linear-gradient(rgba(96,165,250,0.055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(96,165,250,0.055) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(ellipse 85% 65% at 50% 0%, black 0%, transparent 72%);
            pointer-events: none;
        }
        .glow-field {
            position: fixed; top: -18%; left: 50%; transform: translateX(-50%);
            width: 1300px; height: 850px;
            background: radial-gradient(circle, rgba(59,130,246,0.16) 0%, transparent 62%);
            z-index: 0; pointer-events: none;
        }
        .glow-field-2 {
            position: fixed; bottom: -10%; right: -10%;
            width: 700px; height: 700px;
            background: radial-gradient(circle, rgba(37,99,235,0.10) 0%, transparent 65%);
            z-index: 0; pointer-events: none;
        }
        #particle-field {
            position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden;
        }
        .particle {
            position: absolute;
            width: 3px; height: 3px;
            background: var(--blue-bright);
            border-radius: 50%;
            opacity: 0.35;
            box-shadow: 0 0 6px var(--blue-bright);
            animation: drift linear infinite;
        }
        @keyframes drift {
            0% { transform: translateY(0) translateX(0); opacity: 0; }
            10% { opacity: 0.5; }
            90% { opacity: 0.5; }
            100% { transform: translateY(-120vh) translateX(30px); opacity: 0; }
        }

        /* ================= NAVBAR ================= */
        .navbar-cs {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            padding: 20px 0;
            background: rgba(5, 11, 24, 0.35);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid transparent;
            transition: background 0.35s ease, border-color 0.35s ease, padding 0.35s ease;
        }
        .navbar-cs.scrolled {
            background: rgba(5, 11, 24, 0.88);
            border-bottom-color: var(--line);
            padding: 13px 0;
            box-shadow: 0 8px 32px -16px rgba(0,0,0,0.5);
        }

        .brand-mark {
            font-weight: 700; font-size: 1.26rem; color: var(--text-primary);
            display: flex; align-items: center; gap: 10px; letter-spacing: -0.01em;
        }
        .brand-mark .shield-wrap { position: relative; display: flex; }
        .brand-mark .shield-wrap svg { filter: drop-shadow(0 0 6px rgba(59,130,246,0.55)); }

        .nav-link-cs {
            color: var(--text-secondary); font-size: 0.94rem; font-weight: 500;
            padding: 8px 4px; margin: 0 14px; position: relative; transition: color 0.2s ease;
        }
        .nav-link-cs:hover { color: var(--text-primary); }
        .nav-link-cs::after {
            content: ''; position: absolute; bottom: 0; left: 4px; right: 4px; height: 2px;
            background: linear-gradient(90deg, var(--blue-primary), var(--blue-bright));
            border-radius: 2px; box-shadow: 0 0 8px var(--blue-glow);
            transform: scaleX(0); transform-origin: left; transition: transform 0.25s ease;
        }
        .nav-link-cs:hover::after { transform: scaleX(1); }

        .btn-outline-cs {
            border: 1px solid var(--line-strong); color: var(--text-primary);
            padding: 8px 20px; border-radius: 8px; font-size: 0.92rem; font-weight: 500;
            transition: border-color 0.2s ease, background 0.2s ease;
        }
        .btn-outline-cs:hover { border-color: var(--blue-bright); background: var(--blue-dim); color: var(--text-primary); }

        .btn-solid-cs {
            background: linear-gradient(135deg, var(--blue-primary), var(--blue-deep));
            color: #fff; padding: 9px 22px; border-radius: 8px; font-size: 0.92rem; font-weight: 600;
            border: 1px solid var(--blue-primary);
            box-shadow: 0 0 0 0 var(--blue-glow);
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }
        .btn-solid-cs:hover { color: #fff; box-shadow: 0 0 0 5px var(--blue-dim), 0 8px 24px -8px rgba(59,130,246,0.55); transform: translateY(-1px); }

        /* ================= HERO ================= */
        .hero { position: relative; z-index: 1; padding: 176px 0 90px; min-height: 94vh; display: flex; align-items: center; }

        .eyebrow-tag {
            display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px;
            border: 1px solid var(--line-strong); border-radius: 100px;
            font-size: 0.78rem; font-weight: 600; letter-spacing: 0.04em;
            color: var(--blue-bright); margin-bottom: 28px;
            background: var(--blue-dim);
        }
        .eyebrow-tag .dot {
            width: 6px; height: 6px; border-radius: 50%; background: var(--blue-bright);
            box-shadow: 0 0 10px var(--blue-bright);
            animation: pulse-dot 1.8s ease-in-out infinite;
        }
        @keyframes pulse-dot { 0%,100% { opacity: 1; } 50% { opacity: 0.35; } }

        .hero h1 {
            font-size: clamp(2.3rem, 4vw, 3.5rem); font-weight: 700; line-height: 1.14;
            letter-spacing: -0.015em; color: var(--text-primary); margin-bottom: 22px;
        }
        .grad-text {
            background: linear-gradient(100deg, var(--blue-bright), var(--blue-primary) 55%, #93C5FD);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }

        .hero .lede { font-size: 1.1rem; color: var(--text-secondary); max-width: 510px; margin-bottom: 30px; }

        .hero-actions { display: flex; gap: 14px; margin-bottom: 26px; flex-wrap: wrap; }

        .btn-primary-cs {
            background: linear-gradient(135deg, var(--blue-primary), var(--blue-deep));
            color: #fff; padding: 13px 28px; border-radius: 9px; font-weight: 600; font-size: 0.98rem;
            border: 1px solid var(--blue-primary);
            box-shadow: 0 0 0 0 var(--blue-glow), 0 10px 28px -12px rgba(37,99,235,0.6);
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }
        .btn-primary-cs:hover { color: #fff; box-shadow: 0 0 0 6px var(--blue-dim), 0 12px 32px -10px rgba(37,99,235,0.7); transform: translateY(-1px); }
        .btn-secondary-cs {
            background: transparent; color: var(--text-primary); padding: 13px 28px; border-radius: 9px;
            font-weight: 600; font-size: 0.98rem; border: 1px solid var(--line-strong);
            transition: border-color 0.2s ease, background 0.2s ease;
        }
        .btn-secondary-cs:hover { border-color: var(--blue-bright); background: var(--bg-panel-raised); color: var(--text-primary); }

        /* Typewriter status line */
        .status-terminal {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 12px 18px; border-radius: 9px;
            border: 1px solid var(--line-strong);
            background: rgba(13, 25, 48, 0.55);
            box-shadow: inset 0 0 0 1px rgba(59,130,246,0.06), 0 0 24px -12px rgba(59,130,246,0.35);
            max-width: 100%;
        }
        .status-terminal .status-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--blue-bright); box-shadow: 0 0 8px var(--blue-bright); flex-shrink: 0; }
        .status-terminal .type-text {
            font-family: 'JetBrains Mono', monospace; font-size: 0.86rem; color: var(--blue-bright);
            white-space: nowrap; overflow: hidden;
        }
        .status-terminal .cursor { display: inline-block; width: 8px; height: 1em; background: var(--blue-bright); margin-left: 2px; vertical-align: middle; animation: blink-cursor 0.9s step-end infinite; box-shadow: 0 0 6px var(--blue-bright); }
        @keyframes blink-cursor { 0%,100% { opacity: 1; } 50% { opacity: 0; } }

        /* Hero visual */
        .security-viz {
            position: relative;
            background: linear-gradient(165deg, var(--bg-panel) 0%, var(--bg-base) 100%);
            border: 1px solid var(--line); border-radius: 22px; padding: 46px 34px;
            overflow: hidden; min-height: 460px;
            display: flex; align-items: center; justify-content: center;
        }
        .security-viz::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(circle at 50% 40%, rgba(59,130,246,0.14), transparent 65%);
            pointer-events: none;
        }
        .viz-rings { position: relative; width: 100%; max-width: 320px; aspect-ratio: 1; margin: 0 auto; }
        .viz-ring {
            position: absolute; inset: 0; border-radius: 50%;
            border: 1px solid rgba(96,165,250,0.18);
        }
        .viz-ring.r2 { inset: 14%; border-color: rgba(96,165,250,0.24); animation: spin-slow 26s linear infinite; }
        .viz-ring.r3 { inset: 28%; border-color: rgba(96,165,250,0.32); animation: spin-slow-rev 20s linear infinite; }
        @keyframes spin-slow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes spin-slow-rev { from { transform: rotate(360deg); } to { transform: rotate(0deg); } }

        .viz-node {
            position: absolute; width: 9px; height: 9px; border-radius: 50%;
            background: var(--blue-bright); box-shadow: 0 0 10px var(--blue-bright);
        }
        .viz-node.n1 { top: 4%; left: 50%; }
        .viz-node.n2 { top: 50%; right: 2%; }
        .viz-node.n3 { bottom: 4%; left: 50%; }
        .viz-node.n4 { top: 50%; left: 2%; }

        .viz-shield {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            display: flex; align-items: center; justify-content: center;
            filter: drop-shadow(0 0 22px rgba(59,130,246,0.65));
            animation: shield-pulse 3.2s ease-in-out infinite;
        }
        @keyframes shield-pulse {
            0%, 100% { filter: drop-shadow(0 0 18px rgba(59,130,246,0.55)); }
            50% { filter: drop-shadow(0 0 30px rgba(59,130,246,0.85)); }
        }
        .viz-scanline {
            position: absolute; left: 18%; right: 18%; height: 2px;
            background: linear-gradient(90deg, transparent, var(--blue-bright), transparent);
            top: 20%;
            animation: scan-move 2.6s ease-in-out infinite;
            box-shadow: 0 0 10px var(--blue-bright);
        }
        @keyframes scan-move { 0%, 100% { top: 18%; opacity: 0; } 10% { opacity: 1; } 50% { top: 80%; opacity: 1; } 90% { opacity: 0; } }

        .viz-label {
            position: absolute; font-family: 'JetBrains Mono', monospace; font-size: 0.66rem;
            letter-spacing: 0.03em; color: var(--text-muted);
            display: flex; align-items: center; gap: 5px;
            background: rgba(13,25,48,0.7); border: 1px solid var(--line); padding: 4px 9px; border-radius: 6px;
            white-space: nowrap;
        }
        .viz-label .ld { width: 5px; height: 5px; border-radius: 50%; background: var(--blue-bright); box-shadow: 0 0 6px var(--blue-bright); }
        .viz-label.l1 { top: 6%; left: -6%; }
        .viz-label.l2 { top: 6%; right: -10%; }
        .viz-label.l3 { bottom: 6%; left: -8%; }
        .viz-label.l4 { bottom: 6%; right: -12%; }

        @media (max-width: 991px) {
            .viz-label { position: static; margin: 4px; display: inline-flex; }
            .viz-labels-mobile { display: flex; flex-wrap: wrap; justify-content: center; margin-top: 24px; }
        }
        @media (min-width: 992px) { .viz-labels-mobile { display: none; } }

        /* ================= SECTION SHELL ================= */
        section { position: relative; z-index: 1; }
        .section-pad { padding: 108px 0; }
        .section-head { max-width: 640px; margin-bottom: 64px; }
        .section-head h2 { font-size: clamp(1.7rem, 2.6vw, 2.3rem); font-weight: 700; letter-spacing: -0.01em; color: var(--text-primary); margin-bottom: 14px; }
        .section-head p { color: var(--text-secondary); font-size: 1.02rem; }
        .divider-line { border-top: 1px solid var(--line); }

        /* ================= HERO PIPELINE (mini, inside hero card optional) ================= */
        .mini-pipeline { margin-top: 30px; padding-top: 26px; border-top: 1px solid var(--line); position: relative; z-index: 1; }
        .mini-pipeline .mp-row { display: flex; align-items: center; justify-content: space-between; }
        .mini-pipeline .mp-label { font-size: 0.72rem; color: var(--text-muted); }
        .mini-pipeline .mp-value { font-size: 0.84rem; color: var(--blue-bright); font-weight: 600; display: flex; align-items: center; gap: 7px; }

        /* ================= FULL PIPELINE SECTION ================= */
        .pipeline-strip {
            display: grid; grid-template-columns: repeat(6, 1fr); gap: 0;
            border: 1px solid var(--line); border-radius: 16px; overflow: hidden;
            background: var(--line);
        }
        .pl-step {
            background: var(--bg-panel); padding: 30px 20px; text-align: center; position: relative;
            display: flex; flex-direction: column; align-items: center; gap: 12px;
        }
        .pl-icon {
            width: 52px; height: 52px; border-radius: 14px; background: var(--bg-panel-raised);
            border: 1px solid var(--line-strong); display: flex; align-items: center; justify-content: center;
            color: var(--blue-bright); box-shadow: 0 0 0 0 var(--blue-glow);
            transition: box-shadow 0.3s ease;
        }
        .pl-step:hover .pl-icon { box-shadow: 0 0 0 6px var(--blue-dim); }
        .pl-step h4 { font-size: 0.86rem; font-weight: 600; color: var(--text-primary); margin: 0; }
        .pl-step p { font-size: 0.74rem; color: var(--text-muted); margin: 0; line-height: 1.4; }
        .pl-step:not(:last-child)::after {
            content: ''; position: absolute; top: 46px; right: -1px; width: 14px; height: 14px;
            background: var(--bg-panel); border-right: 1px solid var(--line-strong); border-top: 1px solid var(--line-strong);
            transform: translate(50%, -50%) rotate(45deg); z-index: 2;
        }
        .pl-flow-line {
            position: absolute; top: 46px; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, var(--blue-primary), transparent);
            opacity: 0.5;
        }
        @media (max-width: 991px) {
            .pipeline-strip { grid-template-columns: repeat(3, 1fr); }
            .pl-step:nth-child(3n)::after { display: none; }
        }
        @media (max-width: 575px) {
            .pipeline-strip { grid-template-columns: repeat(2, 1fr); }
            .pl-step:nth-child(2n)::after { display: none; }
        }

        /* ---------- How it works: workflow timeline ---------- */
        .workflow-rail { position: relative; padding-left: 0; }
        .workflow-step { display: grid; grid-template-columns: 64px 1fr; gap: 24px; position: relative; padding-bottom: 46px; }
        .workflow-step:last-child { padding-bottom: 0; }
        .workflow-marker { position: relative; display: flex; justify-content: center; }
        .workflow-marker .node {
            width: 46px; height: 46px; border-radius: 50%; background: var(--bg-panel);
            border: 1px solid var(--line-strong); display: flex; align-items: center; justify-content: center;
            font-family: 'JetBrains Mono', monospace; font-size: 0.82rem; color: var(--blue-bright); font-weight: 500;
            z-index: 2; flex-shrink: 0; transition: box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .workflow-step:hover .workflow-marker .node { box-shadow: 0 0 0 6px var(--blue-dim); border-color: var(--blue-bright); }
        .workflow-marker .rail-line { position: absolute; top: 46px; bottom: -46px; width: 1px; background: var(--line-strong); z-index: 1; }
        .workflow-step:last-child .rail-line { display: none; }
        .workflow-body { padding-top: 8px; }
        .workflow-body h3 { font-size: 1.12rem; font-weight: 600; color: var(--text-primary); margin-bottom: 6px; }
        .workflow-body p { color: var(--text-secondary); font-size: 0.96rem; margin: 0; max-width: 460px; }

        .quarantine-branch {
            margin-top: 40px; margin-left: 64px; padding: 18px 22px;
            border: 1px solid rgba(239, 77, 77, 0.28); background: rgba(239, 77, 77, 0.05);
            border-radius: 12px; display: flex; align-items: flex-start; gap: 14px;
        }
        .quarantine-branch .qi { color: var(--danger); flex-shrink: 0; margin-top: 2px; }
        .quarantine-branch .qt { font-size: 0.9rem; color: var(--text-secondary); }
        .quarantine-branch .qt strong { color: var(--text-primary); font-weight: 600; }
        .quarantine-flow {
            display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 8px;
            font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; color: var(--danger);
        }
        .quarantine-flow .sep { color: var(--text-muted); }

        /* ---------- Protection level cards ---------- */
        .level-card { background: var(--bg-panel); border: 1px solid var(--line); border-radius: 16px; padding: 32px 28px; height: 100%; transition: border-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease; }
        .level-card:hover { transform: translateY(-3px); }
        .level-card.tier-public:hover { border-color: rgba(184, 199, 220, 0.4); }
        .level-card.tier-internal:hover { border-color: rgba(59, 130, 246, 0.5); box-shadow: 0 0 0 1px var(--blue-dim), 0 16px 40px -20px rgba(59,130,246,0.4); }
        .level-card.tier-confidential {
            border-color: rgba(96, 165, 250, 0.4);
            background: linear-gradient(165deg, rgba(59,130,246,0.07), var(--bg-panel) 60%);
        }
        .level-card.tier-confidential:hover { border-color: var(--blue-bright); box-shadow: 0 0 0 1px var(--blue-dim), 0 20px 48px -20px rgba(59,130,246,0.5); }

        .level-badge { display: inline-flex; align-items: center; gap: 8px; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.03em; padding: 5px 12px; border-radius: 100px; margin-bottom: 20px; }
        .badge-public { background: rgba(184,199,220,0.12); color: var(--text-secondary); }
        .badge-internal { background: rgba(59,130,246,0.14); color: var(--blue-bright); }
        .badge-confidential { background: linear-gradient(90deg, rgba(59,130,246,0.2), rgba(96,165,250,0.2)); color: var(--blue-bright); }

        .level-card h3 { font-size: 1.28rem; font-weight: 600; color: var(--text-primary); margin-bottom: 16px; }
        .level-card ul { list-style: none; padding: 0; margin: 0; }
        .level-card ul li { display: flex; gap: 10px; align-items: flex-start; font-size: 0.92rem; color: var(--text-secondary); padding: 9px 0; border-top: 1px solid var(--line); }
        .level-card ul li:first-child { border-top: none; padding-top: 0; }
        .level-card ul li svg { flex-shrink: 0; margin-top: 3px; color: var(--text-muted); }
        .tier-confidential ul li svg, .tier-internal ul li svg { color: var(--blue-bright); }

        /* ---------- Feature cards ---------- */
        .feature-card { padding: 28px 26px; border-top: 1px solid var(--line); height: 100%; transition: background 0.25s ease; }
        .feature-card:hover { background: rgba(59,130,246,0.03); }
        .feature-icon {
            width: 42px; height: 42px; border-radius: 10px; background: var(--bg-panel-raised);
            border: 1px solid var(--line); display: flex; align-items: center; justify-content: center;
            color: var(--blue-bright); margin-bottom: 18px; transition: box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .feature-card:hover .feature-icon { box-shadow: 0 0 0 5px var(--blue-dim); border-color: var(--blue-bright); }
        .feature-card h3 { font-size: 1.02rem; font-weight: 600; color: var(--text-primary); margin-bottom: 8px; }
        .feature-card p { font-size: 0.9rem; color: var(--text-secondary); margin: 0; }

        /* ---------- Secure sharing flow ---------- */
        .share-panel { background: var(--bg-panel); border: 1px solid var(--line); border-radius: 20px; padding: 44px 40px; }
        .share-flow {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 1px;
            background: var(--line); border: 1px solid var(--line); border-radius: 14px; overflow: hidden;
        }
        .share-node { display: flex; flex-direction: column; gap: 6px; padding: 20px; background: var(--bg-panel-raised); position: relative; transition: background 0.25s ease; }
        .share-node:hover { background: rgba(59,130,246,0.06); }
        .share-node .sn-index { font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; color: var(--blue-bright); margin-bottom: 4px; }
        .share-node .sn-title { font-size: 0.9rem; font-weight: 600; color: var(--text-primary); }
        .share-node .sn-sub { font-size: 0.78rem; color: var(--text-muted); }
        .share-node:not(.sn-last)::after {
            content: ''; position: absolute; top: 50%; right: -1px; width: 14px; height: 14px;
            transform: translate(50%, -50%) rotate(45deg); background: var(--bg-panel-raised);
            border-right: 1px solid var(--line); border-top: 1px solid var(--line); z-index: 2;
        }
        .share-node:nth-child(4n)::after, .share-node.sn-last::after { display: none; }
        @media (max-width: 991px) {
            .share-flow { grid-template-columns: repeat(2, 1fr); }
            .share-node:nth-child(4n)::after { display: none; }
            .share-node:nth-child(2n)::after { display: none; }
        }
        @media (max-width: 575px) {
            .share-flow { grid-template-columns: 1fr; }
            .share-node::after { display: none; }
        }
        .share-desc { margin-top: 30px; color: var(--text-secondary); font-size: 0.98rem; max-width: 660px; }
        .key-highlight {
            display: inline-flex; align-items: center; gap: 8px; margin-top: 20px; padding: 10px 16px;
            border-radius: 10px; background: var(--blue-dim); border: 1px solid rgba(59,130,246,0.3);
            font-size: 0.86rem; color: var(--blue-bright);
        }

        /* ---------- Ecosystem (Web + Mobile Admin) ---------- */
        .ecosystem-panel {
            background: var(--bg-panel); border: 1px solid var(--line); border-radius: 20px;
            padding: 48px 40px; position: relative; overflow: hidden;
        }
        .ecosystem-panel::before {
            content: ''; position: absolute; top: -20%; right: -10%; width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(59,130,246,0.12), transparent 65%); pointer-events: none;
        }
        .device-mock { position: relative; z-index: 1; }
        .device-web {
            background: var(--bg-panel-raised); border: 1px solid var(--line-strong); border-radius: 12px;
            padding: 16px; box-shadow: 0 20px 50px -24px rgba(0,0,0,0.6);
        }
        .device-web .browser-dots { display: flex; gap: 6px; margin-bottom: 12px; }
        .device-web .browser-dots span { width: 8px; height: 8px; border-radius: 50%; background: var(--line-strong); }
        .device-web .browser-body { border: 1px solid var(--line); border-radius: 8px; padding: 18px; background: var(--bg-base); }
        .device-web .mock-row { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid var(--line); font-size: 0.78rem; color: var(--text-secondary); }
        .device-web .mock-row:last-child { border-bottom: none; }
        .device-web .mock-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--blue-bright); box-shadow: 0 0 6px var(--blue-bright); }

        .device-phone {
            background: var(--bg-panel-raised); border: 1px solid var(--line-strong); border-radius: 26px;
            padding: 14px 12px; width: 190px; margin: 0 auto; box-shadow: 0 20px 50px -20px rgba(0,0,0,0.65);
        }
        .device-phone .phone-notch { width: 50px; height: 5px; border-radius: 4px; background: var(--line-strong); margin: 0 auto 12px; }
        .device-phone .phone-body { border: 1px solid var(--line); border-radius: 14px; padding: 14px 10px; background: var(--bg-base); min-height: 220px; }
        .device-phone .mock-card { border: 1px solid var(--line); border-radius: 8px; padding: 10px; margin-bottom: 8px; font-size: 0.7rem; color: var(--text-secondary); display: flex; align-items: center; gap: 8px; }
        .device-phone .mock-card .md { width: 6px; height: 6px; border-radius: 50%; background: var(--blue-bright); box-shadow: 0 0 6px var(--blue-bright); flex-shrink: 0; }

        .ecosystem-list { list-style: none; padding: 0; margin: 24px 0 0; }
        .ecosystem-list li { display: flex; gap: 10px; align-items: flex-start; font-size: 0.92rem; color: var(--text-secondary); padding: 8px 0; }
        .ecosystem-list li svg { color: var(--blue-bright); flex-shrink: 0; margin-top: 3px; }

        /* ---------- Final CTA ---------- */
        .cta-panel {
            border: 1px solid var(--line); border-radius: 24px; padding: 72px 48px; text-align: center;
            background: radial-gradient(ellipse 70% 100% at 50% 0%, rgba(59,130,246,0.12), var(--bg-panel) 70%);
        }
        .cta-panel h2 { font-size: clamp(1.8rem, 3vw, 2.5rem); font-weight: 700; color: var(--text-primary); margin-bottom: 16px; letter-spacing: -0.01em; }
        .cta-panel p { color: var(--text-secondary); font-size: 1.03rem; max-width: 560px; margin: 0 auto 32px; }

        /* ---------- Footer ---------- */
        .footer-cs { border-top: 1px solid var(--line); padding: 56px 0 32px; }
        .footer-cs .brand-mark { margin-bottom: 12px; }
        .footer-cs .tagline { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0; }
        .footer-col-title { font-size: 0.8rem; color: var(--text-muted); margin-bottom: 14px; font-weight: 600; }
        .footer-link { display: block; color: var(--text-secondary); font-size: 0.92rem; padding: 5px 0; transition: color 0.2s ease; }
        .footer-link:hover { color: var(--blue-bright); }
        .footer-bottom { margin-top: 40px; padding-top: 24px; border-top: 1px solid var(--line); font-size: 0.82rem; color: var(--text-muted); }

        /* ---------- Scroll reveal ---------- */
        .reveal { opacity: 0; transform: translateY(18px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }

        a:focus-visible, button:focus-visible { outline: 2px solid var(--blue-bright); outline-offset: 3px; border-radius: 4px; }

        @media (max-width: 767px) {
            .section-pad { padding: 76px 0; }
            .hero { padding: 132px 0 60px; }
            .cta-panel { padding: 48px 24px; }
            .ecosystem-panel { padding: 32px 22px; }
        }
    </style>
</head>
<body>

    <div class="grid-field"></div>
    <div class="glow-field"></div>
    <div class="glow-field-2"></div>
    <div id="particle-field"></div>

    <!-- ============ NAVBAR ============ -->
    <nav class="navbar-cs" id="mainNav">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="#home" class="brand-mark">
                <span class="shield-wrap">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L4 5.5V11.5C4 16.5 7.5 19.5 12 21.5C16.5 19.5 20 16.5 20 11.5V5.5L12 2Z" stroke="#60A5FA" stroke-width="1.6" stroke-linejoin="round"/>
                        <path d="M9 12L11 14L15.5 9.5" stroke="#60A5FA" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                CyberShield
            </a>

            <div class="d-none d-lg-flex align-items-center">
                <a href="#home" class="nav-link-cs">Home</a>
                <a href="#how-it-works" class="nav-link-cs">How It Works</a>
                <a href="#protection" class="nav-link-cs">Protection</a>
                <a href="#security" class="nav-link-cs">Security</a>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('login') }}" class="btn-outline-cs d-none d-sm-inline-block">Login</a>
                <a href="{{ route('register') }}" class="btn-solid-cs">Register</a>
                <button class="btn btn-link d-lg-none text-light p-1" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav" aria-label="Toggle navigation">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>
        <div class="collapse d-lg-none" id="mobileNav">
            <div class="container d-flex flex-column pt-3 gap-1">
                <a href="#home" class="nav-link-cs">Home</a>
                <a href="#how-it-works" class="nav-link-cs">How It Works</a>
                <a href="#protection" class="nav-link-cs">Protection</a>
                <a href="#security" class="nav-link-cs">Security</a>
            </div>
        </div>
    </nav>

    <!-- ============ HERO ============ -->
    <header class="hero" id="home">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="eyebrow-tag"><span class="dot"></span> AI-POWERED SECURITY PLATFORM</div>
                    <h1>AI-Powered <span class="grad-text">Confidential File Protection</span> System</h1>
                    <p class="lede">CyberShield protects organizational files with malware scanning, AI-driven security analysis, automatic classification, AES-256-GCM encryption, and time-based controlled access.</p>
                    <div class="hero-actions">
                        <a href="{{ route('register') }}" class="btn-primary-cs">Register Now</a>
                        <a href="{{ route('login') }}" class="btn-secondary-cs">Sign In</a>
                    </div>
                    <div class="status-terminal">
                        <span class="status-dot"></span>
                        <span class="type-text mono" id="typewriter"></span><span class="cursor"></span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="security-viz reveal">
                        <div class="viz-labels-mobile"></div>
                        <div class="viz-rings">
                            <div class="viz-ring"></div>
                            <div class="viz-ring r2"></div>
                            <div class="viz-ring r3"></div>
                            <div class="viz-scanline"></div>
                            <div class="viz-node n1"></div>
                            <div class="viz-node n2"></div>
                            <div class="viz-node n3"></div>
                            <div class="viz-node n4"></div>
                            <div class="viz-shield">
                                <svg width="88" height="88" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2L4 5.5V11.5C4 16.5 7.5 19.5 12 21.5C16.5 19.5 20 16.5 20 11.5V5.5L12 2Z" fill="rgba(59,130,246,0.12)" stroke="#60A5FA" stroke-width="1.4" stroke-linejoin="round"/>
                                    <rect x="9" y="11.2" width="6" height="5" rx="1" stroke="#60A5FA" stroke-width="1.3"/>
                                    <path d="M10.2 11.2V9.6a1.8 1.8 0 0 1 3.6 0v1.6" stroke="#60A5FA" stroke-width="1.3" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="viz-label l1"><span class="ld"></span>FILE SCANNING</div>
                            <div class="viz-label l2"><span class="ld"></span>AI ANALYSIS</div>
                            <div class="viz-label l3"><span class="ld"></span>ENCRYPTED</div>
                            <div class="viz-label l4"><span class="ld"></span>ACCESS CONTROL</div>
                        </div>

                        <div class="mini-pipeline w-100">
                            <div class="mp-row">
                                <span class="mp-label">Current classification</span>
                                <span class="mp-value">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="10"/></svg>
                                    Confidential — AES-256-GCM
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ============ SECURITY PIPELINE ============ -->
    <section class="section-pad divider-line">
        <div class="container">
            <div class="section-head reveal">
                <h2>The CyberShield Security Pipeline</h2>
                <p>Every uploaded file moves through the same fixed sequence before it can be classified, encrypted, or accessed.</p>
            </div>
            <div class="pipeline-strip reveal">
                <div class="pl-step">
                    <div class="pl-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></div>
                    <h4>File Upload</h4>
                    <p>Employee uploads a file</p>
                </div>
                <div class="pl-step">
                    <div class="pl-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 9v4M12 17h.01"/><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L14.71 3.86a2 2 0 0 0-3.42 0z"/></svg></div>
                    <h4>ClamAV Scan</h4>
                    <p>Malware detection</p>
                </div>
                <div class="pl-step">
                    <div class="pl-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="3.2"/><path d="M12 3v3M12 18v3M4.6 6.6l2.1 2.1M17.3 15.3l2.1 2.1M3 12h3M18 12h3M4.6 17.4l2.1-2.1M17.3 8.7l2.1-2.1"/></svg></div>
                    <h4>AI Analysis</h4>
                    <p>Risk &amp; behaviour check</p>
                </div>
                <div class="pl-step">
                    <div class="pl-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 4h16v16H4z"/><path d="M8 9h8M8 13h8M8 17h4"/></svg></div>
                    <h4>Classification</h4>
                    <p>Public / Internal / Confidential</p>
                </div>
                <div class="pl-step">
                    <div class="pl-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg></div>
                    <h4>AES-256-GCM</h4>
                    <p>Encryption after approval</p>
                </div>
                <div class="pl-step">
                    <div class="pl-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2L4 5.5V11.5C4 16.5 7.5 19.5 12 21.5C16.5 19.5 20 16.5 20 11.5V5.5L12 2Z"/></svg></div>
                    <h4>Controlled Access</h4>
                    <p>Permissions &amp; time limits</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ HOW CYBERSHIELD WORKS ============ -->
    <section class="section-pad" id="how-it-works">
        <div class="container">
            <div class="section-head reveal">
                <h2>How CyberShield Protects Your Files</h2>
                <p>Every uploaded file is checked through CyberShield's security pipeline, with processing determined by the scan and AI classification results.</p>
            </div>

            <div class="row">
                <div class="col-lg-9">
                    <div class="workflow-rail reveal">

                        <div class="workflow-step">
                            <div class="workflow-marker"><div class="node">01</div><div class="rail-line"></div></div>
                            <div class="workflow-body">
                                <h3>Upload File</h3>
                                <p>An employee uploads a supported file into CyberShield.</p>
                            </div>
                        </div>

                        <div class="workflow-step">
                            <div class="workflow-marker"><div class="node">02</div><div class="rail-line"></div></div>
                            <div class="workflow-body">
                                <h3>Malware Scan</h3>
                                <p>ClamAV scans the file before it goes any further.</p>
                            </div>
                        </div>

                        <div class="workflow-step">
                            <div class="workflow-marker"><div class="node">03</div><div class="rail-line"></div></div>
                            <div class="workflow-body">
                                <h3>AI Security Analysis</h3>
                                <p>Clean files are analyzed by the Python AI Security Assistant for risk, behaviour, and threat indicators.</p>
                            </div>
                        </div>

                        <div class="workflow-step">
                            <div class="workflow-marker"><div class="node">04</div><div class="rail-line"></div></div>
                            <div class="workflow-body">
                                <h3>File Classification</h3>
                                <p>The system classifies the file as Public, Internal, or Confidential.</p>
                            </div>
                        </div>

                        <div class="workflow-step">
                            <div class="workflow-marker"><div class="node">05</div><div class="rail-line"></div></div>
                            <div class="workflow-body">
                                <h3>Admin Approval</h3>
                                <p>Internal and Confidential files require Admin review and approval or rejection.</p>
                            </div>
                        </div>

                        <div class="workflow-step">
                            <div class="workflow-marker"><div class="node">06</div><div class="rail-line"></div></div>
                            <div class="workflow-body">
                                <h3>AES-256-GCM Encryption</h3>
                                <p>Approved Internal and Confidential files are encrypted.</p>
                            </div>
                        </div>

                        <div class="workflow-step">
                            <div class="workflow-marker"><div class="node">07</div><div class="rail-line"></div></div>
                            <div class="workflow-body">
                                <h3>Controlled Access</h3>
                                <p>Access is governed by permissions and time-based limits.</p>
                            </div>
                        </div>

                        <div class="workflow-step">
                            <div class="workflow-marker"><div class="node">08</div></div>
                            <div class="workflow-body">
                                <h3>Audit &amp; Security Logs</h3>
                                <p>Security activities and access events are recorded for auditing.</p>
                            </div>
                        </div>

                    </div>

                    <div class="quarantine-branch reveal">
                        <svg class="qi" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 9v4M12 17h.01"/><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L14.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                        <div class="qt">
                            <strong>If a file is flagged as malicious at step 02</strong>, AI analysis never runs.
                            <div class="quarantine-flow">
                                <span>Detected</span><span class="sep">→</span><span>Blocked</span><span class="sep">→</span><span>Quarantined</span><span class="sep">→</span><span>Employee/Admin notified</span><span class="sep">→</span><span>Security log recorded</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FILE PROTECTION LEVELS ============ -->
    <section class="section-pad divider-line" id="protection">
        <div class="container">
            <div class="section-head reveal">
                <h2>Three Levels of File Protection</h2>
                <p>Classification determines how a file is handled after it passes the AI security analysis.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="level-card tier-public reveal">
                        <span class="level-badge badge-public">Public</span>
                        <h3>Public</h3>
                        <ul>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Automatically approved</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> No encryption required</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Available without encryption</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="level-card tier-internal reveal">
                        <span class="level-badge badge-internal">Internal</span>
                        <h3>Internal</h3>
                        <ul>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Requires Admin approval</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Encrypted with AES-256-GCM after approval</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Access controlled by permissions and time limits</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="level-card tier-confidential reveal">
                        <span class="level-badge badge-confidential">Confidential</span>
                        <h3>Confidential</h3>
                        <ul>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Requires Admin review</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Encrypted with AES-256-GCM if approved</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Separate View / Download / Share permissions</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Explicit access start and end date-time</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ KEY SECURITY FEATURES ============ -->
    <section class="section-pad divider-line" id="security">
        <div class="container">
            <div class="section-head reveal">
                <h2>Security Built Into Every File</h2>
                <p>The same protections apply consistently, from the moment a file is uploaded to the moment it's accessed.</p>
            </div>

            <div class="row g-0 border-top border-start" style="border-color: var(--line) !important;">
                <div class="col-md-6 col-lg-4 border-end border-bottom reveal" style="border-color: var(--line) !important;">
                    <div class="feature-card">
                        <div class="feature-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 9v4M12 17h.01"/><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L14.71 3.86a2 2 0 0 0-3.42 0z"/></svg></div>
                        <h3>ClamAV Malware Protection</h3>
                        <p>Every uploaded file is scanned before AI processing begins.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 border-end border-bottom reveal" style="border-color: var(--line) !important;">
                    <div class="feature-card">
                        <div class="feature-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="3.2"/><path d="M12 3v3M12 18v3M4.6 6.6l2.1 2.1M17.3 15.3l2.1 2.1M3 12h3M18 12h3M4.6 17.4l2.1-2.1M17.3 8.7l2.1-2.1"/></svg></div>
                        <h3>AI Security Assistant</h3>
                        <p>Analyzes clean files for classification, risk, behaviour, and threat indicators.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 border-bottom reveal" style="border-color: var(--line) !important;">
                    <div class="feature-card">
                        <div class="feature-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg></div>
                        <h3>AES-256-GCM Encryption</h3>
                        <p>Protects approved Internal and Confidential files.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 border-end reveal" style="border-color: var(--line) !important;">
                    <div class="feature-card">
                        <div class="feature-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg></div>
                        <h3>Controlled File Access</h3>
                        <p>Controls file access according to approved permissions and authorization.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 border-bottom reveal" style="border-color: var(--line) !important;">
                    <div class="feature-card">
                        <div class="feature-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2" stroke-linecap="round"/></svg></div>
                        <h3>Time-Based Access Control</h3>
                        <p>Access windows open and close automatically at approved start and end times.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 reveal">
                    <div class="feature-card">
                        <div class="feature-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 4h16v16H4z"/><path d="M8 9h8M8 13h8M8 17h4"/></svg></div>
                        <h3>Audit &amp; Security Logs</h3>
                        <p>Records file access, security events, and important system activities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ SECURE FILE SHARING ============ -->
    <section class="section-pad divider-line">
        <div class="container">
            <div class="section-head reveal">
                <h2>Secure File Sharing with Controlled Access</h2>
                <p>CyberShield allows encrypted files to be shared while controlling permissions, access duration, and decryption.</p>
            </div>

            <div class="share-panel reveal">
                <div class="share-flow">
                    <div class="share-node">
                        <span class="sn-index">01</span>
                        <span class="sn-title">Request Access</span>
                        <span class="sn-sub">Employee requests a file</span>
                    </div>
                    <div class="share-node">
                        <span class="sn-index">02</span>
                        <span class="sn-title">Owner Reviews</span>
                        <span class="sn-sub">File owner checks the request</span>
                    </div>
                    <div class="share-node">
                        <span class="sn-index">03</span>
                        <span class="sn-title">Approve / Reject</span>
                        <span class="sn-sub">Owner decides on the request</span>
                    </div>
                    <div class="share-node">
                        <span class="sn-index">04</span>
                        <span class="sn-title">Set Permission</span>
                        <span class="sn-sub">View Only or View &amp; Download</span>
                    </div>
                    <div class="share-node">
                        <span class="sn-index">05</span>
                        <span class="sn-title">Access Window</span>
                        <span class="sn-sub">Explicit start and end date-time</span>
                    </div>
                    <div class="share-node">
                        <span class="sn-index">06</span>
                        <span class="sn-title">Key Delivered by Email</span>
                        <span class="sn-sub">Decryption key sent via Gmail</span>
                    </div>
                    <div class="share-node">
                        <span class="sn-index">07</span>
                        <span class="sn-title">Access Expires</span>
                        <span class="sn-sub">Access closes after the end time</span>
                    </div>
                    <div class="share-node sn-last">
                        <span class="sn-index">08</span>
                        <span class="sn-title">Access Audited</span>
                        <span class="sn-sub">File activity and unauthorized attempts are recorded</span>
                    </div>
                </div>

                <p class="share-desc">
                    The encrypted file alone is never enough to open it. Access is granted only according to the approved permission and access window, while unauthorized attempts are recorded.
                </p>

                <div class="key-highlight">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="8" cy="15" r="4"/>
                        <path d="M10.5 12.5L20 3M17 6l3 3M14 9l2 2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Encrypted files use a unique AES-256-GCM key
                </div>
            </div>
        </div>
    </section>

    <!-- ============ ECOSYSTEM: WEB + MOBILE ADMIN ============ -->
    <section class="section-pad divider-line">
        <div class="container">
            <div class="section-head reveal">
                <h2>CyberShield Wherever You Manage</h2>
                <p>The Admin mobile application mirrors the web system's Admin functions in a responsive, mobile-sized layout — not a separate product.</p>
            </div>

            <div class="ecosystem-panel reveal">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <div class="device-mock">
                            <div class="device-web mb-4">
                                <div class="browser-dots"><span></span><span></span><span></span></div>
                                <div class="browser-body">
                                    <div class="mock-row"><span class="mock-dot"></span> Pending file approvals</div>
                                    <div class="mock-row"><span class="mock-dot"></span> Access requests</div>
                                    <div class="mock-row"><span class="mock-dot"></span> Security event log</div>
                                    <div class="mock-row"><span class="mock-dot"></span> AI Security Assistant</div>
                                </div>
                            </div>
                            <div class="device-phone">
                                <div class="phone-notch"></div>
                                <div class="phone-body">
                                    <div class="mock-card"><span class="md"></span> Approvals</div>
                                    <div class="mock-card"><span class="md"></span> Access Management</div>
                                    <div class="mock-card"><span class="md"></span> Notifications</div>
                                    <div class="mock-card"><span class="md"></span> Security Monitoring</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <h3 class="mb-3" style="font-weight:600;">One Ecosystem, Two Surfaces</h3>
                        <p style="color: var(--text-secondary);">Admins can manage CyberShield from the web dashboard or the companion Flutter mobile application. The mobile app carries the same Admin functions, presented in a responsive, mobile-sized layout.</p>
                        <ul class="ecosystem-list">
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> File approvals for Internal and Confidential uploads</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Access management for sharing requests</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Real-time notifications on security events</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Security monitoring and audit visibility</li>
                            <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg> Direct access to the AI Security Assistant</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FINAL CTA ============ -->
    <section class="section-pad divider-line">
        <div class="container">
            <div class="cta-panel reveal">
                <h2>Secure Every File. Control Every Access.</h2>
                <p>Protect organizational files with malware scanning, AI-powered analysis, encryption, and controlled access.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('register') }}" class="btn-primary-cs">Register Now</a>
                    <a href="{{ route('login') }}" class="btn-secondary-cs">Login</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FOOTER ============ -->
    <footer class="footer-cs">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <a href="#home" class="brand-mark">
                        <span class="shield-wrap">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2L4 5.5V11.5C4 16.5 7.5 19.5 12 21.5C16.5 19.5 20 16.5 20 11.5V5.5L12 2Z" stroke="#60A5FA" stroke-width="1.6" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        CyberShield
                    </a>
                    <p class="tagline">AI-Powered Confidential File Protection System</p>
                </div>
                <div class="col-6 col-lg-2 offset-lg-1">
                    <div class="footer-col-title">Navigate</div>
                    <a href="#home" class="footer-link">Home</a>
                    <a href="#how-it-works" class="footer-link">How It Works</a>
                    <a href="#protection" class="footer-link">Protection</a>
                    <a href="#security" class="footer-link">Security</a>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="footer-col-title">Account</div>
                    <a href="{{ route('login') }}" class="footer-link">Login</a>
                    <a href="{{ route('register') }}" class="footer-link">Register</a>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} CyberShield. Final Year Project.
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Navbar background on scroll
        const nav = document.getElementById('mainNav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 24) { nav.classList.add('scrolled'); }
            else { nav.classList.remove('scrolled'); }
        }, { passive: true });

        // Scroll reveal
        const revealEls = document.querySelectorAll('.reveal');
        const io = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        revealEls.forEach(el => io.observe(el));

        // Close mobile nav after clicking a link
        document.querySelectorAll('#mobileNav .nav-link-cs').forEach(link => {
            link.addEventListener('click', () => {
                const mobileNav = document.getElementById('mobileNav');
                const collapse = bootstrap.Collapse.getInstance(mobileNav);
                if (collapse) collapse.hide();
            });
        });

        // Typewriter status terminal
        (function () {
            const el = document.getElementById('typewriter');
            if (!el) return;
            const messages = [
                'Protecting confidential files with artificial intelligence...',
                'Scanning every upload before processing...',
                'Classifying files with AI security analysis...',
                'Encrypting sensitive files with AES-256-GCM...',
                'Controlling access with time-based permissions...',
                'Monitoring security events in real time...'
            ];
            let msgIndex = 0, charIndex = 0, deleting = false;
            const typeSpeed = 32, deleteSpeed = 18, holdTime = 1600, gapTime = 400;

            function tick() {
                const current = messages[msgIndex];
                if (!deleting) {
                    charIndex++;
                    el.textContent = current.slice(0, charIndex);
                    if (charIndex === current.length) {
                        deleting = true;
                        setTimeout(tick, holdTime);
                        return;
                    }
                    setTimeout(tick, typeSpeed);
                } else {
                    charIndex--;
                    el.textContent = current.slice(0, charIndex);
                    if (charIndex === 0) {
                        deleting = false;
                        msgIndex = (msgIndex + 1) % messages.length;
                        setTimeout(tick, gapTime);
                        return;
                    }
                    setTimeout(tick, deleteSpeed);
                }
            }
            tick();
        })();

        // Ambient particle field
        (function () {
            const field = document.getElementById('particle-field');
            if (!field) return;
            const count = window.innerWidth < 768 ? 14 : 26;
            for (let i = 0; i < count; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.style.left = Math.random() * 100 + '%';
                p.style.bottom = '-10px';
                p.style.animationDuration = (14 + Math.random() * 12) + 's';
                p.style.animationDelay = (Math.random() * 14) + 's';
                field.appendChild(p);
            }
        })();
    </script>
</body>
</html>