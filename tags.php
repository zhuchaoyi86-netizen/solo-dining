<?php
require_once 'config.php';

// 获取标签参数
$tag = $_GET['tag'] ?? '';

// 构建查询
if ($tag) {
    $stmt = $pdo->prepare("SELECT * FROM restaurant WHERE status = 1 AND tags LIKE ? ORDER BY score DESC");
    $stmt->execute(["%$tag%"]);
    $restaurants = $stmt->fetchAll();
} else {
    $stmt = $pdo->query("SELECT * FROM restaurant WHERE status = 1 ORDER BY score DESC LIMIT 12");
    $restaurants = $stmt->fetchAll();
}

// 所有标签列表
$allTags = ['单人吧台', '独立隔间', '小份菜', '安静无推销', '单人套餐', '平价单人餐'];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>标签筛选 · 一人食地图</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Quicksand', sans-serif;
            background: #fcf9f2;
            color: #3d2c1e;
            min-height: 100vh;
        }
        .navbar-custom {
            background: rgba(255, 248, 225, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 2px solid #f5e6c8;
            padding: 10px 0;
        }
        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #d48c3c !important;
        }
        .navbar-custom .navbar-brand i { margin-right: 6px; }

        .search-wrapper {
            display: flex;
            align-items: stretch;
            background: white;
            border-radius: 50px;
            border: 2px solid #f0e0c8;
            overflow: hidden;
            max-width: 480px;
            width: 100%;
        }
        .search-wrapper select {
            border: none;
            background: transparent;
            padding: 8px 14px;
            font-weight: 600;
            font-size: 0.85rem;
            color: #5a4a3a;
            outline: none;
            border-right: 1px solid #f0e0c8;
            cursor: pointer;
        }
        .search-wrapper input {
            border: none;
            flex: 1;
            padding: 8px 14px;
            font-size: 0.9rem;
            outline: none;
            background: transparent;
        }
        .search-wrapper button {
            border: none;
            background: #d48c3c;
            color: white;
            padding: 0 20px;
            transition: 0.3s;
        }
        .search-wrapper button:hover { background: #b87830; }

        .btn-primary-cute {
            background: #d48c3c;
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 50px;
            padding: 8px 24px;
            transition: 0.3s;
        }
        .btn-primary-cute:hover { background: #b87830; color: white; }
        .btn-outline-cute {
            border: 2px solid #d48c3c;
            color: #d48c3c;
            border-radius: 50px;
            font-weight: 600;
            background: transparent;
            padding: 6px 20px;
            transition: 0.3s;
        }
        .btn-outline-cute:hover { background: #d48c3c; color: white; }

        /* ===== 标签云 ===== */
        .tag-cloud {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin: 24px 0 32px;
        }
        .tag-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: white;
            border: 2px solid #f0e0c8;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.88rem;
            color: #5a4a3a;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }
        .tag-item:hover {
            border-color: #d48c3c;
            background: #fdf6ed;
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(212, 140, 60, 0.15);
        }
        .tag-item.active {
            background: #d48c3c;
            border-color: #d48c3c;
            color: white;
        }
        .tag-item.active:hover {
            background: #b87830;
            border-color: #b87830;
        }
        .tag-item i { font-size: 1.1rem; }
        .tag-item .count {
            background: rgba(0,0,0,0.06);
            padding: 0 10px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        .tag-item.active .count { background: rgba(255,255,255,0.2); }

        /* ===== 卡片 ===== */
        .restaurant-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            border: 1px solid #f5ede4;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            height: 100%;
        }
        .restaurant-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 48px rgba(212, 140, 60, 0.12);
            border-color: #e8d5c0;
        }
        .restaurant-card .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .restaurant-card .card-body { padding: 18px 20px 22px; }
        .restaurant-card .card-title {
            font-weight: 700;
            color: #3d2c1e;
            font-size: 1.05rem;
        }
        .restaurant-card .score {
            color: #d48c3c;
            font-weight: 700;
        }
        .restaurant-card .score i { color: #f5b342; margin-right: 4px; }
        .restaurant-card .meta { color: #8a7a6a; font-size: 0.82rem; }
        .restaurant-card .tags-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin: 6px 0 10px;
        }
        .restaurant-card .tag-sm {
            background: #f5ede4;
            color: #7a6a5a;
            font-size: 0.65rem;
            font-weight: 600;
            padding: 2px 12px;
            border-radius: 30px;
        }

        /* ===== 页脚 ===== */
        .footer-cute {
            background: #f5ede4;
            color: #5a4a3a;
            padding: 2rem 0;
            margin-top: 3rem;
            border-top: 2px solid #e8d5c0;
        }
        .footer-cute a { color: #7a6a5a; text-decoration: none; font-weight: 500; }
        .footer-cute a:hover { color: #d48c3c; }

        .result-stats {
            color: #7a6a5a;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }
        .result-stats strong { color: #d48c3c; }

        @media (max-width: 768px) {
            .tag-item { padding: 6px 16px; font-size: 0.78rem; }
            .search-wrapper { max-width: 100%; }
        }
    </style>
</head>
<body>

<!-- ===== 导航栏 ===== -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-egg-fried"></i> 一人食地图</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <div class="search-wrapper mx-auto my-2 my-lg-0">
                <select id="citySelect"><option selected>北京</option><option>上海</option><option>广州</option><option>深圳</option></select>
                <input type="search" placeholder="搜店名、菜系..." id="searchInput" />
                <button onclick="doSearch()"><i class="bi bi-search"></i></button>
            </div>
            <div class="d-flex ms-2 gap-2">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="user_profile.php" class="btn btn-primary-cute btn-sm">👤 <?= htmlspecialchars($_SESSION['nickname'] ?? '用户') ?></a>
                    <a href="logout.php" class="btn btn-outline-cute btn-sm">退出</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-cute btn-sm">登录</a>
                    <a href="register.php" class="btn btn-primary-cute btn-sm">注册</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- ===== 主要内容 ===== -->
<main class="container">

    <!-- ===== 标签云（可点击筛选） ===== -->
    <div class="tag-cloud">
        <a href="tags.php" class="tag-item <?= empty($tag) ? 'active' : '' ?>">
            <i class="bi bi-grid-3x3-gap-fill"></i> 全部
        </a>
        <?php foreach($allTags as $t):
            // 统计每个标签的门店数量
            $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM restaurant WHERE status = 1 AND tags LIKE ?");
            $stmtCount->execute(["%$t%"]);
            $count = $stmtCount->fetchColumn();
        ?>
        <a href="tags.php?tag=<?= urlencode($t) ?>" class="tag-item <?= $tag === $t ? 'active' : '' ?>">
            <i class="bi bi-tag-fill"></i> <?= $t ?>
            <span class="count"><?= $count ?></span>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- ===== 结果统计 ===== -->
    <div class="result-stats">
        <?php if($tag): ?>
            找到 <strong><?= count($restaurants) ?></strong> 家带有「<strong><?= htmlspecialchars($tag) ?></strong>」标签的门店
        <?php else: ?>
            显示全部 <strong><?= count($restaurants) ?></strong> 家门店
        <?php endif; ?>
    </div>

    <!-- ===== 门店列表 ===== -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach($restaurants as $restaurant):
            $tags = array_filter(explode(',', $restaurant['tags'] ?? ''));
        ?>
        <div class="col">
            <div class="restaurant-card">
                <img src="<?= htmlspecialchars($restaurant['cover_img'] ?? 'https://picsum.photos/seed/r' . $restaurant['rid'] . '/400/250') ?>" class="card-img-top" alt="<?= htmlspecialchars($restaurant['r_name']) ?>" />
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="card-title"><?= htmlspecialchars($restaurant['r_name']) ?></h5>
                        <span class="score"><i class="bi bi-star-fill"></i> <?= number_format($restaurant['score'] ?? 0, 1) ?></span>
                    </div>
                    <p class="meta mb-1"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($restaurant['address'] ?? '') ?></p>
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

        <?php if(empty($restaurants)): ?>
        <div class="col-12">
            <div class="text-center py-5" style="background:white; border-radius:24px; border:2px dashed #f0e0c8;">
                <i class="bi bi-emoji-frown fs-1" style="color:#d4c8b8;"></i>
                <h5 class="mt-3">没有找到带有「<?= htmlspecialchars($tag) ?>」标签的门店</h5>
                <p class="text-muted">试试其他标签，或 <a href="merchant_apply.php" style="color:#d48c3c;">推荐门店</a></p>
            </div>
        </div>
        <?php endif; ?>
    </div>

</main>

<!-- ===== 页脚 ===== -->
<footer class="footer-cute">
    <div class="container text-center">
        <p class="mb-1"><i class="bi bi-egg-fried" style="color:#d48c3c;"></i> 一人食地图 · 让每一顿一人食都吃得明白</p>
        <p class="small"><a href="#">关于我们</a> · <a href="merchant_apply.php">商户入驻</a> · <a href="#">联系方式</a></p>
        <p class="small mb-0 text-muted">© 2026 一人食地图 · 温暖你的每一餐</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') doSearch();
});
</script>
</body>
</html>