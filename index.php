<?php
require_once 'config.php';

// 获取推荐餐厅
$stmt = $pdo->query("SELECT * FROM restaurant WHERE status = 1 ORDER BY score DESC LIMIT 6");
$recommendRestaurants = $stmt->fetchAll();

// 获取食谱
$stmt2 = $pdo->query("SELECT * FROM recipe ORDER BY pid DESC LIMIT 3");
$recipes = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>🍜 一人食地图 · 温暖每一餐</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/site-enhancements.css" />
    <style>
        /* ===== 全局 ===== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Quicksand', sans-serif;
            background: #faf6ef;
            color: #3d2c1e;
            min-height: 100vh;
        }
        a { text-decoration: none; }

        /* ===== 导航栏 - 更精致 ===== */
        .navbar-custom {
            background: rgba(255, 252, 248, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(210, 180, 140, 0.15);
            padding: 12px 0;
            box-shadow: 0 1px 30px rgba(0,0,0,0.03);
        }
        .navbar-custom .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            color: #c67a3a !important;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .navbar-custom .navbar-brand .brand-icon {
            background: linear-gradient(135deg, #c67a3a, #e8a75d);
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
            box-shadow: 0 4px 12px rgba(198, 122, 58, 0.25);
        }

        /* 搜索框 */
        .search-wrapper {
            display: flex;
            align-items: stretch;
            background: white;
            border-radius: 60px;
            border: 1.5px solid #efe6db;
            overflow: hidden;
            transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 2px 12px rgba(0,0,0,0.03);
            max-width: 480px;
            width: 100%;
        }
        .search-wrapper:focus-within {
            border-color: #c67a3a;
            box-shadow: 0 4px 24px rgba(198, 122, 58, 0.12);
            transform: scale(1.01);
        }
        .search-wrapper select {
            border: none;
            background: transparent;
            padding: 10px 16px;
            font-weight: 600;
            font-size: 0.8rem;
            color: #5a4a3a;
            outline: none;
            border-right: 1px solid #efe6db;
            cursor: pointer;
            flex-shrink: 0;
        }
        .search-wrapper select:focus { outline: none; }
        .search-wrapper input {
            border: none;
            flex: 1;
            padding: 10px 16px;
            font-size: 0.88rem;
            outline: none;
            background: transparent;
            min-width: 80px;
            color: #3d2c1e;
        }
        .search-wrapper input::placeholder { color: #b5a898; font-weight: 400; }
        .search-wrapper button {
            border: none;
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            color: white;
            padding: 0 24px;
            font-weight: 700;
            font-size: 0.85rem;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }
        .search-wrapper button:hover {
            background: linear-gradient(135deg, #b06a2e, #c67a3a);
        }

        /* 按钮 */
        .btn-primary-cute {
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 60px;
            padding: 8px 24px;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 4px 16px rgba(198, 122, 58, 0.2);
            font-size: 0.85rem;
        }
        .btn-primary-cute:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 28px rgba(198, 122, 58, 0.3);
            color: white;
        }
        .btn-outline-cute {
            border: 1.5px solid #d4c0b0;
            color: #7a6a5a;
            border-radius: 60px;
            font-weight: 600;
            background: transparent;
            padding: 7px 20px;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .btn-outline-cute:hover {
            border-color: #c67a3a;
            color: #c67a3a;
            background: rgba(198, 122, 58, 0.05);
            transform: translateY(-2px);
        }

        /* ===== Hero ===== */
        .hero-section {
            background: linear-gradient(160deg, #faf0e6 0%, #f5e4d4 50%, #efe0d0 100%);
            border-radius: 32px;
            padding: 4rem 3.5rem;
            margin-top: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 48px rgba(180, 150, 120, 0.1);
            border: 1px solid rgba(255,255,255,0.3);
        }
        .hero-section::after {
            content: '🍜🍥🥢🍚🍣';
            position: absolute;
            right: -10px;
            bottom: -30px;
            font-size: 10rem;
            opacity: 0.04;
            pointer-events: none;
            letter-spacing: 20px;
        }
        .hero-section .floating-emoji {
            position: absolute;
            font-size: 2.4rem;
            opacity: 0.08;
            animation: float 8s ease-in-out infinite;
        }
        .hero-section .floating-emoji:nth-child(1) { top: 10%; left: 5%; animation-delay: 0s; }
        .hero-section .floating-emoji:nth-child(2) { top: 60%; right: 8%; animation-delay: 2s; font-size: 3rem; }
        .hero-section .floating-emoji:nth-child(3) { bottom: 20%; left: 15%; animation-delay: 4s; font-size: 2rem; }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(8deg); }
        }

        .hero-title {
            font-weight: 800;
            font-size: 3rem;
            line-height: 1.15;
            color: #2d1e12;
            letter-spacing: -0.5px;
        }
        .hero-title .highlight {
            background: linear-gradient(135deg, #c67a3a, #e8a75d);
            color: white;
            padding: 0 18px 4px;
            border-radius: 40px;
            display: inline-block;
            box-shadow: 0 4px 20px rgba(198, 122, 58, 0.25);
        }
        .hero-sub {
            color: #6a5a4a;
            font-size: 1.05rem;
            margin-top: 12px;
            font-weight: 500;
        }
        .hero-sub i { color: #c67a3a; }

        .hero-search {
            display: flex;
            max-width: 520px;
            margin-top: 24px;
            border-radius: 60px;
            overflow: hidden;
            background: white;
            border: 1.5px solid #efe6db;
            transition: 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        }
        .hero-search:focus-within {
            border-color: #c67a3a;
            box-shadow: 0 8px 32px rgba(198, 122, 58, 0.12);
            transform: scale(1.01);
        }
        .hero-search input {
            border: none;
            flex: 1;
            padding: 16px 24px;
            font-size: 0.95rem;
            outline: none;
            background: transparent;
            color: #3d2c1e;
        }
        .hero-search input::placeholder { color: #b5a898; }
        .hero-search button {
            border: none;
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            color: white;
            padding: 0 32px;
            font-weight: 700;
            font-size: 0.95rem;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        .hero-search button:hover {
            background: linear-gradient(135deg, #b06a2e, #c67a3a);
        }

        /* ===== 标签 ===== */
        .tag-cloud {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-top: 28px;
        }
        .tag-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: white;
            border: 1.5px solid #efe6db;
            padding: 8px 22px;
            border-radius: 60px;
            font-weight: 600;
            font-size: 0.82rem;
            color: #5a4a3a;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            text-decoration: none;
        }
        .tag-item:hover {
            border-color: #c67a3a;
            background: #fdf6ed;
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(198, 122, 58, 0.12);
            color: #c67a3a;
        }
        .tag-item i { font-size: 0.9rem; color: #c67a3a; }
        .tag-item:hover i { color: #c67a3a; }

        /* ===== 区块标题 ===== */
        .section-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 48px 0 24px;
        }
        .section-header .icon-wrap {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #f5ede4, #efe6db);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #c67a3a;
        }
        .section-header h4 {
            font-weight: 800;
            color: #2d1e12;
            margin: 0;
            font-size: 1.3rem;
            letter-spacing: -0.3px;
        }
        .section-header .line {
            flex: 1;
            height: 2px;
            background: linear-gradient(to right, #efe6db, transparent);
        }
        .section-header .more-link {
            font-weight: 600;
            font-size: 0.82rem;
            color: #b5a898;
            transition: 0.3s;
            text-decoration: none;
        }
        .section-header .more-link:hover { color: #c67a3a; }

        /* ===== 卡片 - 高级版 ===== */
        .restaurant-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid rgba(239, 230, 219, 0.5);
            transition: all 0.45s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            height: 100%;
        }
        .restaurant-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(198, 122, 58, 0.1);
            border-color: #e8d5c0;
        }
        .restaurant-card .img-wrap {
            position: relative;
            overflow: hidden;
            height: 210px;
        }
        .restaurant-card .img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .restaurant-card:hover .img-wrap img {
            transform: scale(1.06);
        }
        .restaurant-card .img-wrap .score-badge {
            position: absolute;
            top: 14px;
            right: 14px;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(8px);
            color: #f5b342;
            padding: 4px 14px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.82rem;
            display: flex;
            align-items: center;
            gap: 4px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .restaurant-card .img-wrap .score-badge i { font-size: 0.7rem; }

        .restaurant-card .card-body { padding: 18px 20px 22px; }
        .restaurant-card .card-title {
            font-weight: 700;
            color: #2d1e12;
            font-size: 1.05rem;
            margin-bottom: 2px;
        }
        .restaurant-card .card-sub {
            color: #8a7a6a;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .restaurant-card .card-sub i { color: #c67a3a; }
        .restaurant-card .tags-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin: 8px 0 14px;
        }
        .restaurant-card .tag-sm {
            background: #f5ede4;
            color: #6a5a4a;
            font-size: 0.62rem;
            font-weight: 700;
            padding: 3px 12px;
            border-radius: 30px;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        /* ===== 榜单入口 ===== */
        .rank-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-top: 4px;
        }
        .rank-entry {
            background: white;
            border-radius: 20px;
            padding: 24px 16px 20px;
            text-align: center;
            border: 1.5px solid #efe6db;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            text-decoration: none;
            color: #3d2c1e;
            display: block;
            position: relative;
            overflow: hidden;
        }
        .rank-entry::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #c67a3a, #e8a75d);
            opacity: 0;
            transition: 0.4s;
        }
        .rank-entry:hover::before { opacity: 1; }
        .rank-entry:hover {
            border-color: #c67a3a;
            transform: translateY(-6px);
            box-shadow: 0 12px 40px rgba(198, 122, 58, 0.08);
            text-decoration: none;
            color: #3d2c1e;
        }
        .rank-entry .icon { font-size: 2.2rem; }
        .rank-entry h6 { font-weight: 700; margin-top: 8px; font-size: 0.95rem; }
        .rank-entry p { font-size: 0.75rem; margin-bottom: 6px; }
        .rank-entry .badge-rank {
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            color: white;
            font-size: 0.6rem;
            padding: 2px 14px;
            border-radius: 30px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* ===== 食谱卡片 ===== */
        .recipe-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #efe6db;
            transition: 0.4s;
            height: 100%;
        }
        .recipe-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(198, 122, 58, 0.08);
            border-color: #d4c0b0;
        }
        .recipe-card img {
            height: 160px;
            object-fit: cover;
            width: 100%;
            transition: 0.6s;
        }
        .recipe-card:hover img { transform: scale(1.03); }
        .recipe-card .card-body { padding: 16px 18px 20px; }
        .recipe-card .card-title {
            font-weight: 700;
            font-size: 0.92rem;
            color: #2d1e12;
            margin-bottom: 2px;
        }
        .recipe-card .meta {
            color: #8a7a6a;
            font-size: 0.78rem;
            font-weight: 500;
        }
        .recipe-card .meta i { color: #c67a3a; }

        /* ===== 页脚 ===== */
        .footer-cute {
            background: #f5ede4;
            color: #5a4a3a;
            padding: 2.5rem 0 2rem;
            margin-top: 3.5rem;
            border-top: 1px solid #e8d5c0;
        }
        .footer-cute .brand-foot {
            font-weight: 700;
            color: #c67a3a;
            font-size: 1.1rem;
        }
        .footer-cute a {
            color: #7a6a5a;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            margin: 0 10px;
        }
        .footer-cute a:hover { color: #c67a3a; }

        /* ===== 响应式 ===== */
        @media (max-width: 992px) {
            .hero-section { padding: 2.5rem 2rem; }
            .hero-title { font-size: 2.4rem; }
        }
        @media (max-width: 768px) {
            .hero-section { padding: 2rem 1.5rem; border-radius: 24px; }
            .hero-title { font-size: 1.8rem; }
            .hero-title .highlight { padding: 0 12px; }
            .hero-section::after { font-size: 5rem; }
            .search-wrapper { max-width: 100%; }
            .section-header h4 { font-size: 1.1rem; }
            .section-header .icon-wrap { width: 36px; height: 36px; font-size: 1rem; }
            .tag-item { padding: 6px 14px; font-size: 0.72rem; }
            .rank-grid { grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); }
            .restaurant-card .img-wrap { height: 160px; }
        }
        @media (max-width: 576px) {
            .hero-title { font-size: 1.5rem; }
            .hero-search input { padding: 12px 16px; font-size: 0.85rem; }
            .hero-search button { padding: 0 18px; font-size: 0.8rem; }
            .hero-section { padding: 1.5rem 1rem; }
            .tag-item { padding: 5px 12px; font-size: 0.68rem; }
            .tag-cloud { gap: 6px; }
        }
    </style>
</head>
<body>

<!-- ===== 导航栏 ===== -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <span class="brand-icon">🍜</span>
            一人食地图
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <div class="search-wrapper mx-auto my-2 my-lg-0">
                <select id="citySelect">
                    <option value="北京" selected>📍 北京</option>
                    <option value="上海">📍 上海</option>
                    <option value="广州">📍 广州</option>
                    <option value="深圳">📍 深圳</option>
                </select>
                <input type="search" placeholder="搜店名、菜系..." id="searchInput" />
                <button onclick="doSearch()"><i class="bi bi-search"></i> 搜索</button>
            </div>
            <div class="d-flex ms-2 gap-2">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="user_profile.php" class="btn btn-primary-cute btn-sm">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['nickname'] ?? '用户') ?>
                    </a>
                    <a href="logout.php" class="btn btn-outline-cute btn-sm">退出</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-cute btn-sm">登录</a>
                    <a href="register.php" class="btn btn-primary-cute btn-sm">注册</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- ===== Hero ===== -->
<main class="container">
    <div class="hero-section">
        <span class="floating-emoji">🍚</span>
        <span class="floating-emoji">🥢</span>
        <span class="floating-emoji">🍣</span>

        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="hero-title">
                    让每一顿 <span class="highlight">一人食</span><br>
                    都吃得明白、吃得舒心
                </h1>
                <p class="hero-sub">
                    <i class="bi bi-geo-alt-fill"></i>
                    发现城市里最适合独自用餐的宝藏小店
                </p>
                <div class="hero-search">
                    <input type="text" placeholder="输入你想去的城市或店名..." id="heroSearch" />
                    <button onclick="doHeroSearch()"><i class="bi bi-search"></i> 搜一搜</button>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-end">
                <span style="font-size:5.5rem; opacity:0.3; display:inline-block; animation: float 6s ease-in-out infinite;">🍽️</span>
            </div>
        </div>
    </div>

    <!-- ===== 标签 ===== -->
    <div class="tag-cloud">
        <a href="tags.php?tag=单人吧台" class="tag-item"><i class="bi bi-person-standing"></i> 单人吧台</a>
        <a href="tags.php?tag=独立隔间" class="tag-item"><i class="bi bi-boxes"></i> 独立隔间</a>
        <a href="tags.php?tag=小份菜" class="tag-item"><i class="bi bi-egg-fried"></i> 小份菜</a>
        <a href="tags.php?tag=安静无推销" class="tag-item"><i class="bi bi-volume-mute-fill"></i> 安静无推销</a>
        <a href="tags.php?tag=单人套餐" class="tag-item"><i class="bi bi-cup-straw"></i> 单人套餐</a>
        <a href="tags.php?tag=平价单人餐" class="tag-item"><i class="bi bi-coin"></i> 平价单人餐</a>
    </div>

    <!-- ===== 为你推荐 ===== -->
    <div class="section-header">
        <span class="icon-wrap"><i class="bi bi-heart-fill"></i></span>
        <h4>为你推荐</h4>
        <span class="line"></span>
        <a href="restaurants.php" class="more-link">查看全部 →</a>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach($recommendRestaurants as $restaurant):
            $tags = array_filter(explode(',', $restaurant['tags'] ?? ''));
        ?>
        <div class="col">
            <div class="restaurant-card">
                <div class="img-wrap">
                    <img src="<?= htmlspecialchars($restaurant['cover_img'] ?? 'https://picsum.photos/seed/r' . $restaurant['rid'] . '/400/260') ?>" alt="<?= htmlspecialchars($restaurant['r_name']) ?>" />
                    <span class="score-badge"><i class="bi bi-star-fill"></i> <?= number_format($restaurant['score'] ?? 0, 1) ?></span>
                </div>
                <div class="card-body">
                    <h6 class="card-title"><?= htmlspecialchars($restaurant['r_name']) ?></h6>
                    <p class="card-sub"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($restaurant['address'] ?? '') ?></p>
                    <div class="tags-wrap">
                        <?php foreach($tags as $t): ?>
                            <span class="tag-sm">#<?= htmlspecialchars(trim($t)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <a href="restaurant_detail.php?rid=<?= $restaurant['rid'] ?>" class="btn btn-primary-cute btn-sm w-100">去看看</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ===== 城市榜单 ===== -->
    <div class="section-header">
        <span class="icon-wrap"><i class="bi bi-trophy-fill"></i></span>
        <h4>城市榜单</h4>
        <span class="line"></span>
    </div>

    <div class="rank-grid">
        <a href="rank.php?type=cheap" class="rank-entry">
            <div class="icon">🍚</div>
            <h6>平价单人餐榜</h6>
            <p class="text-muted">人均 ≤ 40 · 高分优选</p>
            <span class="badge-rank">TOP 10</span>
        </a>
        <a href="rank.php?type=quiet" class="rank-entry">
            <div class="icon">🕊️</div>
            <h6>治愈安静小店榜</h6>
            <p class="text-muted">私密 · 氛围感拉满</p>
            <span class="badge-rank">TOP 10</span>
        </a>
        <a href="rank.php?type=set" class="rank-entry">
            <div class="icon">🍱</div>
            <h6>单人简餐榜</h6>
            <p class="text-muted">套餐 · 小份菜精选</p>
            <span class="badge-rank">TOP 10</span>
        </a>
    </div>

<!-- ===== 智能推荐入口 ===== -->
<div style="margin: 32px 0 16px;">
    <a href="recommend.php" class="btn btn-primary-cute" style="padding:14px 48px;font-size:1.05rem;display:inline-flex;align-items:center;gap:10px;border-radius:60px;box-shadow:0 8px 32px rgba(198,122,58,0.2);">
        <i class="bi bi-magic" style="font-size:1.3rem;"></i>
        智能推荐 · 为你找店
        <i class="bi bi-arrow-right"></i>
    </a>
    <p style="color:#8a7a6a;font-size:0.85rem;margin-top:6px;">
        <i class="bi bi-info-circle" style="color:#c67a3a;"></i>
        根据位置、预算和口味，帮你找到最适合的一人食门店
    </p>
</div>

    <!-- ===== 一人食谱 ===== -->
    <div class="section-header">
        <span class="icon-wrap"><i class="bi bi-book-fill"></i></span>
        <h4>一人食谱推荐</h4>
        <span class="line"></span>
        <a href="recipes.php" class="more-link">更多 →</a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach($recipes as $recipe): ?>
        <div class="col">
            <div class="recipe-card">
                <img src="<?= htmlspecialchars($recipe['food_img'] ?? 'https://picsum.photos/seed/p' . $recipe['pid'] . '/400/250') ?>" alt="<?= htmlspecialchars($recipe['food_name']) ?>" />
                <div class="card-body">
                    <h6 class="card-title"><?= htmlspecialchars($recipe['food_name']) ?></h6>
                    <p class="meta"><i class="bi bi-coin"></i> ¥<?= number_format($recipe['price'] ?? 0, 0) ?></p>
                    <a href="recipe_detail.php?pid=<?= $recipe['pid'] ?>" class="btn btn-primary-cute btn-sm w-100">学做</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</main>

<!-- ===== 页脚 ===== -->
<footer class="footer-cute">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <p class="mb-1">
                    <span class="brand-foot">🍜 一人食地图</span>
                    <span style="color:#8a7a6a;">· 让每一顿一人食都吃得明白</span>
                </p>
                <p class="small">
                    <a href="#">关于我们</a>
                    <a href="merchant_apply.php">商户入驻</a>
                    <a href="#">联系方式</a>
                    <a href="#">帮助中心</a>
                </p>
                <p class="small mb-0" style="color:#b5a898;">© 2026 一人食地图 · 温暖你的每一餐</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/site-enhancements.js"></script>
<script>
function doSearch() {
    var keyword = document.getElementById('searchInput').value.trim();
    var city = document.getElementById('citySelect').value;
    if (keyword) {
        window.location.href = 'restaurants.php?keyword=' + encodeURIComponent(keyword) + '&city=' + encodeURIComponent(city);
    } else {
        alert('请输入搜索关键词');
    }
}
function doHeroSearch() {
    var keyword = document.getElementById('heroSearch').value.trim();
    if (keyword) {
        window.location.href = 'restaurants.php?keyword=' + encodeURIComponent(keyword);
    } else {
        alert('请输入你想去的城市或店名');
    }
}
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') doSearch();
});
document.getElementById('heroSearch').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') doHeroSearch();
});
</script>
</body>
</html>
