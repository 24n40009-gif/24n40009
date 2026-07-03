<?php

require_once __DIR__ . '/../config.php';

function pageStyles(): string
{
    return <<<'CSS'
        :root {
            --primary: #8b5cf6;
            --primary-dark: #7c3aed;
            --primary-light: #a78bfa;
            --secondary: #c084fc;
            --danger: #ef4444;
            --danger-dark: #dc2626;
            --success: #22c55e;
            --success-dark: #16a34a;
            --warning: #f59e0b;
            --bg-dark: #f8f7ff;
            --bg-light: #ffffff;
            --card-bg: rgba(255, 255, 255, 0.95);
            --card-border: rgba(139, 92, 246, 0.15);
            --text-main: #2e2a5b;
            --text-muted: #6d5e9e;
            --text-dim: #a89bc8;
            --radius: 16px;
            --radius-sm: 12px;
            --shadow: 0 8px 32px rgba(124, 58, 237, 0.12);
            --shadow-sm: 0 4px 16px rgba(124, 58, 237, 0.08);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            line-height: 1.6;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(167, 139, 250, 0.18) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(192, 132, 252, 0.14) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .wrap { max-width: 1100px; margin: 0 auto; padding: 40px 20px; }
        .center { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px; }

        .card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--card-border);
            border-radius: var(--radius);
            padding: 40px;
            width: 100%;
            max-width: 460px;
            box-shadow: var(--shadow);
            animation: fadeIn 0.5s ease-out;
        }
        .card-wide { max-width: 1100px; margin: 0 auto; }
        .card-narrow { max-width: 420px; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 28px;
        }
        .brand-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 4px 16px rgba(139, 92, 246, 0.3);
        }
        .brand-text {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--primary);
        }

        h1 { font-size: 26px; font-weight: 700; color: var(--text-main); margin-bottom: 6px; letter-spacing: -0.02em; }
        h2 { font-size: 20px; font-weight: 600; color: var(--text-main); margin-bottom: 20px; letter-spacing: -0.01em; }
        .subtitle { color: var(--text-muted); font-size: 15px; margin-bottom: 28px; }

        label { display: block; font-size: 13px; font-weight: 500; color: var(--text-muted); margin-bottom: 8px; }
        input, select, textarea {
            width: 100%;
            padding: 13px 16px;
            background: #ffffff;
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-sm);
            font-size: 15px;
            color: var(--text-main);
            margin-bottom: 18px;
            transition: var(--transition);
        }
        input::placeholder, select::placeholder { color: var(--text-dim); }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
            background: #ffffff;
        }
        input:read-only, select:disabled { opacity: 0.65; cursor: not-allowed; background: #faf8ff; }

        #otp-input { letter-spacing: 12px; text-align: center; font-size: 28px; font-weight: 700; font-family: 'SF Mono', monospace; }

        button, .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            border: none;
            padding: 13px 22px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 4px 14px rgba(139, 92, 246, 0.3);
        }
        button:hover, .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.35);
            filter: brightness(1.05);
        }
        button:active, .btn:active { transform: translateY(0); }
        .btn-block { width: 100%; }
        .btn-secondary {
            background: #ffffff;
            box-shadow: none;
            color: var(--primary-dark);
            border: 1px solid rgba(139, 92, 246, 0.25);
        }
        .btn-secondary:hover { background: #f5f3ff; box-shadow: 0 4px 14px rgba(124, 58, 237, 0.15); filter: none; }
        .btn-danger { background: linear-gradient(135deg, var(--danger), var(--danger-dark)); box-shadow: 0 4px 14px rgba(239, 68, 68, 0.25); }
        .btn-danger:hover { box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4); }
        .btn-success { background: linear-gradient(135deg, var(--success), var(--success-dark)); box-shadow: 0 4px 14px rgba(34, 197, 94, 0.25); }
        .btn-google { background: #fff; color: #374151; box-shadow: 0 4px 14px rgba(0,0,0,0.1); }
        .btn-google:hover { background: #f9fafb; box-shadow: 0 6px 18px rgba(0,0,0,0.15); filter: none; }

        .alert { padding: 14px 18px; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; border: 1px solid; animation: slideIn 0.3s ease-out; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
        .alert-success { background: #f0fdf4; color: #15803d; border-color: rgba(34, 197, 94, 0.3); }
        .alert-error { background: #fef2f2; color: #b91c1c; border-color: rgba(239, 68, 68, 0.3); }
        .alert-info { background: #f5f3ff; color: #5b21b6; border-color: rgba(139, 92, 246, 0.3); }
        .alert-warning { background: #fffbeb; color: #92400e; border-color: rgba(245, 158, 11, 0.3); }

        .info {
            background: #f5f3ff;
            border: 1px solid rgba(139, 92, 246, 0.12);
            padding: 16px 18px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }
        .info strong { color: var(--text-main); }
        .note { font-size: 13px; color: var(--text-dim); margin-top: 14px; text-align: center; }

        .nav { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 24px; }
        .nav-right { justify-content: flex-end; }

        table { width: 100%; border-collapse: separate; border-spacing: 0; background: var(--card-bg); border-radius: var(--radius); overflow: hidden; border: 1px solid var(--card-border); box-shadow: var(--shadow-sm); }
        th, td { padding: 14px 16px; text-align: left; font-size: 14px; border-bottom: 1px solid rgba(139, 92, 246, 0.08); }
        th { background: #ede9fe; color: var(--primary-dark); font-weight: 600; text-transform: uppercase; font-size: 12px; letter-spacing: 0.05em; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f5f3ff; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .table-responsive { overflow-x: auto; border-radius: var(--radius); }

        .badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.03em; }
        .badge-admin { background: #fef3c7; color: #92400e; }
        .badge-user { background: #f5f3ff; color: #5b21b6; }
        .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

        code { background: #f5f3ff; padding: 3px 8px; border-radius: 6px; font-size: 12px; font-family: 'SF Mono', monospace; color: var(--primary-dark); word-break: break-all; }
        pre { background: #f5f3ff; padding: 16px; border-radius: var(--radius-sm); overflow-x: auto; font-size: 13px; color: var(--text-muted); border: 1px solid rgba(139, 92, 246, 0.12); font-family: 'SF Mono', monospace; }

        .header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(139, 92, 246, 0.12);
        }
        .header-title { display: flex; align-items: center; gap: 14px; }
        .header-icon { width: 44px; height: 44px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; color: #fff; }

        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-sm);
            padding: 18px;
            box-shadow: var(--shadow-sm);
        }
        .stat-label { font-size: 12px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px; }
        .stat-value { font-size: 22px; font-weight: 700; color: var(--text-main); }

        .empty-state { text-align: center; padding: 48px 24px; color: var(--text-dim); }
        .empty-state-icon { font-size: 48px; margin-bottom: 16px; opacity: 0.5; }

        .loading { display: inline-block; width: 20px; height: 20px; border: 2px solid rgba(139, 92, 246, 0.2); border-top-color: var(--primary); border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .divider { height: 1px; background: rgba(139, 92, 246, 0.12); margin: 24px 0; }

        .form-group { margin-bottom: 4px; }

        details.note { color: var(--text-dim); font-size: 13px; }
        details.note summary { cursor: pointer; color: var(--text-muted); }
        details.note summary:hover { color: var(--text-main); }

        .qr-hint {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: #f5f3ff;
            border: 1px dashed rgba(139, 92, 246, 0.25);
            border-radius: var(--radius-sm);
            padding: 18px;
            margin-bottom: 20px;
            color: var(--text-muted);
            font-size: 14px;
        }
        .qr-hint-icon { font-size: 28px; }

        .login-root {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #ede9fe 0%, #f8f7ff 40%, #ffffff 60%, #f5f3ff 100%);
        }
        .login-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.55;
            animation: float 8s ease-in-out infinite;
        }
        .login-blob-1 { width: 320px; height: 320px; background: #c4b5fd; top: -80px; left: -80px; animation-delay: 0s; }
        .login-blob-2 { width: 260px; height: 260px; background: #ddd6fe; bottom: -60px; right: -60px; animation-delay: -2s; }
        .login-blob-3 { width: 180px; height: 180px; background: #e9d5ff; top: 50%; left: 50%; transform: translate(-50%, -50%); animation-delay: -4s; }
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(18px, -18px) scale(1.05); }
            66% { transform: translate(-12px, 12px) scale(0.95); }
        }

        .login-float-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(139, 92, 246, 0.18);
            border-radius: 28px;
            padding: 48px 40px;
            box-shadow: 0 24px 60px rgba(124, 58, 237, 0.14), 0 4px 12px rgba(124, 58, 237, 0.06);
            animation: popIn 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes popIn {
            from { opacity: 0; transform: translateY(24px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .login-top { text-align: center; margin-bottom: 32px; }
        .login-shield {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            margin: 0 auto 18px;
            box-shadow: 0 12px 32px rgba(139, 92, 246, 0.3);
        }
        .login-brand {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: 12px;
        }
        .login-title {
            font-size: 30px;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 8px;
        }
        .login-desc {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .login-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 14px 18px;
            background: #ffffff;
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            color: var(--text-main);
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 4px 14px rgba(124, 58, 237, 0.08);
        }
        .login-google:hover {
            transform: translateY(-2px);
            border-color: rgba(139, 92, 246, 0.35);
            box-shadow: 0 8px 22px rgba(124, 58, 237, 0.15);
        }
        .login-google-icon { display: flex; align-items: center; }
        .login-google-text { flex: 1; text-align: center; }

        .login-hint {
            font-size: 12px;
            color: var(--text-dim);
            text-align: center;
            margin-top: 18px;
            line-height: 1.5;
        }
        .login-dev {
            margin-top: 20px;
            color: var(--text-dim);
            font-size: 12px;
            text-align: left;
        }
        .login-dev summary { cursor: pointer; color: var(--text-muted); }
        .login-dev summary:hover { color: var(--text-main); }
        .login-dev p { margin: 10px 0 6px; }
        .login-dev code { word-break: break-all; }

        @media (max-width: 640px) {
            .card { padding: 28px 22px; }
            h1 { font-size: 22px; }
            h2 { font-size: 18px; }
            .header-bar { flex-direction: column; align-items: flex-start; }
            th, td { padding: 12px; font-size: 13px; }
            .actions { flex-direction: column; }
            .actions .btn { width: 100%; }
            .login-float-card { padding: 36px 26px; border-radius: 24px; }
            .login-title { font-size: 26px; }
        }

        .dash-wrap { max-width: 880px; margin: 0 auto; padding: 40px 20px; }
        .dash-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .dash-profile { display: flex; align-items: center; gap: 16px; }
        .dash-avatar {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            box-shadow: 0 8px 24px rgba(139, 92, 246, 0.25);
        }
        .dash-name { font-size: 24px; font-weight: 700; color: var(--text-main); margin-bottom: 6px; }
        .dash-role { display: flex; align-items: center; gap: 8px; }

        .dash-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 28px; }
        .dash-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius);
            padding: 22px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
        .dash-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
        .dash-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }
        .dash-card-icon-purple { background: #f3e8ff; color: #7c3aed; }
        .dash-card-icon-blue { background: #ede9fe; color: #6d28d9; }
        .dash-card-icon-green { background: #dcfce7; color: #15803d; }
        .dash-card-icon-orange { background: #fef3c7; color: #92400e; }
        .dash-card-label { font-size: 12px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px; }
        .dash-card-value { font-size: 17px; font-weight: 600; color: var(--text-main); }

        .dash-actions { display: flex; gap: 12px; flex-wrap: wrap; }

        @media (max-width: 640px) {
            .dash-header { flex-direction: column; align-items: flex-start; }
            .dash-actions { flex-direction: column; }
            .dash-actions .btn { width: 100%; }
        }

        .dash-section {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            margin-top: 28px;
        }
        .dash-section-header { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 18px; flex-wrap: wrap; }
        .dash-section-title { font-size: 18px; font-weight: 700; color: var(--text-main); margin: 0; }
        .dash-section-link { font-size: 13px; color: var(--primary); text-decoration: none; font-weight: 600; }
        .dash-section-link:hover { text-decoration: underline; }
        .dash-empty { text-align: center; padding: 28px; color: var(--text-dim); font-size: 14px; }
        .dash-history { display: flex; flex-direction: column; gap: 10px; }
        .dash-history-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 16px;
            background: #f5f3ff;
            border: 1px solid rgba(139, 92, 246, 0.1);
            border-radius: 14px;
            transition: var(--transition);
        }
        .dash-history-item:hover { background: #ede9fe; }
        .dash-history-dot { width: 10px; height: 10px; border-radius: 50%; margin-top: 6px; flex-shrink: 0; }
        .dash-history-dot-create { background: var(--success); }
        .dash-history-dot-update { background: var(--primary); }
        .dash-history-dot-delete { background: var(--danger); }
        .dash-history-body { flex: 1; min-width: 0; }
        .dash-history-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 4px; flex-wrap: wrap; }
        .dash-history-action { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; color: var(--primary-dark); }
        .dash-history-time { font-size: 12px; color: var(--text-dim); }
        .dash-history-detail { font-size: 13px; color: var(--text-muted); }

        .otp-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px; }
        .otp-card {
            width: 100%;
            max-width: 420px;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 28px;
            padding: 44px 38px;
            box-shadow: var(--shadow);
            text-align: center;
            animation: popIn 0.5s ease-out;
        }
        .otp-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f5f3ff;
            border: 1px solid rgba(139, 92, 246, 0.15);
            color: var(--primary-dark);
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .otp-title { font-size: 26px; font-weight: 800; color: var(--text-main); margin-bottom: 8px; }
        .otp-subtitle { color: var(--text-muted); font-size: 14px; margin-bottom: 28px; }
        .otp-user {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #f5f3ff;
            border: 1px solid rgba(139, 92, 246, 0.12);
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 24px;
        }
        .otp-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
        }
        .otp-user-info { text-align: left; }
        .otp-user-info strong { display: block; color: var(--text-main); font-size: 14px; }
        .otp-user-info span { display: block; color: var(--text-dim); font-size: 13px; }
        .otp-input-wrap { margin-bottom: 18px; }
        .otp-input-wrap input {
            letter-spacing: 14px;
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            font-family: 'SF Mono', monospace;
            padding: 16px;
            border-radius: 16px;
            margin-bottom: 0;
        }
        .otp-countdown {
            margin-top: 14px;
            font-size: 13px;
            color: var(--text-dim);
        }
        .otp-countdown strong { color: var(--primary-dark); }
        .otp-hint { margin-top: 14px; font-size: 12px; color: var(--text-dim); }

        @media (max-width: 640px) {
            .otp-card { padding: 32px 24px; }
            .otp-input-wrap input { font-size: 26px; letter-spacing: 10px; }
        }

        .bio-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px; }
        .bio-card {
            width: 100%;
            max-width: 440px;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 28px;
            padding: 44px 38px;
            box-shadow: var(--shadow);
            text-align: center;
            animation: popIn 0.5s ease-out;
        }
        .bio-icon-wrap { position: relative; width: 90px; height: 90px; margin: 0 auto 24px; }
        .bio-shield {
            width: 90px;
            height: 90px;
            border-radius: 26px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            color: #fff;
            position: relative;
            z-index: 1;
            box-shadow: 0 12px 32px rgba(139, 92, 246, 0.3);
        }
        .bio-pulse {
            position: absolute;
            inset: 0;
            border-radius: 26px;
            background: rgba(139, 92, 246, 0.25);
            animation: pulse 2s ease-out infinite;
            z-index: 0;
        }
        @keyframes pulse { 0% { transform: scale(1); opacity: 0.5; } 100% { transform: scale(1.4); opacity: 0; } }
        .bio-title { font-size: 26px; font-weight: 800; color: var(--text-main); margin-bottom: 8px; }
        .bio-subtitle { color: var(--text-muted); font-size: 14px; margin-bottom: 26px; }
        .bio-user {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #f5f3ff;
            border: 1px solid rgba(139, 92, 246, 0.12);
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 22px;
        }
        .bio-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
        }
        .bio-user-info { text-align: left; }
        .bio-user-info strong { display: block; color: var(--text-main); font-size: 14px; }
        .bio-user-info span { display: block; color: var(--text-dim); font-size: 13px; }
        .bio-hint {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: #f5f3ff;
            border: 1px dashed rgba(139, 92, 246, 0.25);
            border-radius: 16px;
            padding: 16px 18px;
            margin-bottom: 22px;
            color: var(--text-muted);
            font-size: 13px;
            text-align: left;
        }
        .bio-hint-icon { font-size: 22px; flex-shrink: 0; }
        .bio-output {
            margin-top: 20px;
            background: #f5f3ff;
            padding: 14px;
            border-radius: 14px;
            font-size: 13px;
            text-align: left;
            border: 1px solid rgba(139, 92, 246, 0.12);
            color: var(--text-muted);
            min-height: 54px;
        }
        .bio-back {
            display: inline-block;
            margin-top: 20px;
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: none;
        }
        .bio-back:hover { color: var(--primary); }

        @media (max-width: 640px) {
            .bio-card { padding: 32px 24px; }
        }

        .gate-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px; }
        .gate-card {
            width: 100%;
            max-width: 440px;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 28px;
            padding: 44px 38px;
            box-shadow: var(--shadow);
            text-align: center;
            animation: popIn 0.5s ease-out;
        }
        .gate-icon-wrap { position: relative; width: 90px; height: 90px; margin: 0 auto 24px; }
        .gate-shield {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            color: #fff;
            position: relative;
            z-index: 1;
            box-shadow: 0 12px 32px rgba(139, 92, 246, 0.3);
        }
        .gate-ring {
            position: absolute;
            border-radius: 50%;
            border: 2px solid rgba(139, 92, 246, 0.25);
            animation: ringExpand 2s ease-out infinite;
        }
        .gate-ring-1 { inset: -8px; }
        .gate-ring-2 { inset: -16px; animation-delay: 0.5s; }
        @keyframes ringExpand { 0% { transform: scale(0.95); opacity: 0.8; } 100% { transform: scale(1.15); opacity: 0; } }
        .gate-title { font-size: 26px; font-weight: 800; color: var(--text-main); margin-bottom: 8px; }
        .gate-subtitle { color: var(--text-muted); font-size: 14px; margin-bottom: 26px; }
        .gate-hint {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: #f5f3ff;
            border: 1px dashed rgba(139, 92, 246, 0.25);
            border-radius: 16px;
            padding: 16px 18px;
            margin-bottom: 22px;
            color: var(--text-muted);
            font-size: 13px;
            text-align: left;
        }
        .gate-hint-icon { font-size: 22px; flex-shrink: 0; }
        .gate-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: #f5f3ff;
            border: 1px solid rgba(139, 92, 246, 0.12);
            border-radius: 14px;
            padding: 14px 18px;
            color: var(--text-muted);
            font-size: 13px;
            min-height: 50px;
        }
        .gate-back {
            display: inline-block;
            margin-top: 20px;
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: none;
        }
        .gate-back:hover { color: var(--primary); }

        @media (max-width: 640px) {
            .gate-card { padding: 32px 24px; }
        }
    CSS;
}

function pageHead(string $title): void
{
    $manifest = url('manifest.json');
    $sw = url('sw.js');
    echo <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8f7ff">
    <meta name="mobile-web-app-capable" content="yes">
    <title>{$title}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="manifest" href="{$manifest}">
    <style>
HTML;
    echo pageStyles();
    echo <<<HTML
    </style>
</head>
<body>
<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('{$sw}').then(function(reg) {
        reg.update();
    });
}
</script>
HTML;
}

function pageFoot(): void
{
    echo '</body></html>';
}
