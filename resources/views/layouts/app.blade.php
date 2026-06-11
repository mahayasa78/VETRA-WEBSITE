<!DOCTYPE html>
<html lang="id">
<head>
    <script>
        (function() {
            try {
                const token = localStorage.getItem('vetra_token');
                const userStr = localStorage.getItem('vetra_user');
                if (token && userStr) {
                    const user = JSON.parse(userStr);
                    if (user && user.role) {
                        document.documentElement.setAttribute('data-role', user.role);
                        return;
                    }
                }
            } catch (e) {
                console.error(e);
            }
            document.documentElement.setAttribute('data-role', 'guest');
        })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Vetra') — Platform Kesehatan Hewan Peliharaan</title>
    <meta name="description" content="@yield('meta_desc', 'Vetra: konsultasi dokter hewan online, booking klinik, artikel kesehatan hewan.')">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --teal:       #0d9488;
            --teal-light: #14b8a6;
            --teal-dark:  #0f766e;
            --teal-pale:  #ccfbf1;
            --teal-50:    #f0fdfa;
            --blue:       #3b82f6;
            --blue-soft:  #eff6ff;
            --coral:      #f97316;
            --coral-dark: #ea580c;
            --white:      #ffffff;
            --gray-50:    #f8fafc;
            --gray-100:   #f1f5f9;
            --gray-200:   #e2e8f0;
            --gray-300:   #cbd5e1;
            --gray-400:   #94a3b8;
            --gray-500:   #64748b;
            --gray-600:   #475569;
            --gray-700:   #334155;
            --gray-800:   #1e293b;
            --gray-900:   #0f172a;
            --radius-sm:  12px;
            --radius:     20px;
            --radius-lg:  28px;
            --radius-xl:  100px;
            --shadow-sm:  0 1px 4px rgba(0,0,0,.06), 0 2px 10px rgba(0,0,0,.04);
            --shadow:     0 2px 8px rgba(0,0,0,.07), 0 4px 24px rgba(0,0,0,.05);
            --shadow-lg:  0 4px 16px rgba(0,0,0,.08), 0 8px 40px rgba(0,0,0,.06);
            --shadow-xl:  0 8px 28px rgba(0,0,0,.09), 0 20px 60px rgba(0,0,0,.07);

            /* Dynamic Theme Variables */
            --body-bg:            var(--white);
            --card-bg:            var(--white);
            --nav-bg:             rgba(255, 255, 255, 0.96);
            --border-color:       var(--gray-200);
            --header-bg:          linear-gradient(135deg, var(--teal-50) 0%, #e0f2fe 60%, var(--gray-50) 100%);
            --theme-pattern:      url('/images/vet_pets_bg.png');
            --theme-pattern-opacity: 0.04;
            --footer-bg:          var(--gray-800);
            --footer-text:        var(--gray-400);
            --footer-icon-bg:     var(--gray-700);
        }

        html[data-role="user"] {
            --teal:       #f97316;
            --teal-light: #fb923c;
            --teal-dark:  #ea580c;
            --teal-pale:  #ffedd5;
            --teal-50:    #fffaf0;
            --body-bg:    #fffdfa;
            --card-bg:    #ffffff;
            --border-color: rgba(249, 115, 22, 0.1);
            --header-bg:  linear-gradient(135deg, #fffaf0 0%, #ffe4e6 60%, #fffdfa 100%);
            --theme-pattern:      url('/images/user_bg.png');
            --theme-pattern-opacity: 0.05;
            --shadow:     0 4px 24px rgba(249, 115, 22, 0.08);
            --shadow-lg:  0 8px 40px rgba(249, 115, 22, 0.12);
            --shadow-xl:  0 20px 60px rgba(249, 115, 22, 0.15);
        }

        html[data-role="doctor"] {
            --teal:       #0284c7;
            --teal-light: #38bdf8;
            --teal-dark:  #0369a1;
            --teal-pale:  #e0f2fe;
            --teal-50:    #f0f9ff;
            --body-bg:    #f8fafc;
            --card-bg:    #ffffff;
            --border-color: rgba(2, 132, 199, 0.1);
            --header-bg:  linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 60%, #f8fafc 100%);
            --theme-pattern:      url('/images/doctor_bg.png');
            --theme-pattern-opacity: 0.045;
            --shadow:     0 4px 24px rgba(2, 132, 199, 0.08);
            --shadow-lg:  0 8px 40px rgba(2, 132, 199, 0.12);
            --shadow-xl:  0 20px 60px rgba(2, 132, 199, 0.15);
        }

        html[data-role="clinic"] {
            --teal:       #4f46e5;
            --teal-light: #6366f1;
            --teal-dark:  #3730a3;
            --teal-pale:  #e0e7ff;
            --teal-50:    #eef2ff;
            --body-bg:    #fbfbfe;
            --card-bg:    #ffffff;
            --border-color: rgba(79, 70, 229, 0.1);
            --header-bg:  linear-gradient(135deg, #eef2ff 0%, #faf5ff 60%, #fbfbfe 100%);
            --theme-pattern:      url('/images/clinic_bg.png');
            --theme-pattern-opacity: 0.045;
            --shadow:     0 4px 24px rgba(79, 70, 229, 0.08);
            --shadow-lg:  0 8px 40px rgba(79, 70, 229, 0.12);
            --shadow-xl:  0 20px 60px rgba(79, 70, 229, 0.15);
        }

        html[data-role="admin"] {
            --teal:       #06b6d4;
            --teal-light: #22d3ee;
            --teal-dark:  #0891b2;
            --teal-pale:  rgba(6, 182, 212, 0.15);
            --teal-50:    rgba(6, 182, 212, 0.05);
            --body-bg:    #0f172a;
            --card-bg:    #1e293b;
            --nav-bg:     rgba(15, 23, 42, 0.95);
            --border-color: rgba(6, 182, 212, 0.2);
            --header-bg:  linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            --theme-pattern:      url('/images/admin_bg.png');
            --theme-pattern-opacity: 0.08;
            --footer-bg:  #020617;
            --footer-text: #94a3b8;
            --footer-icon-bg: #1e293b;
            
            --white:      #1e293b;
            --gray-50:    #090d16;
            --gray-100:   #1e293b;
            --gray-200:   #334155;
            --gray-300:   #475569;
            --gray-400:   #64748b;
            --gray-500:   #94a3b8;
            --gray-600:   #cbd5e1;
            --gray-700:   #e2e8f0;
            --gray-800:   #f1f5f9;
            --gray-900:   #f8fafc;
            --shadow:     0 4px 24px rgba(6, 182, 212, 0.15);
            --shadow-lg:  0 8px 40px rgba(6, 182, 212, 0.22);
            --shadow-xl:  0 20px 60px rgba(6, 182, 212, 0.25);
        }

        html { scroll-behavior: smooth; }
        body {
            font-family: 'Poppins', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background: var(--body-bg);
            color: var(--gray-900);
            overflow-x: hidden;
            position: relative;
            min-height: 100vh;
            line-height: 1.6;
            transition: background-color .3s, color .3s;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: var(--theme-pattern);
            background-size: 700px;
            background-repeat: repeat;
            opacity: var(--theme-pattern-opacity, 0.04);
            pointer-events: none;
            z-index: -1;
            transition: opacity .3s, background-image .3s;
        }
        a { text-decoration:none; }
        img { max-width:100%; display:block; }
        ul { list-style:none; }


        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 999;
            background: var(--nav-bg); backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-color); transition: all .3s;
        }
        .navbar.scrolled { box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .nav-inner {
            width: 100%;
            max-width: 100%;
            padding: 0 40px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 800;
            color: var(--teal);
        }
        .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--teal), var(--teal-dark));
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(13,148,136,.3);
            flex-shrink: 0;
        }
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .nav-menu a {
            color: var(--gray-600);
            font-weight: 600;
            font-size: 15px;
            padding: 10px 18px;
            border-radius: 12px;
            transition: all .2s;
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }
        .nav-menu a i {
            font-size: 14px;
            margin-right: 0 !important;
        }
        .nav-menu a:hover {
            background: var(--teal-pale);
            color: var(--teal);
        }
        .nav-menu a.active {
            color: var(--teal);
            font-weight: 700;
            background: var(--teal-pale);
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .btn-login {
            padding: 10px 22px;
            border-radius: var(--radius-xl);
            font-weight: 600;
            font-size: 14px;
            border: 2px solid var(--teal);
            color: var(--teal);
            transition: all .25s;
        }
        .btn-login:hover {
            background: var(--teal-pale);
            color: var(--teal-dark);
            border-color: var(--teal-dark);
        }
        .btn-register {
            padding: 10px 24px;
            border-radius: var(--radius-xl);
            font-weight: 600;
            font-size: 14px;
            background: linear-gradient(135deg, var(--teal), var(--teal-dark));
            color: #fff;
            transition: all .25s;
            box-shadow: 0 4px 14px rgba(13,148,136,.35);
            letter-spacing: .2px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(13,148,136,.45);
            filter: brightness(1.05);
        }
        .hamburger {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
        }
        .hamburger span {
            display: block;
            width: 22px;
            height: 2px;
            background: var(--gray-700);
            margin: 5px 0;
            border-radius: 2px;
            transition: all .3s;
        }
        .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        /* ===== PROFILE DROPDOWN ===== */
        .profile-menu-container {
            position: relative;
        }
        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px;
            border-radius: 12px;
            color: var(--gray-700);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
            background: transparent;
            border: none;
            user-select: none;
            font-family: inherit;
        }
        .profile-trigger:hover, .profile-menu-container.active .profile-trigger {
            background: var(--teal-pale);
            color: var(--teal);
        }
        .profile-trigger img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--teal);
            transition: transform 0.2s;
        }
        .profile-trigger:hover img {
            transform: scale(1.05);
        }
        .profile-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 240px;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            opacity: 0;
            transform: translateY(8px) scale(0.95);
            pointer-events: none;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 1000;
            overflow: hidden;
            padding: 6px 0;
        }
        .profile-menu-container.active .profile-dropdown {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .dropdown-header {
            padding: 12px 16px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .dropdown-user-name {
            font-weight: 700;
            color: var(--gray-800);
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dropdown-user-email {
            font-size: 12px;
            color: var(--gray-500);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dropdown-role-badge {
            display: inline-block;
            align-self: flex-start;
            margin-top: 6px;
            padding: 3px 8px;
            border-radius: 100px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: var(--teal-pale);
            color: var(--teal-dark);
            border: 1px solid rgba(13,148,136,.15);
        }
        .dropdown-divider {
            height: 1px;
            background: var(--border-color);
            margin: 6px 0;
        }
        .dropdown-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            margin: 2px 8px;
            border-radius: 10px;
            color: var(--gray-700);
            font-weight: 600;
            font-size: 13.5px;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
        }
        .dropdown-link i {
            font-size: 14px;
            color: var(--gray-400);
            width: 18px;
            text-align: center;
            transition: color 0.2s;
        }
        .dropdown-link:hover {
            background: var(--teal-pale);
            color: var(--teal);
        }
        .dropdown-link:hover i {
            color: var(--teal);
        }
        .dropdown-link.logout-btn {
            color: var(--coral);
            width: calc(100% - 16px);
            box-sizing: border-box;
            background: transparent;
            border: none;
            font-family: inherit;
        }
        .dropdown-link.logout-btn i {
            color: var(--coral);
        }
        .dropdown-link.logout-btn:hover {
            background: #fef2f2;
            color: var(--coral-dark);
        }
        .dropdown-link.logout-btn:hover i {
            color: var(--coral-dark);
        }

        /* Mobile Menu */
        .mobile-menu {
            display: none; position: fixed; top: 72px; left: 0; right: 0; z-index: 998;
            background: var(--card-bg); border-bottom: 1px solid var(--border-color);
            padding: 12px 24px 20px; box-shadow: var(--shadow); transition: all .3s;
        }
        .mobile-menu.open { display: block; }
        .mobile-menu a {
            display: block; padding: 13px 0; font-size: 15px; font-weight: 500;
            color: var(--gray-700); border-bottom: 1px solid var(--border-color);
        }
        .mobile-menu a.active { color: var(--teal); font-weight: 700; }
        .mobile-menu a:last-of-type { border-bottom: none; }
        .mobile-actions { display: flex; gap: 10px; margin-top: 16px; }
        .mobile-actions a {
            flex: 1; text-align: center; padding: 12px; border-radius: 12px;
            font-weight: 600; font-size: 14px; border: none;
        }
        .mobile-actions .m-login { border: 2px solid var(--teal); color: var(--teal); }
        .mobile-actions .m-register { background: var(--teal); color: #fff; }

        /* ===== PAGE WRAPPER ===== */
        .page-content { padding-top: 72px; min-height: calc(100vh - 72px); }

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: var(--header-bg);
            padding: 72px 24px 64px; position: relative; overflow: hidden; transition: background .3s;
        }
        .page-header::before {
            content: ''; position: absolute; top: -120px; right: -100px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(13,148,136,.09) 0%, transparent 65%);
            border-radius: 50%; pointer-events: none; z-index: 0;
        }
        .page-header::after {
            content: ''; position: absolute; bottom: -80px; left: -60px;
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(13,148,136,.06) 0%, transparent 65%);
            border-radius: 50%; pointer-events: none; z-index: 0;
        }
        .page-header-bg-pattern {
            position: absolute; inset: 0;
            background-image: var(--theme-pattern);
            background-size: 600px;
            background-repeat: repeat;
            opacity: var(--theme-pattern-opacity, 0.035);
            pointer-events: none; z-index: 0;
            transition: background-image .3s;
        }
        .page-header-inner { max-width: 1200px; margin: 0 auto; position: relative; z-index: 1; }
        .page-header-tag {
            display: inline-flex; align-items: center; gap: 7px;
            background: var(--teal-pale); color: var(--teal-dark);
            padding: 6px 16px; border-radius: 100px; font-size: 12px; font-weight: 700;
            letter-spacing: .5px; text-transform: uppercase; margin-bottom: 16px;
            border: 1px solid rgba(13,148,136,.2);
        }
        .page-header h1 { 
            font-size: 42px; font-weight: 700; color: var(--gray-800); 
            margin-bottom: 12px; line-height: 1.2; letter-spacing: -0.5px; 
        }
        .page-header p { 
            font-size: 17px; color: var(--gray-500); max-width: 580px; 
            line-height: 1.75; font-weight: 400; 
        }

        /* ===== SECTION COMMONS ===== */
        .container { max-width: 1200px; margin: 0 auto; }
        section { padding: 80px 24px; }
        .section-tag {
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--teal-dark); font-weight: 700; font-size: 12px;
            letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 14px;
            background: var(--teal-pale);
            padding: 6px 16px; border-radius: 100px;
            border: 1px solid rgba(13,148,136,.2);
        }
        .section-title { 
            font-size: 34px; font-weight: 700; color: var(--gray-800); 
            margin-bottom: 14px; line-height: 1.25; letter-spacing: -0.3px;
        }
        .section-sub { font-size: 16px; color: var(--gray-500); line-height: 1.75; font-weight: 400; }

        /* ===== FOOTER ===== */
        footer { background: var(--footer-bg); color: var(--footer-text); padding: 72px 24px 36px; transition: all .3s; }
        .footer-inner { max-width: 1200px; margin: 0 auto; }
        .footer-top { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 48px; margin-bottom: 56px; }
        .footer-brand .logo { color: #fff; margin-bottom: 16px; }
        .footer-brand p { font-size: 14px; line-height: 1.8; max-width: 280px; color: var(--gray-400); }
        .footer-col h4 { font-size: 13px; font-weight: 700; color: #fff; margin-bottom: 18px; letter-spacing: 1px; text-transform: uppercase; }
        .footer-col ul li { margin-bottom: 12px; }
        .footer-col ul li a { font-size: 14px; color: var(--gray-400); transition: all .2s; }
        .footer-col ul li a:hover { color: var(--teal-light); padding-left: 4px; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.07); padding-top: 32px;
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
        }
        .footer-bottom p { font-size: 13px; }
        .footer-social { display: flex; gap: 10px; }
        .footer-social a {
            width: 40px; height: 40px; border-radius: 12px; background: var(--footer-icon-bg);
            display: flex; align-items: center; justify-content: center;
            color: var(--footer-text); font-size: 15px; transition: all .25s;
        }
        .footer-social a:hover { background: var(--teal); color: #fff; transform: translateY(-2px); }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background: linear-gradient(135deg, var(--teal) 0%, var(--teal-dark) 100%);
            color: #fff; padding: 13px 28px; border-radius: var(--radius);
            font-weight: 600; font-size: 15px; display: inline-flex; align-items: center; gap: 8px;
            box-shadow: 0 4px 14px rgba(0,0,0,.12), 0 2px 6px rgba(13,148,136,.25);
            transition: all .25s; border: none; cursor: pointer; letter-spacing: .2px;
        }
        .btn-primary:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 24px rgba(0,0,0,.14), 0 4px 12px rgba(13,148,136,.35); 
            filter: brightness(1.06);
        }
        .btn-ghost {
            background: var(--card-bg); color: var(--teal); padding: 13px 28px; border-radius: var(--radius);
            font-weight: 600; font-size: 15px; border: 2px solid var(--teal); 
            transition: all .25s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-ghost:hover { background: var(--teal); color: #fff; transform: translateY(-2px); }
        .btn-pill {
            border-radius: var(--radius-xl) !important;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state { text-align: center; padding: 72px 24px; color: var(--gray-400); }
        .empty-state i { font-size: 52px; margin-bottom: 18px; opacity: .35; display: block; }
        .empty-state p { font-size: 16px; margin-bottom: 20px; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1140px) {
            .nav-menu, .nav-actions { display: none; }
            .hamburger { display: block; }
        }
        @media (max-width: 1024px) {
            .footer-top { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .page-header h1 { font-size: 28px; }
            .section-title { font-size: 24px; }
            .footer-top { grid-template-columns: 1fr; gap: 28px; }
            .footer-bottom { flex-direction: column; text-align: center; }
        }

        /* Dynamic Admin Card, Modal, and Table Overrides */
        html[data-role="admin"] .profile-card,
        html[data-role="admin"] .booking-card,
        html[data-role="admin"] .card,
        html[data-role="admin"] .chat-container,
        html[data-role="admin"] .chat-sidebar,
        html[data-role="admin"] .chat-area,
        html[data-role="admin"] .chat-input,
        html[data-role="admin"] .message-bubble.incoming,
        html[data-role="admin"] .modal-content,
        html[data-role="admin"] .modal-box,
        html[data-role="admin"] .modal-body,
        html[data-role="admin"] .table-responsive,
        html[data-role="admin"] table,
        html[data-role="admin"] th,
        html[data-role="admin"] td,
        html[data-role="admin"] input,
        html[data-role="admin"] select,
        html[data-role="admin"] textarea,
        html[data-role="admin"] .empty-state,
        html[data-role="admin"] .doctor-item,
        html[data-role="admin"] .pet-item,
        html[data-role="admin"] .stat-card,
        html[data-role="admin"] .filter-bar,
        html[data-role="admin"] .filter-tab,
        html[data-role="admin"] .search-box,
        html[data-role="admin"] .how-tab,
        html[data-role="admin"] .how-tabs,
        html[data-role="admin"] .feat-card,
        html[data-role="admin"] .about-section,
        html[data-role="admin"] .features-section,
        html[data-role="admin"] .how-section,
        html[data-role="admin"] .dashboard-card,
        html[data-role="admin"] .quick-actions,
        html[data-role="admin"] .action-btn,
        html[data-role="admin"] .info-item,
        html[data-role="admin"] .section-card,
        html[data-role="admin"] .clinic-card,
        html[data-role="admin"] .doctor-card,
        html[data-role="admin"] .doc-card,
        html[data-role="admin"] .article-card,
        html[data-role="admin"] .contact-card,
        html[data-role="admin"] .contact-info,
        html[data-role="admin"] .form-card,
        html[data-role="admin"] .pet-card-wrapper,
        html[data-role="admin"] .booking-item,
        html[data-role="admin"] .schedule-card,
        html[data-role="admin"] .panel,
        html[data-role="admin"] .panel-header,
        html[data-role="admin"] .panel-body,
        html[data-role="admin"] .list-group-item,
        html[data-role="admin"] .dropdown-menu,
        html[data-role="admin"] .admin-card,
        html[data-role="admin"] .card-body,
        html[data-role="admin"] .card-header,
        html[data-role="admin"] .card-footer {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            border-color: rgba(6, 182, 212, 0.2) !important;
        }

        html[data-role="admin"] .search-box input {
            color: #f8fafc !important;
        }

        html[data-role="admin"] .section-divider .line {
            background: rgba(6, 182, 212, 0.2) !important;
        }

        html[data-role="admin"] .modal-close {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
            border-color: rgba(6, 182, 212, 0.2) !important;
        }

        html[data-role="admin"] .modal-clinic-hero,
        html[data-role="admin"] .modal-doc-hero {
            background: linear-gradient(135deg, #0f172a, #1e293b) !important;
            border-bottom: 1px solid rgba(6, 182, 212, 0.2) !important;
        }

        html[data-role="admin"] .modal-doc-big-ava {
            border-color: rgba(6, 182, 212, 0.3) !important;
        }

        html[data-role="admin"] .modal-doc-item {
            background: #1e293b !important;
            border-color: rgba(6, 182, 212, 0.2) !important;
        }

        html[data-role="admin"] .modal-doc-item:hover {
            background: rgba(6, 182, 212, 0.1) !important;
            border-color: #06b6d4 !important;
        }

        html[data-role="admin"] .modal-cta .cta-secondary {
            background: #0f172a !important;
            color: #cbd5e1 !important;
            border-color: rgba(6, 182, 212, 0.2) !important;
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="logo">
            <div class="logo-icon"><i class="fa-solid fa-paw"></i></div>
            Vetra
        </a>
        <div class="nav-menu" id="navMenu">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" id="dashboardLink">
                <i class="fa-solid fa-house" style="margin-right:5px;font-size:12px;"></i>Dashboard
            </a>
            <a href="{{ route('klinik') }}" class="{{ request()->routeIs('klinik') ? 'active' : '' }}">
                <i class="fa-solid fa-hospital" style="margin-right:5px;font-size:12px;"></i>Klinik & Dokter
            </a>
            <a href="{{ route('artikel') }}" class="{{ request()->routeIs('artikel') ? 'active' : '' }}">
                <i class="fa-solid fa-newspaper" style="margin-right:5px;font-size:12px;"></i>Artikel
            </a>
            <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope" style="margin-right:5px;font-size:12px;"></i>Kontak
            </a>
        </div>
        <div class="nav-actions" id="navActions">
            <a href="{{ route('login') }}" class="btn-login">Masuk</a>
            <a href="{{ route('register') }}" class="btn-register">Daftar Gratis</a>
        </div>
        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" onclick="closeMobile()" id="mobileDashboardLink">Dashboard</a>
    <a href="{{ route('klinik') }}" class="{{ request()->routeIs('klinik') ? 'active' : '' }}" onclick="closeMobile()">Klinik & Dokter</a>
    <a href="{{ route('artikel') }}" class="{{ request()->routeIs('artikel') ? 'active' : '' }}" onclick="closeMobile()">Artikel</a>
    <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}" onclick="closeMobile()">Kontak</a>
    <div class="mobile-actions">
        <a href="{{ route('login') }}" class="m-login">Masuk</a>
        <a href="{{ route('register') }}" class="m-register">Daftar</a>
    </div>
</div>

<div class="page-content">
    @yield('content')
</div>

<!-- FOOTER -->
<footer>
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="logo" style="color:#fff;">
                    <div class="logo-icon" style="background:rgba(255,255,255,.15);"><i class="fa-solid fa-paw"></i></div>
                    Vetra
                </a>
                <p>Platform kesehatan hewan peliharaan terpercaya di Indonesia. Menghubungkan pemilik hewan dengan dokter dan klinik terbaik.</p>
            </div>
            <div class="footer-col">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Dashboard</a></li>
                    <li><a href="{{ route('klinik') }}">Klinik & Dokter</a></li>
                    <li><a href="{{ route('artikel') }}">Artikel Kesehatan</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Akun</h4>
                <ul>
                    <li><a href="{{ route('login') }}">Masuk</a></li>
                    <li><a href="{{ route('register') }}">Daftar Gratis</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Bantuan</h4>
                <ul>
                    <li><a href="{{ route('kontak') }}">Hubungi Kami</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                    <li><a href="#">Syarat & Ketentuan</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} Vetra. Hak cipta dilindungi undang-undang.</p>
            <div class="footer-social">
                <a href="#" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" title="Twitter/X"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
    </div>
</footer>

<script>
    // Navbar scroll
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', window.scrollY > 20));

    // Hamburger
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('open');
        mobileMenu.classList.toggle('open');
    });
    function closeMobile() {
        hamburger.classList.remove('open');
        mobileMenu.classList.remove('open');
    }

    // Auth state & Dynamic Menu - IMPROVED VERSION
    document.addEventListener('DOMContentLoaded', function() {
        const token = localStorage.getItem('vetra_token');
        const userStr = localStorage.getItem('vetra_user');
               if (token && userStr) {
            try {
                const user = JSON.parse(userStr);
                const navMenu = document.querySelector('.nav-menu');
                const navActions = document.getElementById('navActions');
                const mobileMenu = document.getElementById('mobileMenu');
                
                // Update Dashboard link based on role
                let dashboardUrl = '/';
                let roleText = 'User';
                
                if (user.role === 'user') {
                    dashboardUrl = '/';
                    roleText = 'Pemilik Hewan';
                } else if (user.role === 'doctor') {
                    dashboardUrl = '/doctor/dashboard';
                    roleText = 'Dokter Hewan';
                } else if (user.role === 'clinic') {
                    dashboardUrl = '/clinic/dashboard';
                    roleText = 'Klinik Partner';
                } else if (user.role === 'admin') {
                    dashboardUrl = '/admin/dashboard';
                    roleText = 'Administrator';
                }
                
                // Build desktop horizontal menu dynamically
                if (navMenu) {
                    let navMenuHtml = '';
                    
                    if (user.role === 'user') {
                        navMenuHtml = `
                            <a href="/" class="${window.location.pathname === '/' ? 'active' : ''}">
                                <i class="fa-solid fa-house" style="margin-right:5px;font-size:12px;"></i>Dashboard
                            </a>
                            <a href="/klinik" class="${(window.location.pathname.startsWith('/klinik') || window.location.pathname.startsWith('/booking')) ? 'active' : ''}">
                                <i class="fa-solid fa-hospital" style="margin-right:5px;font-size:12px;"></i>Klinik & Dokter
                            </a>
                            <a href="/artikel" class="${window.location.pathname.startsWith('/artikel') ? 'active' : ''}">
                                <i class="fa-solid fa-newspaper" style="margin-right:5px;font-size:12px;"></i>Artikel
                            </a>
                            <a href="/kontak" class="${window.location.pathname.startsWith('/kontak') ? 'active' : ''}">
                                <i class="fa-solid fa-envelope" style="margin-right:5px;font-size:12px;"></i>Kontak
                            </a>
                            <a href="/my-pets" class="${window.location.pathname === '/my-pets' ? 'active' : ''}">
                                <i class="fa-solid fa-dog" style="margin-right:5px;font-size:12px;"></i>Hewan Saya
                            </a>
                            <a href="/my-bookings" class="${window.location.pathname === '/my-bookings' ? 'active' : ''}">
                                <i class="fa-solid fa-calendar-check" style="margin-right:5px;font-size:12px;"></i>Booking Saya
                            </a>
                            <a href="/chatbot" class="${window.location.pathname === '/chatbot' ? 'active' : ''}">
                                <i class="fa-solid fa-robot" style="margin-right:5px;font-size:12px;"></i>AI Chatbot
                            </a>
                            <a href="/chat" class="${window.location.pathname === '/chat' ? 'active' : ''}">
                                <i class="fa-solid fa-comments" style="margin-right:5px;font-size:12px;"></i>Konsultasi
                            </a>
                        `;
                    } else if (user.role === 'doctor') {
                        navMenuHtml = `
                            <a href="/doctor/dashboard" class="${window.location.pathname === '/doctor/dashboard' ? 'active' : ''}">
                                <i class="fa-solid fa-house" style="margin-right:5px;font-size:12px;"></i>Dashboard
                            </a>
                            <a href="/artikel" class="${window.location.pathname.startsWith('/artikel') ? 'active' : ''}">
                                <i class="fa-solid fa-newspaper" style="margin-right:5px;font-size:12px;"></i>Artikel
                            </a>
                            <a href="/kontak" class="${window.location.pathname.startsWith('/kontak') ? 'active' : ''}">
                                <i class="fa-solid fa-envelope" style="margin-right:5px;font-size:12px;"></i>Kontak
                            </a>
                            <a href="/doctor/schedules" class="${window.location.pathname.startsWith('/doctor/schedules') ? 'active' : ''}">
                                <i class="fa-solid fa-calendar-alt" style="margin-right:5px;font-size:12px;"></i>Jadwal Pasien
                            </a>
                            <a href="/doctor/chat" class="${window.location.pathname.startsWith('/doctor/chat') ? 'active' : ''}">
                                <i class="fa-solid fa-comments" style="margin-right:5px;font-size:12px;"></i>Chat Pasien
                            </a>
                        `;
                    } else if (user.role === 'clinic') {
                        navMenuHtml = `
                            <a href="/clinic/dashboard" class="${window.location.pathname === '/clinic/dashboard' ? 'active' : ''}">
                                <i class="fa-solid fa-house" style="margin-right:5px;font-size:12px;"></i>Dashboard
                            </a>
                            <a href="/artikel" class="${window.location.pathname.startsWith('/artikel') ? 'active' : ''}">
                                <i class="fa-solid fa-newspaper" style="margin-right:5px;font-size:12px;"></i>Artikel
                            </a>
                            <a href="/kontak" class="${window.location.pathname.startsWith('/kontak') ? 'active' : ''}">
                                <i class="fa-solid fa-envelope" style="margin-right:5px;font-size:12px;"></i>Kontak
                            </a>
                            <a href="/clinic/bookings" class="${window.location.pathname.startsWith('/clinic/bookings') ? 'active' : ''}">
                                <i class="fa-solid fa-calendar-days" style="margin-right:5px;font-size:12px;"></i>Booking
                            </a>
                            <a href="/clinic/doctors" class="${window.location.pathname.startsWith('/clinic/doctors') ? 'active' : ''}">
                                <i class="fa-solid fa-user-doctor" style="margin-right:5px;font-size:12px;"></i>Dokter Kami
                            </a>
                        `;
                    } else if (user.role === 'admin') {
                        navMenuHtml = `
                            <a href="/admin/dashboard" class="${window.location.pathname === '/admin/dashboard' ? 'active' : ''}">
                                <i class="fa-solid fa-house" style="margin-right:5px;font-size:12px;"></i>Dashboard
                            </a>
                            <a href="/admin/users" class="${window.location.pathname.startsWith('/admin/users') ? 'active' : ''}">
                                <i class="fa-solid fa-users" style="margin-right:5px;font-size:12px;"></i>Kelola User
                            </a>
                            <a href="/admin/articles" class="${window.location.pathname.startsWith('/admin/articles') ? 'active' : ''}">
                                <i class="fa-solid fa-newspaper" style="margin-right:5px;font-size:12px;"></i>Kelola Artikel
                            </a>
                            <a href="/admin/messages" class="${window.location.pathname.startsWith('/admin/messages') ? 'active' : ''}">
                                <i class="fa-solid fa-envelope" style="margin-right:5px;font-size:12px;"></i>Pesan Masuk
                            </a>
                        `;
                    }
                    
                    navMenu.innerHTML = navMenuHtml;
                }
                
                // Build dropdown links based on role (only Profile Saya for non-admin)
                let dropdownLinksHtml = '';
                if (user.role !== 'admin') {
                    dropdownLinksHtml = `
                        <a href="/profile" class="dropdown-link"><i class="fa-solid fa-user"></i>Profil Saya</a>
                    `;
                }
                
                // Update nav actions dengan profile dropdown
                if (navActions) {
                    const profilePic = user.profile_pic 
                        ? `<img src="${(user.profile_pic.startsWith('http') || user.profile_pic.startsWith('/')) ? user.profile_pic : '/storage/' + user.profile_pic}" alt="${user.name}">`
                        : '<i class="fa-solid fa-user-circle" style="font-size:32px;color:var(--teal);"></i>';
                    
                    navActions.innerHTML = `
                        <div class="profile-menu-container" id="profileMenuContainer">
                            <button class="profile-trigger" id="profileTrigger">
                                ${profilePic}
                                <span>${user.name}</span>
                                <i class="fa-solid fa-chevron-down" style="font-size:10px;margin-left:2px;color:var(--gray-500);pointer-events:none;"></i>
                            </button>
                            <div class="profile-dropdown">
                                <div class="dropdown-header">
                                    <span class="dropdown-user-name">${user.name}</span>
                                    <span class="dropdown-user-email">${user.email}</span>
                                    <span class="dropdown-role-badge">${roleText}</span>
                                </div>
                                <div class="dropdown-divider"></div>
                                ${dropdownLinksHtml}
                                ${dropdownLinksHtml ? '<div class="dropdown-divider"></div>' : ''}
                                <button class="dropdown-link logout-btn" onclick="logout()">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <span>Keluar</span>
                                </button>
                            </div>
                        </div>`;
                }
                
                // Toggle dropdown menu logic
                document.addEventListener('click', function(e) {
                    const container = document.getElementById('profileMenuContainer');
                    const trigger = document.getElementById('profileTrigger');
                    if (container && trigger) {
                        if (trigger.contains(e.target)) {
                            container.classList.toggle('active');
                        } else if (!container.contains(e.target)) {
                            container.classList.remove('active');
                        }
                    }
                });
                
                // Update mobile menu structure
                if (mobileMenu) {
                    const profilePicMobile = user.profile_pic 
                        ? `<img src="${(user.profile_pic.startsWith('http') || user.profile_pic.startsWith('/')) ? user.profile_pic : '/storage/' + user.profile_pic}" alt="${user.name}" style="width:24px;height:24px;border-radius:50%;object-fit:cover;border:1.5px solid var(--teal);">`
                        : '<i class="fa-solid fa-user-circle" style="font-size:24px;color:var(--teal);"></i>';
                    
                    let mobileHtml = `
                        <a href="${dashboardUrl}" class="${window.location.pathname === dashboardUrl ? 'active' : ''}" onclick="closeMobile()">Dashboard</a>
                    `;
                    
                    if (user.role === 'user') {
                        mobileHtml += `
                            <a href="/klinik" class="${(window.location.pathname.startsWith('/klinik') || window.location.pathname.startsWith('/booking')) ? 'active' : ''}" onclick="closeMobile()">Klinik & Dokter</a>
                            <a href="/artikel" class="${window.location.pathname.startsWith('/artikel') ? 'active' : ''}" onclick="closeMobile()">Artikel</a>
                            <a href="/kontak" class="${window.location.pathname.startsWith('/kontak') ? 'active' : ''}" onclick="closeMobile()">Kontak</a>
                            <div style="margin: 12px 0; border-top: 1px solid var(--border-color);"></div>
                            <div style="font-size: 11px; font-weight: 700; color: var(--gray-400); text-transform: uppercase; letter-spacing: 1px; padding: 4px 0;">Portal Saya</div>
                            <a href="/my-pets" class="${window.location.pathname === '/my-pets' ? 'active' : ''}" onclick="closeMobile()">Hewan Saya</a>
                            <a href="/my-bookings" class="${window.location.pathname === '/my-bookings' ? 'active' : ''}" onclick="closeMobile()">Booking Saya</a>
                            <a href="/chatbot" class="${window.location.pathname === '/chatbot' ? 'active' : ''}" onclick="closeMobile()">AI Chatbot</a>
                            <a href="/chat" class="${window.location.pathname === '/chat' ? 'active' : ''}" onclick="closeMobile()">Konsultasi Online</a>
                        `;
                    } else if (user.role === 'doctor') {
                        mobileHtml += `
                            <a href="/artikel" class="${window.location.pathname.startsWith('/artikel') ? 'active' : ''}" onclick="closeMobile()">Artikel</a>
                            <a href="/kontak" class="${window.location.pathname.startsWith('/kontak') ? 'active' : ''}" onclick="closeMobile()">Kontak</a>
                            <div style="margin: 12px 0; border-top: 1px solid var(--border-color);"></div>
                            <div style="font-size: 11px; font-weight: 700; color: var(--gray-400); text-transform: uppercase; letter-spacing: 1px; padding: 4px 0;">Portal Dokter</div>
                            <a href="/doctor/schedules" class="${window.location.pathname.startsWith('/doctor/schedules') ? 'active' : ''}" onclick="closeMobile()">Jadwal Pasien</a>
                            <a href="/doctor/chat" class="${window.location.pathname.startsWith('/doctor/chat') ? 'active' : ''}" onclick="closeMobile()">Chat Pasien</a>
                        `;
                    } else if (user.role === 'clinic') {
                        mobileHtml += `
                            <a href="/artikel" class="${window.location.pathname.startsWith('/artikel') ? 'active' : ''}" onclick="closeMobile()">Artikel</a>
                            <a href="/kontak" class="${window.location.pathname.startsWith('/kontak') ? 'active' : ''}" onclick="closeMobile()">Kontak</a>
                            <div style="margin: 12px 0; border-top: 1px solid var(--border-color);"></div>
                            <div style="font-size: 11px; font-weight: 700; color: var(--gray-400); text-transform: uppercase; letter-spacing: 1px; padding: 4px 0;">Portal Klinik</div>
                            <a href="/clinic/bookings" class="${window.location.pathname.startsWith('/clinic/bookings') ? 'active' : ''}" onclick="closeMobile()">Booking</a>
                            <a href="/clinic/doctors" class="${window.location.pathname.startsWith('/clinic/doctors') ? 'active' : ''}" onclick="closeMobile()">Dokter Kami</a>
                        `;
                    } else if (user.role === 'admin') {
                        mobileHtml += `
                            <div style="margin: 12px 0; border-top: 1px solid var(--border-color);"></div>
                            <div style="font-size: 11px; font-weight: 700; color: var(--gray-400); text-transform: uppercase; letter-spacing: 1px; padding: 4px 0;">Portal Admin</div>
                            <a href="/admin/users" class="${window.location.pathname.startsWith('/admin/users') ? 'active' : ''}" onclick="closeMobile()">Kelola User</a>
                            <a href="/admin/articles" class="${window.location.pathname.startsWith('/admin/articles') ? 'active' : ''}" onclick="closeMobile()">Kelola Artikel</a>
                            <a href="/admin/messages" class="${window.location.pathname.startsWith('/admin/messages') ? 'active' : ''}" onclick="closeMobile()">Pesan Masuk</a>
                        `;
                    }
                    
                    // Add mobile actions (profile and logout)
                    mobileHtml += `
                        <div class="mobile-actions">
                            ${user.role !== 'admin' ? `
                            <a href="/profile" class="m-login" style="display:flex;align-items:center;justify-content:center;gap:6px;" onclick="closeMobile()">
                                ${profilePicMobile} Profil Saya
                            </a>
                            ` : `
                            <div style="flex:1;padding:12px;background:var(--gray-100);border-radius:10px;display:flex;align-items:center;justify-content:center;gap:6px;color:var(--gray-700);font-weight:600;font-size:14px;">
                                ${profilePicMobile} ${user.name}
                            </div>
                            `}
                            <button onclick="logout()" class="m-register" style="border:none;cursor:pointer;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:6px;flex:1;">
                                <i class="fa-solid fa-right-from-bracket"></i> Keluar
                            </button>
                        </div>
                    `;
                    
                    mobileMenu.innerHTML = mobileHtml;
                }
            } catch (error) {
                console.error('Error parsing user data:', error);
            }
        }
    });
    
    // Logout function
    // ── Global auth-aware fetch ──────────────────────────────────────────────
    // Wraps fetch() so that a 401 (token expired) is handled transparently:
    //   1. Try to refresh the token via POST /api/auth/refresh
    //   2. If refresh succeeds → update localStorage & retry original request
    //   3. If refresh fails   → clear session & redirect to /login
    let _refreshing = null; // deduplicate concurrent refresh calls

    async function authFetch(url, options = {}) {
        let token = localStorage.getItem('vetra_token');

        // Merge auth header
        const buildOpts = (t) => ({
            ...options,
            headers: {
                'Accept': 'application/json',
                ...(options.headers || {}),
                'Authorization': 'Bearer ' + t,
            },
        });

        let res = await fetch(url, buildOpts(token));

        if (res.status !== 401) return res;

        // ── 401: attempt token refresh ──────────────────────────────────────
        if (!_refreshing) {
            _refreshing = fetch('/api/auth/refresh', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token,
                },
            }).then(async (r) => {
                if (r.ok) {
                    const data = await r.json();
                    const newToken = data.access_token || data.token;
                    if (newToken) {
                        localStorage.setItem('vetra_token', newToken);
                        return newToken;
                    }
                }
                // Refresh failed – force logout
                localStorage.removeItem('vetra_token');
                localStorage.removeItem('vetra_user');
                window.location.href = '/login';
                return null;
            }).finally(() => { _refreshing = null; });
        }

        const newToken = await _refreshing;
        if (!newToken) return new Response(null, { status: 401 });

        // Retry original request with new token
        return fetch(url, buildOpts(newToken));
    }
    // ── End authFetch ────────────────────────────────────────────────────────

    function logout() {
        if (confirm('Yakin ingin keluar?')) {
            const token = localStorage.getItem('vetra_token');
            if (token) {
                fetch('/api/auth/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                }).finally(() => {
                    localStorage.removeItem('vetra_token');
                    localStorage.removeItem('vetra_user');
                    window.location.href = '/';
                });
            } else {
                localStorage.removeItem('vetra_token');
                localStorage.removeItem('vetra_user');
                window.location.href = '/';
            }
        }
    }
</script>
@stack('scripts')
</body>
</html>
