@extends('layouts.app')
@section('title', 'Artikel Kesehatan Hewan')
@section('meta_desc', 'Baca artikel kesehatan hewan dari dokter berlisensi. Tips perawatan, nutrisi, dan pencegahan penyakit hewan peliharaan.')

@push('styles')
<style>
    /* ===== ARTIKEL HERO ===== */
    .artikel-hero {
        background: linear-gradient(135deg, #0a1628 0%, #1e1b4b 40%, #0f2744 100%);
        padding: 72px 24px 64px; position: relative; overflow: hidden;
    }
    .artikel-hero::before {
        content: ''; position: absolute; inset: 0;
        background-image:
            radial-gradient(circle at 10% 40%, rgba(99,102,241,.2) 0%, transparent 45%),
            radial-gradient(circle at 85% 60%, rgba(13,148,136,.15) 0%, transparent 45%);
        pointer-events: none;
    }
    .artikel-hero::after {
        content: ''; position: absolute; inset: 0;
        background-image: var(--theme-pattern);
        background-size: 600px; background-repeat: repeat;
        opacity: var(--theme-pattern-opacity, 0.04); pointer-events: none;
    }
    .artikel-hero-inner { max-width: 1200px; margin: 0 auto; position: relative; z-index: 1; }
    .artikel-hero-tag {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(99,102,241,.25); color: #a5b4fc;
        padding: 6px 18px; border-radius: 100px; font-size: 12px; font-weight: 700;
        margin-bottom: 18px; border: 1px solid rgba(99,102,241,.35); letter-spacing: .5px; text-transform: uppercase;
    }
    .artikel-hero h1 { font-size: 42px; font-weight: 700; color: #fff; margin-bottom: 12px; line-height: 1.2; letter-spacing: -0.5px; }
    .artikel-hero h1 em { font-style: normal; color: #818cf8; }
    .artikel-hero p { font-size: 16px; color: rgba(255,255,255,.75); max-width: 560px; line-height: 1.7; }
    .artikel-hero-stats { display: flex; gap: 20px; margin-top: 28px; flex-wrap: wrap; }
    .artikel-hero-stat {
        display: flex; align-items: center; gap: 10px;
        background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12);
        padding: 10px 18px; border-radius: 12px; backdrop-filter: blur(8px);
    }
    .artikel-hero-stat i { color: #818cf8; font-size: 16px; }
    .artikel-hero-stat span { font-size: 13px; font-weight: 600; color: rgba(255,255,255,.85); }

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
    .result-count { font-size: 13px; color: var(--gray-500); font-weight: 500; white-space: nowrap; }

    /* ===== ARTICLE IMAGES ===== */
    @php
    $articleImageMap = [
        'kucing'  => '/images/article_cat.png',
        'cat'     => '/images/article_cat.png',
        'anjing'  => '/images/article_dog.png',
        'dog'     => '/images/article_dog.png',
        'hujan'   => '/images/article_dog.png',
    ];
    @endphp

    /* ===== FEATURED ARTICLE ===== */
    .featured-article {
        border-radius: var(--radius-lg); overflow: hidden;
        display: grid; grid-template-columns: 1.1fr 1fr; margin-bottom: 48px;
        box-shadow: var(--shadow); transition: all .35s;
        border: 1px solid var(--border-color);
    }
    .featured-article:hover { box-shadow: var(--shadow-xl); transform: translateY(-6px); }
    .featured-img {
        position: relative; overflow: hidden; min-height: 320px;
        background: linear-gradient(135deg, var(--teal-50), #e0f2fe);
        display: flex; align-items: center; justify-content: center;
    }
    .featured-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s; }
    .featured-article:hover .featured-img img { transform: scale(1.06); }
    .featured-img .placeholder-icon { font-size: 80px; opacity: .25; color: var(--teal); }
    .featured-img-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(to right, transparent 40%, rgba(0,0,0,.15) 100%);
    }
    .featured-body { padding: 40px 36px; display: flex; flex-direction: column; justify-content: center; background: var(--card-bg); }
    .featured-tag {
        display: inline-flex; align-items: center; gap: 6px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff; padding: 6px 14px; border-radius: 100px; font-size: 11px; font-weight: 700;
        text-transform: uppercase; letter-spacing: .5px; margin-bottom: 18px; align-self: flex-start;
    }
    .featured-title { font-size: 24px; font-weight: 800; color: var(--gray-800); margin-bottom: 12px; line-height: 1.35; }
    .featured-excerpt { font-size: 14px; color: var(--gray-500); line-height: 1.8; margin-bottom: 24px; }
    .featured-meta { display: flex; align-items: center; gap: 14px; margin-bottom: 24px; flex-wrap: wrap; }
    .article-author { font-size: 12px; color: var(--teal); font-weight: 600; display: flex; align-items: center; gap: 5px; }
    .article-date { font-size: 12px; color: var(--gray-400); display: flex; align-items: center; gap: 4px; }

    /* ===== ARTICLE GRID ===== */
    .articles-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .article-card {
        border-radius: var(--radius-lg); border: 1px solid var(--border-color);
        overflow: hidden; transition: all .35s; background: var(--card-bg); display: flex; flex-direction: column;
        box-shadow: var(--shadow);
    }
    .article-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-xl); border-color: var(--teal-light); }
    .article-img {
        height: 190px; overflow: hidden; position: relative; flex-shrink: 0;
        background: linear-gradient(135deg, var(--teal-50), #e0f2fe);
        display: flex; align-items: center; justify-content: center;
    }
    .article-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
    .article-card:hover .article-img img { transform: scale(1.08); }
    .article-img .placeholder-icon { font-size: 64px; opacity: .2; color: var(--teal); }
    .article-cat-badge {
        position: absolute; top: 10px; left: 10px;
        background: rgba(0,0,0,.55); backdrop-filter: blur(6px); color: #fff;
        padding: 4px 12px; border-radius: 100px; font-size: 11px; font-weight: 600;
        display: flex; align-items: center; gap: 4px;
    }
    .article-body { padding: 24px 24px 14px; flex: 1; display: flex; flex-direction: column; }
    .article-meta { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; flex-wrap: wrap; }
    .article-title { font-size: 16px; font-weight: 700; color: var(--gray-800); margin-bottom: 8px; line-height: 1.45; }
    .article-excerpt { font-size: 13px; color: var(--gray-500); line-height: 1.75; flex: 1; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .article-footer { padding: 0 24px 20px; display: flex; align-items: center; justify-content: space-between; margin-top: 4px; }
    .btn-read { display: inline-flex; align-items: center; gap: 6px; color: var(--teal); font-size: 13px; font-weight: 700; transition: all .2s; }
    .btn-read:hover { gap: 10px; }
    .article-read-min { font-size: 11px; color: var(--gray-400); display: flex; align-items: center; gap: 4px; }

    /* ===== SECTION TAG ===== */
    .art-section-header { display: flex; align-items: center; gap: 16px; margin-bottom: 28px; }
    .art-section-header h2 { font-size: 22px; font-weight: 800; color: var(--gray-800); white-space: nowrap; }
    .art-section-header .line { flex: 1; height: 1px; background: var(--gray-200); }
    .art-section-header .art-count-badge {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff; padding: 4px 12px; border-radius: 100px; font-size: 12px; font-weight: 700;
    }

    /* ===== PAGINATION ===== */
    .pagination { display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 48px; }
    .page-btn {
        width: 42px; height: 42px; border-radius: 100px; display: flex; align-items: center; justify-content: center;
        font-size: 14px; font-weight: 600; border: 1.5px solid var(--border-color); color: var(--gray-600);
        cursor: pointer; transition: all .2s; background: var(--card-bg);
    }
    .page-btn:hover, .page-btn.active { background: var(--teal); color: #fff; border-color: var(--teal); }
    .page-btn.disabled { opacity: .4; cursor: not-allowed; }

    @media(max-width:1024px) { .articles-grid{grid-template-columns:repeat(2,1fr);} }
    @media(max-width:768px) {
        .articles-grid{grid-template-columns:1fr;}
        .featured-article{grid-template-columns:1fr;}
        .featured-img{min-height:220px;}
        .featured-body { padding: 24px; }
        .artikel-hero h1 { font-size: 28px; }
    }
</style>
@endpush

@section('content')

<!-- ARTIKEL HERO -->
<div class="artikel-hero">
    <div class="artikel-hero-inner">
        <div class="artikel-hero-tag"><i class="fa-solid fa-newspaper"></i> Edukasi Kesehatan Hewan</div>
        <h1>Artikel <em>Kesehatan</em> Hewan</h1>
        <p>Tips, panduan, dan informasi terpercaya dari dokter hewan berpengalaman. Jaga kesehatan hewan peliharaanmu dengan pengetahuan yang tepat.</p>
        <div class="artikel-hero-stats">
            <div class="artikel-hero-stat">
                <i class="fa-solid fa-newspaper"></i>
                <span>{{ $articles->total() }} Artikel</span>
            </div>
            <div class="artikel-hero-stat">
                <i class="fa-solid fa-user-doctor"></i>
                <span>Ditulis oleh Ahli</span>
            </div>
            <div class="artikel-hero-stat">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Terverifikasi Medis</span>
            </div>
        </div>
    </div>
</div>

<!-- FILTER BAR -->
<div class="filter-bar">
    <div class="filter-inner">
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchInput" placeholder="Cari artikel kesehatan hewan..." oninput="filterArticles()">
        </div>
        <span class="result-count" id="resultCount">{{ $articles->total() }} artikel</span>
    </div>
</div>

<section style="padding: 48px 24px; background: var(--body-bg);">
    <div class="container">

        @if($articles->count() > 0)

        {{-- FEATURED: artikel pertama --}}
        @php
            $featured = $articles->first();
            $featuredImg = '/images/article_pet.png';
            $featuredLower = strtolower($featured->title . ' ' . $featured->content);
            if (str_contains($featuredLower, 'kucing') || str_contains($featuredLower, 'cat')) {
                $featuredImg = '/images/article_cat.png';
            } elseif (str_contains($featuredLower, 'anjing') || str_contains($featuredLower, 'dog') || str_contains($featuredLower, 'hujan')) {
                $featuredImg = '/images/article_dog.png';
            }
        @endphp

        @if($articles->currentPage() == 1)
        <div class="featured-article">
            <div class="featured-img">
                @if($featured->image_url)
                    <img src="{{ $featured->image_url }}" alt="{{ $featured->title }}">
                @else
                    <img src="{{ $featuredImg }}" alt="{{ $featured->title }}">
                @endif
                <div class="featured-img-overlay"></div>
            </div>
            <div class="featured-body">
                <div class="featured-tag"><i class="fa-solid fa-star"></i> Artikel Terbaru</div>
                <div class="featured-title">{{ $featured->title }}</div>
                <div class="featured-meta">
                    <span class="article-author"><i class="fa-solid fa-user-doctor"></i> {{ $featured->author->name ?? 'Tim Vetra' }}</span>
                    <span class="article-date"><i class="fa-regular fa-calendar"></i> {{ $featured->created_at->format('d M Y') }}</span>
                </div>
                <p class="featured-excerpt">{{ Str::limit(strip_tags($featured->content), 220) }}</p>
                <a href="{{ route('artikel.detail', $featured) }}" class="btn-primary" style="align-self:flex-start;">
                    Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
        @endif

        {{-- GRID ARTIKEL --}}
        <div class="art-section-header">
            <h2><i class="fa-solid fa-grid-2" style="color:#6366f1;margin-right:8px;font-size:18px;"></i>Semua Artikel</h2>
            <div class="line"></div>
            <span class="art-count-badge">{{ $articles->total() }} Artikel</span>
        </div>

        <div class="articles-grid" id="articlesGrid">
            @foreach($articles->skip($articles->currentPage() == 1 ? 1 : 0) as $index => $article)
            @php
                $imgSrc = '/images/article_pet.png';
                $lower = strtolower($article->title . ' ' . $article->content);
                if (str_contains($lower, 'kucing') || str_contains($lower, 'cat')) {
                    $imgSrc = '/images/article_cat.png';
                } elseif (str_contains($lower, 'anjing') || str_contains($lower, 'dog') || str_contains($lower, 'hujan')) {
                    $imgSrc = '/images/article_dog.png';
                }
                $readTime = max(1, (int)(str_word_count(strip_tags($article->content)) / 200));
            @endphp
            <div class="article-card" data-title="{{ strtolower($article->title) }}">
                <div class="article-img">
                    @if($article->image_url)
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}">
                    @else
                        <img src="{{ $imgSrc }}" alt="{{ $article->title }}">
                    @endif
                    <div class="article-cat-badge"><i class="fa-solid fa-paw"></i> Kesehatan Hewan</div>
                </div>
                <div class="article-body">
                    <div class="article-meta">
                        <span class="article-author"><i class="fa-solid fa-user-doctor"></i> {{ $article->author->name ?? 'Tim Vetra' }}</span>
                        <span class="article-date"><i class="fa-regular fa-calendar"></i> {{ $article->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="article-title">{{ $article->title }}</div>
                    <div class="article-excerpt">{{ Str::limit(strip_tags($article->content), 130) }}</div>
                </div>
                <div class="article-footer">
                    <a href="{{ route('artikel.detail', $article) }}" class="btn-read">Baca Artikel <i class="fa-solid fa-arrow-right"></i></a>
                    <span class="article-read-min"><i class="fa-regular fa-clock"></i> {{ $readTime }} menit</span>
                </div>
            </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        @if($articles->hasPages())
        <div class="pagination">
            @if($articles->onFirstPage())
                <span class="page-btn disabled"><i class="fa-solid fa-chevron-left"></i></span>
            @else
                <a href="{{ $articles->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left"></i></a>
            @endif
            @foreach($articles->getUrlRange(1, $articles->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $articles->currentPage() == $page ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($articles->hasMorePages())
                <a href="{{ $articles->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right"></i></a>
            @else
                <span class="page-btn disabled"><i class="fa-solid fa-chevron-right"></i></span>
            @endif
        </div>
        @endif

        @else
        <div class="empty-state">
            <i class="fa-solid fa-newspaper"></i>
            <p>Belum ada artikel yang dipublikasikan. Pantau terus untuk update terbaru!</p>
        </div>
        @endif

    </div>
</section>

@endsection

@push('scripts')
<script>
function filterArticles() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    const cards = document.querySelectorAll('#articlesGrid .article-card');
    let visible = 0;
    cards.forEach(c => {
        const show = c.dataset.title.includes(q);
        c.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('resultCount').textContent = visible + ' artikel';
}
</script>
@endpush
