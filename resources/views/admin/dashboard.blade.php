@extends('layouts.app')
@section('title', 'Admin Dashboard')

@push('styles')
<style>
    .admin-dashboard { max-width: 1400px; margin: 0 auto; padding: 32px 24px; }

    /* Full-width gradient header */
    .page-header-banner {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        padding: 0; margin-bottom: 32px; position: relative; overflow: hidden;
    }
    .page-header-banner::before {
        content: ''; position: absolute; inset: 0;
        background: var(--theme-pattern) repeat; background-size: 600px;
        opacity: var(--theme-pattern-opacity, 0.04);
        transition: background .3s;
    }
    .page-header-inner {
        max-width: 1400px; margin: 0 auto; padding: 36px 32px;
        position: relative; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;
    }
    .page-header-inner h1 {
        font-size: 28px; font-weight: 800; color: #fff; margin-bottom: 4px;
    }
    .page-header-inner p { font-size: 14px; color: rgba(255,255,255,.65); }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px; margin-bottom: 32px;
    }

    .stat-card {
        background: #fff; border-radius: 20px; padding: 24px;
        border: 1px solid var(--gray-100);
        box-shadow: 0 2px 12px rgba(0,0,0,.06); transition: all .3s;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 28px rgba(0,0,0,.10);
    }

    .stat-icon {
        width: 52px; height: 52px; border-radius: 14px;
        display: flex; align-items: center;
        justify-content: center; font-size: 22px; margin-bottom: 16px;
    }

    .stat-card.users .stat-icon { background: linear-gradient(135deg,#dbeafe,#bfdbfe); color: #2563eb; }
    .stat-card.doctors .stat-icon { background: linear-gradient(135deg,#d1fae5,#a7f3d0); color: #059669; }
    .stat-card.clinics .stat-icon { background: linear-gradient(135deg,#ede9fe,#ddd6fe); color: #7c3aed; }
    .stat-card.articles .stat-icon { background: linear-gradient(135deg,#fee2e2,#fecaca); color: #dc2626; }

    .stat-value { font-size: 34px; font-weight: 800; color: var(--gray-800); margin-bottom: 4px; }
    .stat-label { font-size: 13px; font-weight: 600; color: var(--gray-500); text-transform: uppercase; letter-spacing: .5px; }

    .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .section-card {
        background: #fff; border-radius: 20px; border: 1px solid var(--gray-100);
        box-shadow: 0 2px 12px rgba(0,0,0,.06); padding: 28px;
    }

    .section-header {
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;
        padding-bottom: 16px; border-bottom: 2px solid var(--gray-100);
    }
    .section-header h2 { font-size: 18px; font-weight: 800; color: var(--gray-800); }

    .btn-link {
        font-size: 13px; font-weight: 600; color: var(--teal);
        text-decoration: none;
        display: flex; align-items: center; gap: 6px; transition: color .2s;
    }
    .btn-link:hover { color: var(--teal-dark); }

    .info-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 12px 16px; background: var(--gray-50); border-radius: 12px; margin-bottom: 10px;
    }
    .info-row:last-child { margin-bottom: 0; }
    .info-row-label { font-size: 13px; color: var(--gray-600); font-weight: 500; }
    .info-row-value { font-size: 13px; font-weight: 700; color: var(--gray-800); }

    @media (max-width: 768px) {
        .content-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="page-header-banner" style="padding-top:68px;">
    <div class="page-header-inner">
        <div>
            <h1>🔧 Admin Dashboard</h1>
            <p>Selamat datang di panel admin Vetra</p>
        </div>
    </div>
</div>
<div style="background:var(--gray-50);min-height:100vh;">
    <div class="admin-dashboard">

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card users">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <div class="stat-value" id="totalUsers">-</div>
                <div class="stat-label">Total Pengguna</div>
            </div>
            <div class="stat-card doctors">
                <div class="stat-icon"><i class="fa-solid fa-user-doctor"></i></div>
                <div class="stat-value" id="totalDoctors">-</div>
                <div class="stat-label">Total Dokter</div>
            </div>
            <div class="stat-card clinics">
                <div class="stat-icon"><i class="fa-solid fa-hospital"></i></div>
                <div class="stat-value" id="totalClinics">-</div>
                <div class="stat-label">Total Klinik</div>
            </div>
            <div class="stat-card articles">
                <div class="stat-icon"><i class="fa-solid fa-newspaper"></i></div>
                <div class="stat-value" id="totalArticles">-</div>
                <div class="stat-label">Total Artikel</div>
            </div>
        </div>

        <!-- System Info -->
        <div class="content-grid">
            <div class="section-card">
                <div class="section-header">
                    <h2>📊 System Info</h2>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Laravel Version</span>
                    <span class="info-row-value">{{ app()->version() }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">PHP Version</span>
                    <span class="info-row-value">{{ PHP_VERSION }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Environment</span>
                    <span class="info-row-value">{{ app()->environment() }}</span>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <h2>🔐 Admin Info</h2>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Logged in as</span>
                    <span class="info-row-value" id="adminName">-</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Email</span>
                    <span class="info-row-value" id="adminEmail">-</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Role</span>
                    <span class="info-row-value" style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;padding:4px 14px;border-radius:100px;font-size:12px;">Admin</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const token = localStorage.getItem('vetra_token');
    const user = JSON.parse(localStorage.getItem('vetra_user'));

    // Check authentication and role
    if (!token || !user || user.role !== 'admin') {
        alert('Akses ditolak. Halaman ini hanya untuk admin.');
        window.location.href = '/login';
    }

    // Display admin info
    document.getElementById('adminName').textContent = user.name;
    document.getElementById('adminEmail').textContent = user.email;

    // Load dashboard stats
    async function loadStats() {
        try {
            const res = await fetch('/api/admin/stats', {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            if (res.ok) {
                const data = await res.json();
                console.log('Stats:', data);
                
                document.getElementById('totalUsers').textContent = data.total_users || 0;
                document.getElementById('totalDoctors').textContent = data.total_doctors || 0;
                document.getElementById('totalClinics').textContent = data.total_clinics || 0;
                document.getElementById('totalArticles').textContent = data.total_articles || 0;
            } else {
                console.error('Failed to load stats');
            }
        } catch (error) {
            console.error('Error loading stats:', error);
        }
    }

    // Load stats on page load
    loadStats();
</script>
@endsection
