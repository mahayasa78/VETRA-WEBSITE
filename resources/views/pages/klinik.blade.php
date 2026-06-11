@extends('layouts.app')
@section('title', 'Klinik & Dokter')
@section('meta_desc', 'Temukan klinik hewan terpercaya dan dokter spesialis yang bergabung dengan jaringan Vetra.')

@push('styles')
<style>
    /* ===== PAGE HERO ===== */
    .klinik-hero {
        background: linear-gradient(135deg, #0a1628 0%, #0f2744 40%, #0d4a3e 100%);
        padding: 72px 24px 64px; position: relative; overflow: hidden;
    }
    .klinik-hero::before {
        content: ''; position: absolute; inset: 0;
        background-image:
            radial-gradient(circle at 20% 30%, rgba(13,148,136,.18) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(59,130,246,.12) 0%, transparent 50%);
        pointer-events: none;
    }
    .klinik-hero::after {
        content: ''; position: absolute; inset: 0;
        background-image: var(--theme-pattern);
        background-size: 600px; background-repeat: repeat;
        opacity: var(--theme-pattern-opacity, 0.05); pointer-events: none;
    }
    .klinik-hero-inner { max-width: 1200px; margin: 0 auto; position: relative; z-index: 1; }
    .klinik-hero-tag {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(13,148,136,.2); color: #5eead4;
        padding: 6px 18px; border-radius: 100px; font-size: 12px; font-weight: 700;
        margin-bottom: 18px; border: 1px solid rgba(13,148,136,.3); letter-spacing: .5px; text-transform: uppercase;
    }
    .klinik-hero h1 { font-size: 42px; font-weight: 700; color: #fff; margin-bottom: 12px; line-height: 1.2; letter-spacing: -0.5px; }
    .klinik-hero h1 em { font-style: normal; color: #14b8a6; }
    .klinik-hero p { font-size: 16px; color: rgba(255,255,255,.75); max-width: 560px; line-height: 1.7; }
    .klinik-hero-stats { display: flex; gap: 20px; margin-top: 28px; flex-wrap: wrap; }
    .klinik-hero-stat {
        display: flex; align-items: center; gap: 10px;
        background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12);
        padding: 10px 18px; border-radius: 12px; backdrop-filter: blur(8px);
    }
    .klinik-hero-stat i { color: #14b8a6; font-size: 16px; }
    .klinik-hero-stat span { font-size: 13px; font-weight: 600; color: rgba(255,255,255,.85); }

    /* ===== FILTER BAR ===== */
    .filter-bar {
        background: var(--card-bg); border-bottom: 1px solid var(--border-color);
        padding: 18px 24px; position: sticky; top: 72px; z-index: 90;
        box-shadow: var(--shadow-sm);
    }
    .filter-inner { max-width: 1200px; margin: 0 auto; display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
    .search-box {
        flex: 1; min-width: 220px; display: flex; align-items: center; gap: 10px;
        background: var(--gray-50); border: 1.5px solid var(--border-color); border-radius: 100px;
        padding: 10px 20px; transition: all .2s;
    }
    .search-box:focus-within { border-color: var(--teal); background: var(--card-bg); box-shadow: 0 0 0 3px rgba(13,148,136,.1); }
    .search-box i { color: var(--gray-400); font-size: 14px; }
    .search-box input { border: none; background: transparent; outline: none; font-size: 14px; font-family: inherit; color: var(--gray-800); width: 100%; }
    .filter-tabs { display: flex; gap: 8px; }
    .filter-tab {
        padding: 9px 22px; border-radius: 100px; font-size: 13px; font-weight: 600;
        border: 1.5px solid var(--border-color); color: var(--gray-600); cursor: pointer;
        background: var(--card-bg); transition: all .2s; font-family: inherit;
    }
    .filter-tab.active, .filter-tab:hover { background: var(--teal); color: #fff; border-color: var(--teal); }

    /* ===== SECTION WRAPPER ===== */
    .klinik-section { padding: 64px 24px; background: var(--body-bg); }

    /* ===== SECTION DIVIDER ===== */
    .section-divider { display: flex; align-items: center; gap: 16px; margin-bottom: 28px; }
    .section-divider h2 { font-size: 22px; font-weight: 800; color: var(--gray-800); white-space: nowrap; }
    .section-divider .line { flex: 1; height: 1px; background: var(--gray-200); }
    .section-divider .count-badge {
        background: var(--teal-pale); color: var(--teal-dark); padding: 4px 12px;
        border-radius: 100px; font-size: 12px; font-weight: 700; white-space: nowrap;
    }

    /* ===== CLINIC CARDS ===== */
    .clinics-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 64px; }
    .clinic-card {
        border-radius: var(--radius-lg); border: 1px solid var(--border-color);
        overflow: hidden; transition: all .35s; background: var(--card-bg); cursor: pointer;
        box-shadow: var(--shadow);
    }
    .clinic-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-xl); border-color: var(--teal-light); }

    .clinic-photo-wrap {
        height: 150px; overflow: hidden; position: relative;
        background: linear-gradient(135deg, var(--teal-dark), var(--teal-light));
    }
    .clinic-photo-wrap img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform .45s ease; filter: brightness(0.85);
    }
    .clinic-card:hover .clinic-photo-wrap img { transform: scale(1.08); filter: brightness(1); }
    .clinic-photo-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(to bottom, transparent 40%, rgba(13,42,56,.7) 100%);
    }
    .clinic-photo-avatar {
        position: absolute; bottom: -28px; left: 20px;
        width: 58px; height: 58px; border-radius: var(--radius);
        background: var(--teal); border: 3px solid var(--card-bg);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 24px; box-shadow: 0 4px 16px rgba(0,0,0,.2);
        overflow: hidden;
    }
    .clinic-photo-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .clinic-jam-badge {
        position: absolute; bottom: 10px; right: 12px;
        background: rgba(0,0,0,.55); backdrop-filter: blur(6px);
        color: #fff; padding: 4px 10px; border-radius: 100px; font-size: 11px; font-weight: 600;
        display: flex; align-items: center; gap: 4px;
    }

    .clinic-body { padding: 40px 24px 24px; }
    .clinic-name { font-size: 17px; font-weight: 800; color: var(--gray-800); margin-bottom: 6px; }
    .clinic-info-row { display: flex; align-items: flex-start; gap: 9px; margin-bottom: 8px; font-size: 13px; color: var(--gray-600); }
    .clinic-info-row i { color: var(--teal); margin-top: 2px; flex-shrink: 0; width: 14px; }

    .clinic-doctors { margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border-color); }
    .clinic-doctors-title { font-size: 11px; font-weight: 700; color: var(--gray-400); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
    .doctor-chip {
        display: inline-flex; align-items: center; gap: 5px;
        background: var(--teal-pale); color: var(--teal-dark);
        padding: 5px 12px; border-radius: 100px; font-size: 12px; font-weight: 600; margin: 0 4px 6px 0;
    }
    .card-click-hint {
        display: flex; align-items: center; justify-content: center; gap: 6px;
        font-size: 12px; color: var(--teal); font-weight: 600; padding: 12px 22px 16px;
        border-top: 1px solid var(--border-color); background: var(--teal-50);
    }

    /* ===== DOCTOR CARDS ===== */
    .doctors-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .doc-card {
        background: var(--card-bg); border-radius: var(--radius-lg); overflow: hidden;
        border: 1px solid var(--border-color); transition: all .35s; cursor: pointer;
        box-shadow: var(--shadow);
    }
    .doc-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-xl); border-color: var(--teal-light); }

    .doc-photo-wrap { height: 140px; position: relative; overflow: hidden; }
    .doc-photo-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform .45s; }
    .doc-card:hover .doc-photo-wrap img { transform: scale(1.08); }
    .doc-photo-icon {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center; font-size: 48px;
    }
    .doc-photo-icon.c1{background:linear-gradient(135deg,#ccfbf1,#a7f3d0);color:#0f766e;}
    .doc-photo-icon.c2{background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#1d4ed8;}
    .doc-photo-icon.c3{background:linear-gradient(135deg,#fce7f3,#fbcfe8);color:#be185d;}
    .doc-photo-icon.c4{background:linear-gradient(135deg,#fef3c7,#fde68a);color:#b45309;}
    .doc-photo-icon.c5{background:linear-gradient(135deg,#f5f3ff,#ede9fe);color:#7c3aed;}
    .doc-photo-icon.c6{background:linear-gradient(135deg,#f0fdf4,#bbf7d0);color:#15803d;}
    .doc-photo-icon.c7{background:linear-gradient(135deg,#fff7ed,#fed7aa);color:#c2410c;}
    .doc-photo-icon.c8{background:linear-gradient(135deg,#fdf2f8,#fbcfe8);color:#9d174d;}

    .doc-badge {
        position: absolute; top: 8px; right: 8px;
        background: rgba(13,148,136,.9); color: #fff;
        padding: 3px 10px; border-radius: 100px; font-size: 11px; font-weight: 600;
        backdrop-filter: blur(4px);
    }
    .doc-body { padding: 18px 18px 14px; }
    .doc-name { font-size: 14px; font-weight: 700; color: var(--gray-800); margin-bottom: 3px; }
    .doc-spec { font-size: 12px; color: var(--teal); font-weight: 600; margin-bottom: 8px; }
    .doc-clinic-lbl { font-size: 11px; color: var(--gray-400); display: flex; align-items: center; gap: 4px; }
    .doc-card-hint {
        font-size: 11px; color: var(--teal); font-weight: 600; padding: 10px 18px 14px;
        display: flex; align-items: center; gap: 5px;
        border-top: 1px solid var(--border-color);
    }

    /* ===== MODALS ===== */
    .modal-overlay {
        position: fixed; inset: 0; z-index: 1000;
        background: rgba(15,23,42,.6); backdrop-filter: blur(6px);
        display: flex; align-items: center; justify-content: center; padding: 20px;
        opacity: 0; pointer-events: none; transition: opacity .25s;
    }
    .modal-overlay.open { opacity: 1; pointer-events: all; }
    .modal-box {
        background: var(--card-bg); border-radius: var(--radius-lg); width: 100%; max-width: 640px;
        max-height: 90vh; overflow-y: auto; box-shadow: var(--shadow-xl);
        transform: translateY(24px) scale(.97); transition: transform .3s, opacity .3s;
        opacity: 0; position: relative; border: 1px solid var(--border-color);
    }
    .modal-overlay.open .modal-box { transform: translateY(0) scale(1); opacity: 1; }
    .modal-box::-webkit-scrollbar { width: 5px; }
    .modal-box::-webkit-scrollbar-track { background: transparent; }
    .modal-box::-webkit-scrollbar-thumb { background: var(--gray-200); border-radius: 10px; }
    .modal-close {
        position: absolute; top: 16px; right: 16px; z-index: 10;
        width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,.9);
        border: 1.5px solid var(--gray-200); display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 16px; color: var(--gray-600); transition: all .2s;
        box-shadow: 0 2px 8px rgba(0,0,0,.08);
    }
    .modal-close:hover { background: var(--gray-100); color: var(--gray-900); }
    .modal-clinic-hero {
        background: linear-gradient(135deg, var(--teal-dark), var(--teal), #0891b2);
        padding: 40px 36px 32px; color: #fff; position: relative; overflow: hidden;
    }
    .modal-clinic-hero::before {
        content: ''; position: absolute; top: -60px; right: -60px; width: 220px; height: 220px;
        background: rgba(255,255,255,.07); border-radius: 50%;
    }
    .modal-clinic-hero-photo {
        width: 76px; height: 76px; border-radius: var(--radius); overflow: hidden;
        background: rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center;
        font-size: 30px; margin-bottom: 16px; border: 2px solid rgba(255,255,255,.3);
        flex-shrink: 0;
    }
    .modal-clinic-hero-photo img { width: 100%; height: 100%; object-fit: cover; }
    .modal-clinic-hero h2 { font-size: 26px; font-weight: 800; margin-bottom: 6px; }
    .modal-clinic-hero .jam {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,.2); padding: 5px 14px; border-radius: 100px;
        font-size: 13px; font-weight: 600;
    }
    .modal-body { padding: 32px 36px; background: var(--card-bg); }
    .modal-info-group { margin-bottom: 24px; }
    .modal-info-group h4 {
        font-size: 11px; font-weight: 700; color: var(--gray-400);
        text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 14px;
        display: flex; align-items: center; gap: 8px;
    }
    .modal-info-group h4::after { content: ''; flex: 1; height: 1px; background: var(--gray-200); }
    .modal-info-row {
        display: flex; align-items: flex-start; gap: 12px; margin-bottom: 12px;
        font-size: 14px; color: var(--gray-700); line-height: 1.6;
    }
    .modal-info-row:last-child { margin-bottom: 0; }
    .modal-info-icon {
        width: 34px; height: 34px; border-radius: var(--radius-sm); background: var(--teal-pale);
        display: flex; align-items: center; justify-content: center;
        color: var(--teal); font-size: 14px; flex-shrink: 0; margin-top: 1px;
    }
    .modal-info-text strong { display: block; font-size: 12px; color: var(--gray-400); font-weight: 600; margin-bottom: 2px; }
    .modal-info-text span { font-size: 14px; color: var(--gray-800); font-weight: 500; }
    .modal-doc-list { display: flex; flex-direction: column; gap: 10px; }
    .modal-doc-item {
        display: flex; align-items: center; gap: 14px; padding: 14px 16px;
        background: var(--gray-50); border-radius: var(--radius); border: 1px solid var(--border-color);
        transition: all .2s; cursor: pointer;
    }
    .modal-doc-item:hover { background: var(--teal-pale); border-color: var(--teal-light); }
    .modal-doc-ava {
        width: 44px; height: 44px; border-radius: var(--radius-sm); flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 20px;
        overflow: hidden;
    }
    .modal-doc-ava img { width: 100%; height: 100%; object-fit: cover; }
    .modal-doc-item-name { font-size: 14px; font-weight: 700; color: var(--gray-800); }
    .modal-doc-item-spec { font-size: 12px; color: var(--teal); font-weight: 600; margin-top: 2px; }
    .modal-doc-arrow { margin-left: auto; color: var(--gray-300); font-size: 13px; }
    .modal-doc-hero {
        padding: 40px 36px 32px; position: relative; overflow: hidden;
        background: var(--card-bg); border-bottom: 1px solid var(--border-color);
    }
    .modal-doc-hero-inner { position: relative; z-index: 1; display: flex; align-items: center; gap: 20px; }
    .modal-doc-big-ava {
        width: 80px; height: 80px; border-radius: var(--radius); flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 36px;
        border: 3px solid rgba(255,255,255,.6); box-shadow: 0 4px 20px rgba(0,0,0,.1);
        overflow: hidden;
    }
    .modal-doc-big-ava img { width: 100%; height: 100%; object-fit: cover; }
    .modal-doc-hero-name { font-size: 22px; font-weight: 800; color: var(--gray-800); margin-bottom: 4px; }
    .modal-doc-hero-spec {
        display: inline-flex; align-items: center; gap: 6px;
        background: var(--teal-pale); color: var(--teal-dark);
        padding: 5px 14px; border-radius: 100px; font-size: 13px; font-weight: 700;
    }
    .modal-doc-clinic-tag {
        display: inline-flex; align-items: center; gap: 6px; margin-top: 8px;
        font-size: 13px; color: var(--gray-500); font-weight: 500;
    }
    .modal-cta {
        display: flex; gap: 12px; padding: 0 36px 36px; flex-wrap: wrap;
        background: var(--card-bg);
    }
    .modal-cta a {
        flex: 1; min-width: 140px; padding: 13px 24px; border-radius: 100px;
        font-size: 14px; font-weight: 700; text-align: center;
        display: flex; align-items: center; justify-content: center; gap: 8px; transition: all .2s;
    }
    .modal-cta .cta-primary { background: var(--teal); color: #fff; box-shadow: 0 4px 14px rgba(13,148,136,.3); }
    .modal-cta .cta-primary:hover { background: var(--teal-dark); transform: translateY(-1px); }
    .modal-cta .cta-secondary { background: var(--gray-50); color: var(--gray-700); border: 1.5px solid var(--gray-200); }
    .modal-cta .cta-secondary:hover { background: var(--gray-100); }

    @media(max-width:1024px) { .clinics-grid{grid-template-columns:repeat(2,1fr);} .doctors-grid{grid-template-columns:repeat(2,1fr);} }
    @media(max-width:640px) {
        .clinics-grid,.doctors-grid{grid-template-columns:1fr;}
        .filter-tabs{display:none;}
        .modal-body { padding:24px 20px; }
        .modal-clinic-hero { padding:32px 20px; }
        .modal-cta { padding:0 20px 28px; }
        .klinik-hero h1 { font-size: 32px; }
    }
</style>
@endpush

@section('content')

<!-- PAGE HERO -->
<div class="klinik-hero">
    <div class="klinik-hero-inner">
        <div class="klinik-hero-tag"><i class="fa-solid fa-hospital"></i> Jaringan Vetra</div>
        <h1>Klinik & Dokter <em>Terpercaya</em></h1>
        <p>Temukan klinik hewan terpercaya dan dokter spesialis berpengalaman yang bergabung dengan jaringan Vetra di seluruh Indonesia.</p>
        <div class="klinik-hero-stats">
            <div class="klinik-hero-stat">
                <i class="fa-solid fa-hospital"></i>
                <span>{{ $clinics->count() }} Klinik Mitra</span>
            </div>
            <div class="klinik-hero-stat">
                <i class="fa-solid fa-user-doctor"></i>
                <span>{{ $doctors->count() }} Dokter Berlisensi</span>
            </div>
            <div class="klinik-hero-stat">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Semua Terverifikasi</span>
            </div>
        </div>
    </div>
</div>

<!-- FILTER BAR -->
<div class="filter-bar">
    <div class="filter-inner">
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchInput" placeholder="Cari klinik atau dokter..." oninput="filterCards()">
        </div>
        <div class="filter-tabs">
            <button class="filter-tab active" onclick="showTab('all', this)">Semua</button>
            <button class="filter-tab" onclick="showTab('klinik', this)">Klinik</button>
            <button class="filter-tab" onclick="showTab('dokter', this)">Dokter</button>
        </div>
    </div>
</div>

<section class="klinik-section">
    <div class="container">

        <!-- ===== CLINICS ===== -->
        <div id="section-klinik">
            <div class="section-divider">
                <h2><i class="fa-solid fa-hospital" style="color:var(--teal);margin-right:8px;"></i>Klinik Terdaftar</h2>
                <div class="line"></div>
                <span class="count-badge">{{ $clinics->count() }} Klinik</span>
            </div>

            @if($clinics->count() > 0)
            <div class="clinics-grid" id="clinicsGrid">
                @foreach($clinics as $index => $clinic)
                @php
                    $clinicColors = ['#0d9488','#0284c7','#4f46e5','#059669','#dc2626','#7c3aed'];
                    $bgColor = $clinicColors[$index % count($clinicColors)];
                @endphp
                <div class="clinic-card"
                     data-name="{{ strtolower($clinic->nama_klinik) }} {{ strtolower($clinic->alamat) }}"
                     onclick="openClinicModal({{ $clinic->id }})">
                <div class="clinic-photo-wrap">
                    @php $clinicImg = $clinic->user && $clinic->user->profile_pic ? $clinic->user->profile_pic : '/images/clinic_' . (($index % 3) + 1) . '.png'; @endphp
                    <img src="{{ $clinicImg }}" alt="{{ $clinic->nama_klinik }}"
                         onerror="this.src='/images/clinic_avatar.png'">
                    <div class="clinic-photo-overlay"></div>
                    <div class="clinic-photo-avatar">
                        <i class="fa-solid fa-hospital"></i>
                    </div>
                        @if($clinic->jam_operasional)
                        <div class="clinic-jam-badge"><i class="fa-regular fa-clock"></i> {{ Str::limit($clinic->jam_operasional, 20) }}</div>
                        @endif
                    </div>
                    <div class="clinic-body">
                        <div class="clinic-name">{{ $clinic->nama_klinik }}</div>
                        <div class="clinic-info-row"><i class="fa-solid fa-location-dot"></i><span>{{ Str::limit($clinic->alamat, 60) }}</span></div>
                        @if($clinic->no_hp)
                        <div class="clinic-info-row"><i class="fa-solid fa-phone"></i><span>{{ $clinic->no_hp }}</span></div>
                        @endif
                        @if($clinic->doctors && $clinic->doctors->count() > 0)
                        <div class="clinic-doctors">
                            <div class="clinic-doctors-title">Dokter di Klinik Ini</div>
                            @foreach($clinic->doctors->take(3) as $doc)
                            <span class="doctor-chip"><i class="fa-solid fa-user-doctor"></i> {{ $doc->user->name ?? 'Dokter' }}</span>
                            @endforeach
                            @if($clinic->doctors->count() > 3)
                            <span class="doctor-chip">+{{ $clinic->doctors->count() - 3 }} lainnya</span>
                            @endif
                        </div>
                        @endif
                    </div>
                    <div class="card-click-hint"><i class="fa-solid fa-circle-info"></i> Klik untuk info lengkap</div>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <i class="fa-solid fa-hospital"></i>
                <p>Belum ada klinik yang terdaftar.</p>
                <a href="{{ route('register') }}" class="btn-primary">Daftarkan Klinik</a>
            </div>
            @endif
        </div>

        <!-- ===== DOCTORS ===== -->
        <div id="section-dokter" style="margin-top:16px;">
            <div class="section-divider">
                <h2><i class="fa-solid fa-user-doctor" style="color:var(--teal);margin-right:8px;"></i>Dokter Hewan</h2>
                <div class="line"></div>
                <span class="count-badge">{{ $doctors->count() }} Dokter</span>
            </div>

            @if($doctors->count() > 0)
            <div class="doctors-grid" id="doctorsGrid">
                @foreach($doctors as $index => $doctor)
                @php $colors=['c1','c2','c3','c4','c5','c6','c7','c8']; $color=$colors[$index%8]; @endphp
                <div class="doc-card"
                     data-name="{{ strtolower($doctor->name ?? '') }} {{ strtolower($doctor->spesialis) }}"
                     onclick="openDoctorModal({{ $doctor->id }})">
                    <div class="doc-photo-wrap">
                        @if(isset($doctor->profile_pic) && $doctor->profile_pic)
                            <img src="{{ $doctor->profile_pic }}" alt="{{ $doctor->name }}"
                                 onerror="this.style.display='none'">
                        @else
                            <div class="doc-photo-icon {{ $color }}">
                                <i class="fa-solid fa-user-doctor"></i>
                            </div>
                        @endif
                        <div class="doc-badge"><i class="fa-solid fa-shield-halved"></i> Verified</div>
                    </div>
                    <div class="doc-body">
                        <div class="doc-name">drh. {{ $doctor->name ?? 'Dokter Hewan' }}</div>
                        <div class="doc-spec">{{ $doctor->spesialis }}</div>
                        @if($doctor->clinic)
                        <div class="doc-clinic-lbl"><i class="fa-solid fa-hospital"></i> {{ $doctor->clinic->nama_klinik ?? '-' }}</div>
                        @else
                        <div class="doc-clinic-lbl"><i class="fa-solid fa-globe"></i> Konsultasi Online</div>
                        @endif
                    </div>
                    <div class="doc-card-hint"><i class="fa-solid fa-circle-info"></i> Lihat profil lengkap</div>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <i class="fa-solid fa-user-doctor"></i>
                <p>Belum ada dokter yang terdaftar.</p>
            </div>
            @endif
        </div>

    </div>
</section>

<!-- ===== MODAL KLINIK ===== -->
<div class="modal-overlay" id="clinicModal" onclick="closeOnOverlay(event, 'clinicModal')">
    <div class="modal-box" id="clinicModalBox">
        <button class="modal-close" onclick="closeModal('clinicModal')"><i class="fa-solid fa-xmark"></i></button>
        <div id="clinicModalContent"><!-- diisi JS --></div>
    </div>
</div>

<!-- ===== MODAL DOKTER ===== -->
<div class="modal-overlay" id="doctorModal" onclick="closeOnOverlay(event, 'doctorModal')">
    <div class="modal-box" id="doctorModalBox">
        <button class="modal-close" onclick="closeModal('doctorModal')"><i class="fa-solid fa-xmark"></i></button>
        <div id="doctorModalContent"><!-- diisi JS --></div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const clinicsData = {!! json_encode($clinicsJson) !!};
const doctorsData = {!! json_encode($doctorsJson) !!};

const avatarColors = ['c1','c2','c3','c4','c5','c6','c7','c8'];
const avatarGradients = {
    c1:'linear-gradient(135deg,#ccfbf1,#a7f3d0)', c2:'linear-gradient(135deg,#dbeafe,#bfdbfe)',
    c3:'linear-gradient(135deg,#fce7f3,#fbcfe8)', c4:'linear-gradient(135deg,#fef3c7,#fde68a)',
    c5:'linear-gradient(135deg,#f5f3ff,#ede9fe)', c6:'linear-gradient(135deg,#f0fdf4,#bbf7d0)',
    c7:'linear-gradient(135deg,#fff7ed,#fed7aa)', c8:'linear-gradient(135deg,#fdf2f8,#fbcfe8)',
};
const avatarTextColors = {
    c1:'#0f766e',c2:'#1d4ed8',c3:'#be185d',c4:'#b45309',
    c5:'#7c3aed',c6:'#15803d',c7:'#c2410c',c8:'#9d174d',
};

function openClinicModal(id) {
    const c = clinicsData.find(x => x.id === id);
    if (!c) return;

    let doctorsHtml = '';
    if (c.doctors && c.doctors.length > 0) {
        doctorsHtml = `
        <div class="modal-info-group">
            <h4><i class="fa-solid fa-user-doctor" style="color:var(--teal)"></i> Dokter di Klinik Ini</h4>
            <div class="modal-doc-list">
                ${c.doctors.map((d, i) => {
                    const col = avatarColors[i % 8];
                    return `
                    <div class="modal-doc-item" onclick="closeModal('clinicModal'); openDoctorModal(${d.id})">
                        <div class="modal-doc-ava" style="background:${avatarGradients[col]};color:${avatarTextColors[col]};overflow:hidden;">
                            ${d.profile_pic
                                ? `<img src="${d.profile_pic}" alt="${d.name}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`
                                : '<i class="fa-solid fa-user-doctor"></i>'}
                        </div>
                        <div>
                            <div class="modal-doc-item-name">drh. ${d.name}</div>
                            <div class="modal-doc-item-spec">${d.spesialis}</div>
                        </div>
                        <i class="fa-solid fa-chevron-right modal-doc-arrow"></i>
                    </div>`;
                }).join('')}
            </div>
        </div>`;
    } else {
        doctorsHtml = `
        <div class="modal-info-group">
            <h4><i class="fa-solid fa-user-doctor" style="color:var(--teal)"></i> Dokter di Klinik Ini</h4>
            <p style="font-size:13px;color:var(--gray-400);padding:12px 0;">Belum ada dokter terdaftar di klinik ini.</p>
        </div>`;
    }

    document.getElementById('clinicModalContent').innerHTML = `
        <div class="modal-clinic-hero">
            <div class="modal-clinic-hero-photo">
                <img src="${c.profile_pic || '/images/clinic_avatar.png'}" alt="${c.nama_klinik}" onerror="this.src='/images/clinic_avatar.png'">
            </div>
            <h2>${c.nama_klinik}</h2>
            ${c.jam_operasional ? `<span class="jam"><i class="fa-regular fa-clock"></i> ${c.jam_operasional}</span>` : ''}
        </div>
        <div class="modal-body">
            <div class="modal-info-group">
                <h4><i class="fa-solid fa-circle-info" style="color:var(--teal)"></i> Informasi Klinik</h4>
                <div class="modal-info-row">
                    <div class="modal-info-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="modal-info-text"><strong>Alamat</strong><span>${c.alamat}</span></div>
                </div>
                ${c.no_hp ? `
                <div class="modal-info-row">
                    <div class="modal-info-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="modal-info-text"><strong>Nomor Telepon</strong><span>${c.no_hp}</span></div>
                </div>` : ''}
                ${c.jam_operasional ? `
                <div class="modal-info-row">
                    <div class="modal-info-icon"><i class="fa-regular fa-clock"></i></div>
                    <div class="modal-info-text"><strong>Jam Operasional</strong><span>${c.jam_operasional}</span></div>
                </div>` : ''}
                ${c.deskripsi ? `
                <div class="modal-info-row">
                    <div class="modal-info-icon"><i class="fa-solid fa-align-left"></i></div>
                    <div class="modal-info-text"><strong>Deskripsi</strong><span>${c.deskripsi}</span></div>
                </div>` : ''}
            </div>
            ${doctorsHtml}
        </div>
        <div class="modal-cta">
            ${c.no_hp ? `<a href="tel:${c.no_hp}" class="cta-primary"><i class="fa-solid fa-phone"></i> Hubungi Klinik</a>` : ''}
            <a href="/booking?clinic_id=${c.id}" class="cta-primary"><i class="fa-solid fa-calendar-check"></i> Booking Sekarang</a>
        </div>`;

    openModal('clinicModal');
}

function openDoctorModal(id) {
    const d = doctorsData.find(x => x.id === id);
    if (!d) return;
    const idx = doctorsData.indexOf(d);
    const col = avatarColors[idx % 8];

    const clinicHtml = d.clinic ? `
        <div class="modal-info-group">
            <h4><i class="fa-solid fa-hospital" style="color:var(--teal)"></i> Klinik Tempat Praktik</h4>
            <div class="modal-info-row">
                <div class="modal-info-icon"><i class="fa-solid fa-hospital"></i></div>
                <div class="modal-info-text"><strong>Nama Klinik</strong><span>${d.clinic.nama_klinik}</span></div>
            </div>
            <div class="modal-info-row">
                <div class="modal-info-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div class="modal-info-text"><strong>Alamat Klinik</strong><span>${d.clinic.alamat}</span></div>
            </div>
            ${d.clinic.no_hp ? `
            <div class="modal-info-row">
                <div class="modal-info-icon"><i class="fa-solid fa-phone"></i></div>
                <div class="modal-info-text"><strong>Telepon Klinik</strong><span>${d.clinic.no_hp}</span></div>
            </div>` : ''}
            <div style="margin-top:12px;">
                <button onclick="closeModal('doctorModal'); openClinicModal(${d.clinic.id})"
                    style="display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:10px;
                    background:var(--teal-pale);color:var(--teal-dark);border:none;cursor:pointer;
                    font-size:13px;font-weight:700;font-family:inherit;transition:all .2s;"
                    onmouseover="this.style.background='var(--teal)';this.style.color='#fff'"
                    onmouseout="this.style.background='var(--teal-pale)';this.style.color='var(--teal-dark)'">
                    <i class="fa-solid fa-hospital"></i> Lihat Detail Klinik
                </button>
            </div>
        </div>` : `
        <div class="modal-info-group">
            <h4><i class="fa-solid fa-hospital" style="color:var(--teal)"></i> Praktik</h4>
            <div class="modal-info-row">
                <div class="modal-info-icon"><i class="fa-solid fa-globe"></i></div>
                <div class="modal-info-text"><strong>Mode Praktik</strong><span>Konsultasi Online</span></div>
            </div>
        </div>`;

    document.getElementById('doctorModalContent').innerHTML = `
        <div class="modal-doc-hero" style="background:${d.profile_pic ? 'var(--card-bg)' : avatarGradients[col]};">
            <div class="modal-doc-hero-inner">
                <div class="modal-doc-big-ava" style="background:${avatarGradients[col]};color:${avatarTextColors[col]};overflow:hidden;">
                    ${d.profile_pic
                        ? `<img src="${d.profile_pic}" alt="${d.name}" style="width:100%;height:100%;object-fit:cover;">`
                        : '<i class="fa-solid fa-user-doctor"></i>'}
                </div>
                <div>
                    <div class="modal-doc-hero-name">drh. ${d.name}</div>
                    <div class="modal-doc-hero-spec"><i class="fa-solid fa-stethoscope"></i> ${d.spesialis}</div>
                    ${d.clinic ? `<div class="modal-doc-clinic-tag"><i class="fa-solid fa-hospital"></i> ${d.clinic.nama_klinik}</div>` : '<div class="modal-doc-clinic-tag"><i class="fa-solid fa-globe"></i> Konsultasi Online</div>'}
                </div>
            </div>
        </div>
        <div class="modal-body">
            <div class="modal-info-group">
                <h4><i class="fa-solid fa-id-card" style="color:var(--teal)"></i> Profil Dokter</h4>
                <div class="modal-info-row">
                    <div class="modal-info-icon"><i class="fa-solid fa-user-doctor"></i></div>
                    <div class="modal-info-text"><strong>Nama Lengkap</strong><span>drh. ${d.name}</span></div>
                </div>
                <div class="modal-info-row">
                    <div class="modal-info-icon"><i class="fa-solid fa-stethoscope"></i></div>
                    <div class="modal-info-text"><strong>Spesialisasi</strong><span>${d.spesialis}</span></div>
                </div>
                ${d.email ? `
                <div class="modal-info-row">
                    <div class="modal-info-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="modal-info-text"><strong>Email</strong><span>${d.email}</span></div>
                </div>` : ''}
            </div>
            ${clinicHtml}
        </div>
        <div class="modal-cta">
            <a href="/chat" class="cta-primary"><i class="fa-solid fa-comments"></i> Konsultasi Sekarang</a>
            <a href="/booking?clinic_id=${d.clinic ? d.clinic.id : ''}&doctor_id=${d.user_id}" class="cta-primary" style="background:var(--blue);box-shadow:0 4px 14px rgba(59,130,246,.3);"><i class="fa-solid fa-calendar-check"></i> Booking Jadwal</a>
        </div>`;

    openModal('doctorModal');
}

function openModal(id) {
    document.getElementById(id).classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).classList.remove('open');
    document.body.style.overflow = '';
}
function closeOnOverlay(e, id) {
    if (e.target === document.getElementById(id)) closeModal(id);
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeModal('clinicModal');
        closeModal('doctorModal');
    }
});

function showTab(tab, btn) {
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    const sk = document.getElementById('section-klinik');
    const sd = document.getElementById('section-dokter');
    if (tab === 'all')    { sk.style.display=''; sd.style.display=''; }
    else if (tab === 'klinik') { sk.style.display=''; sd.style.display='none'; }
    else                  { sk.style.display='none'; sd.style.display=''; }
}
function filterCards() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#clinicsGrid .clinic-card').forEach(c => {
        c.style.display = c.dataset.name.includes(q) ? '' : 'none';
    });
    document.querySelectorAll('#doctorsGrid .doc-card').forEach(c => {
        c.style.display = c.dataset.name.includes(q) ? '' : 'none';
    });
}
</script>
@endpush
