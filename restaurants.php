<?php
require_once 'config.php';

// 获取筛选参数
$keyword = $_GET['keyword'] ?? '';
$city = $_GET['city'] ?? '';

// 构建查询条件
$conditions = ["status = 1"];
$params = [];

if ($keyword) {
    $conditions[] = "(r_name LIKE ? OR category LIKE ? OR address LIKE ? OR tags LIKE ?
        OR EXISTS (SELECT 1 FROM recipe WHERE recipe.rid=restaurant.rid AND food_name LIKE ?))";
    $params = array_fill(0, 5, "%$keyword%");
}
if ($city) {
    $conditions[] = "address LIKE ?";
    $params[] = "%$city%";
}

$where = implode(' AND ', $conditions);
$sql = "SELECT * FROM restaurant WHERE $where ORDER BY score DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$restaurants = $stmt->fetchAll();

$total = count($restaurants);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>门店列表 · 一人食地图</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/site-enhancements.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Quicksand', sans-serif;
            background: #faf6ef;
            color: #3d2c1e;
            min-height: 100vh;
        }
        a { text-decoration: none; }

        /* ===== 导航栏 ===== */
        .navbar-custom {
            background: rgba(255, 252, 248, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(210, 180, 140, 0.15);
            padding: 10px 0;
        }
        .navbar-custom .navbar-brand {
            font-weight: 800;
            color: #c67a3a !important;
            font-size: 1.3rem;
        }
        .navbar-custom .navbar-brand .brand-icon {
            background: linear-gradient(135deg, #c67a3a, #e8a75d);
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 6px;
        }
        .search-wrapper {
            display: flex;
            background: white;
            border-radius: 60px;
            border: 1.5px solid #efe6db;
            overflow: hidden;
            max-width: 440px;
            width: 100%;
        }
        .search-wrapper select {
            border: none;
            background: transparent;
            padding: 8px 14px;
            font-weight: 600;
            font-size: 0.8rem;
            color: #5a4a3a;
            outline: none;
            border-right: 1px solid #efe6db;
            cursor: pointer;
        }
        .search-wrapper input {
            border: none;
            flex: 1;
            padding: 8px 14px;
            font-size: 0.85rem;
            outline: none;
            background: transparent;
        }
        .search-wrapper input::placeholder { color: #b5a898; }
        .search-wrapper button {
            border: none;
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            color: white;
            padding: 0 20px;
            transition: 0.3s;
        }
        .search-wrapper button:hover { opacity: 0.85; }

        .btn-primary-cute {
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 60px;
            padding: 7px 22px;
            transition: 0.3s;
            font-size: 0.82rem;
        }
        .btn-primary-cute:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(198,122,58,0.25); color: white; }
        .btn-outline-cute {
            border: 1.5px solid #d4c0b0;
            color: #7a6a5a;
            border-radius: 60px;
            font-weight: 600;
            background: transparent;
            padding: 6px 18px;
            font-size: 0.82rem;
            transition: 0.3s;
        }
        .btn-outline-cute:hover { border-color: #c67a3a; color: #c67a3a; }

        /* ===== 筛选栏 ===== */
        .filter-section {
            background: white;
            border-radius: 24px;
            padding: 1.5rem 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid #efe6db;
            margin-top: 24px;
        }
        .filter-section .filter-label {
            font-weight: 600;
            font-size: 0.78rem;
            color: #8a7a6a;
            display: block;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .filter-section .form-control,
        .filter-section .form-select {
            border-radius: 14px;
            border: 1.5px solid #efe6db;
            padding: 10px 16px;
            font-size: 0.88rem;
            font-family: 'Quicksand', sans-serif;
            background: #faf6ef;
            transition: 0.3s;
            color: #2d1e12;
        }
        .filter-section .form-control:focus,
        .filter-section .form-select:focus {
            border-color: #c67a3a;
            box-shadow: 0 0 0 4px rgba(198,122,58,0.08);
            background: white;
        }
        .filter-section .form-control::placeholder {
            color: #b5a898;
        }
        .filter-section .btn-search {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.9rem;
            font-family: 'Quicksand', sans-serif;
            color: white;
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            transition: 0.3s;
            box-shadow: 0 4px 16px rgba(198,122,58,0.15);
            margin-top: 4px;
        }
        .filter-section .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(198,122,58,0.25);
        }

        /* ===== 结果统计 ===== */
        .result-stats {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0 16px;
            padding: 12px 20px;
            background: white;
            border-radius: 16px;
            border: 1px solid #efe6db;
        }
        .result-stats .count {
            font-weight: 800;
            font-size: 1.3rem;
            color: #c67a3a;
        }
        .result-stats .text {
            color: #7a6a5a;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .result-stats .tags-hint {
            margin-left: auto;
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .result-stats .tags-hint .tag-hint {
            background: #f5ede4;
            color: #7a6a5a;
            font-size: 0.65rem;
            font-weight: 600;
            padding: 2px 12px;
            border-radius: 30px;
        }

        /* ===== 卡片 ===== */
        .restaurant-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid #efe6db;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            height: 100%;
        }
        .restaurant-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(198,122,58,0.08);
            border-color: #d4c0b0;
        }
        .restaurant-card .img-wrap {
            position: relative;
            height: 200px;
            overflow: hidden;
        }
        .restaurant-card .img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .restaurant-card:hover .img-wrap img {
            transform: scale(1.05);
        }
        .restaurant-card .img-wrap .score-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(8px);
            color: #f5b342;
            padding: 4px 14px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 4px;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .restaurant-card .img-wrap .score-badge i { font-size: 0.65rem; }
        .restaurant-card .card-body {
            padding: 18px 20px 22px;
        }
        .restaurant-card .card-body .name {
            font-weight: 700;
            font-size: 1.05rem;
            color: #2d1e12;
            margin-bottom: 2px;
        }
        .restaurant-card .card-body .address {
            color: #8a7a6a;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .restaurant-card .card-body .address i {
            color: #c67a3a;
            margin-right: 4px;
        }
        .restaurant-card .card-body .category {
            display: inline-block;
            background: #f5ede4;
            color: #7a6a5a;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 2px 14px;
            border-radius: 30px;
            margin: 6px 0 12px;
        }
        .restaurant-card .card-body .tags-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-bottom: 12px;
        }
        .restaurant-card .card-body .tag-sm {
            background: #faf6ef;
            color: #6a5a4a;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 2px 10px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* ===== 空状态 ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 24px;
            border: 2px dashed #efe6db;
        }
        .empty-state .icon {
            font-size: 4rem;
            color: #d4c8b8;
        }
        .empty-state h5 {
            margin-top: 16px;
            color: #5a4a3a;
            font-weight: 700;
        }
        .empty-state p {
            color: #8a7a6a;
            font-size: 0.9rem;
        }

        /* ===== 页脚 ===== */
        .footer-cute {
            background: #f5ede4;
            padding: 2rem 0;
            margin-top: 3rem;
            border-top: 1px solid #e8d5c0;
        }
        .footer-cute a { color: #7a6a5a; font-weight: 500; margin: 0 10px; }
        .footer-cute a:hover { color: #c67a3a; }

        /* ===== 响应式 ===== */
        @media (max-width: 768px) {
            .filter-section { padding: 1.2rem; }
            .result-stats { flex-wrap: wrap; }
            .result-stats .tags-hint { margin-left: 0; }
            .restaurant-card .img-wrap { height: 160px; }
        }
        @media (max-width: 576px) {
            .search-wrapper { max-width: 100%; }
            .filter-section { padding: 1rem; }
        }
    </style>
</head>
<body>

<!-- ===== 导航栏 ===== -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <span class="brand-icon">🍜</span> 一人食地图
        </a>
        <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <div class="search-wrapper mx-auto my-2 my-lg-0">
                <select id="citySelect">
                    <option value="">📍 全部</option>
                    <option value="北京" <?= $city === '北京' ? 'selected' : '' ?>>北京</option>
                    <option value="上海">上海</option>
                    <option value="广州">广州</option>
                    <option value="深圳">深圳</option>
                </select>
                <input type="search" placeholder="搜店名、菜品、标签或地址" id="searchInput" value="<?= htmlspecialchars($keyword) ?>" />
                <button onclick="doSearch()"><i class="bi bi-search"></i></button>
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

<!-- ===== 主要内容 ===== -->
<main class="container">

    <!-- ===== 筛选栏 ===== -->
    <div class="filter-section">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3 col-sm-6">
                <label class="filter-label"><i class="bi bi-geo-alt"></i> 城市</label>
                <select name="city" class="form-select">
                    <option value="">全部城市</option>
                    <option value="北京" <?= ($_GET['city'] ?? '') === '北京' ? 'selected' : '' ?>>北京</option>
                    <option value="上海">上海</option>
                    <option value="广州">广州</option>
                    <option value="深圳">深圳</option>
                </select>
            </div>
            <div class="col-md-4 col-sm-6">
                <label class="filter-label"><i class="bi bi-search"></i> 关键词</label>
                <input type="text" name="keyword" class="form-control" placeholder="搜店名、菜品、标签或地址" value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>" />
            </div>
            <div class="col-md-2 col-sm-4">
                <label class="filter-label">&nbsp;</label>
                <button type="submit" class="btn-search">
                    <i class="bi bi-search"></i> 搜索
                </button>
            </div>
            <div class="col-md-3 col-sm-8">
                <label class="filter-label"><i class="bi bi-sort-down"></i> 排序</label>
                <select name="sort" class="form-select">
                    <option value="score" selected>综合评分 ↓</option>
                    <option value="price">人均从低到高</option>
                    <option value="newest">最新收录</option>
                </select>
            </div>
        </form>
    </div>

    <!-- ===== 结果统计 ===== -->
    <div class="result-stats">
        <span class="count"><?= $total ?></span>
        <span class="text">家适合一人食的门店</span>
        <?php if($keyword): ?>
            <span class="text" style="background:#f5ede4;padding:2px 14px;border-radius:30px;font-size:0.8rem;">
                🔍 “<?= htmlspecialchars($keyword) ?>”
            </span>
        <?php endif; ?>
        <div class="tags-hint">
            <span class="tag-hint">🍜 单人友好</span>
            <span class="tag-hint">⭐ 高分优选</span>
        </div>
    </div>

    <!-- ===== 门店列表 ===== -->
    <?php if(!empty($restaurants)): ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach($restaurants as $restaurant):
            $tags = array_filter(explode(',', $restaurant['tags'] ?? ''));
        ?>
        <div class="col">
            <div class="restaurant-card">
                <div class="img-wrap">
                    <img src="<?= htmlspecialchars($restaurant['cover_img'] ?? 'https://picsum.photos/seed/r' . $restaurant['rid'] . '/400/260') ?>" alt="<?= htmlspecialchars($restaurant['r_name']) ?>" />
                    <span class="score-badge"><i class="bi bi-star-fill"></i> <?= number_format($restaurant['score'] ?? 0, 1) ?></span>
                </div>
                <div class="card-body">
                    <div class="name"><?= htmlspecialchars($restaurant['r_name']) ?></div>
                    <div class="address"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($restaurant['address'] ?? '') ?></div>
                    <span class="category"><?= htmlspecialchars($restaurant['category'] ?? '') ?></span>
                    <div class="tags-wrap">
                        <?php foreach($tags as $t): ?>
                            <span class="tag-sm">#<?= htmlspecialchars(trim($t)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <a href="restaurant_detail.php?rid=<?= $restaurant['rid'] ?>" class="btn btn-primary-cute btn-sm w-100">查看详情</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="icon">🔍</div>
        <h5>没有找到匹配的门店</h5>
        <p>试试调整筛选条件，或者 <a href="merchant_apply.php" style="color:#c67a3a;font-weight:600;">推荐门店</a> 给我们</p>
        <a href="restaurants.php" class="btn btn-primary-cute btn-sm mt-2">查看全部</a>
    </div>
    <?php endif; ?>

</main>

<!-- ===== 页脚 ===== -->
<footer class="footer-cute">
    <div class="container text-center">
        <p class="mb-1">🍜 一人食地图 · 让每一顿一人食都吃得明白</p>
        <p class="small">
            <a href="#">关于我们</a>
            <a href="merchant_apply.php">商户入驻</a>
            <a href="#">联系方式</a>
            <a href="#">帮助中心</a>
        </p>
        <p class="small mb-0 text-muted">© 2026 一人食地图 · 温暖你的每一餐</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/site-enhancements.js"></script>
<script>
function doSearch() {
    var keyword = document.getElementById('searchInput').value.trim();
    var city = document.getElementById('citySelect').value;
    var url = 'restaurants.php?';
    if (keyword) url += 'keyword=' + encodeURIComponent(keyword) + '&';
    if (city) url += 'city=' + encodeURIComponent(city);
    window.location.href = url;
}

document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') doSearch();
});
</script>
</body>
</html>
