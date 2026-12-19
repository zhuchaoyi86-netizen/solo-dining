<?php
require_once 'config.php';

// 获取推荐门店（按评分排序）
$stmt = $pdo->query("SELECT * FROM restaurant WHERE status = 1 ORDER BY score DESC LIMIT 12");
$restaurants = $stmt->fetchAll();

// 获取所有门店标签
$all_tags = [];
foreach ($restaurants as $r) {
    $tags = explode(',', $r['tags'] ?? '');
    foreach ($tags as $t) {
        $t = trim($t);
        if ($t) $all_tags[$t] = ($all_tags[$t] ?? 0) + 1;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>智能推荐 · 一人食地图</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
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

        /* ===== 推荐条件面板 ===== */
        .filter-panel {
            background: white;
            border-radius: 24px;
            padding: 1.8rem 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid #efe6db;
            position: sticky;
            top: 80px;
        }
        .filter-panel h5 {
            font-weight: 800;
            color: #2d1e12;
            margin-bottom: 16px;
        }
        .filter-panel h5 i { color: #c67a3a; }
        .filter-panel .form-label {
            font-weight: 600;
            font-size: 0.82rem;
            color: #5a4a3a;
            display: block;
            margin-bottom: 4px;
        }
        .filter-panel .form-control,
        .filter-panel .form-select {
            border-radius: 14px;
            border: 1.5px solid #efe6db;
            padding: 10px 16px;
            font-size: 0.85rem;
            font-family: 'Quicksand', sans-serif;
            background: #faf6ef;
            transition: 0.3s;
        }
        .filter-panel .form-control:focus,
        .filter-panel .form-select:focus {
            border-color: #c67a3a;
            box-shadow: 0 0 0 4px rgba(198,122,58,0.08);
            background: white;
        }
        .filter-panel .tag-group {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 6px;
        }
        .filter-panel .tag-group .tag-option {
            background: #faf6ef;
            border: 1.5px solid #efe6db;
            padding: 4px 14px;
            border-radius: 30px;
            font-size: 0.72rem;
            font-weight: 600;
            color: #7a6a5a;
            cursor: pointer;
            transition: 0.3s;
        }
        .filter-panel .tag-group .tag-option:hover {
            border-color: #c67a3a;
            color: #c67a3a;
        }
        .filter-panel .tag-group .tag-option.active {
            background: #c67a3a;
            border-color: #c67a3a;
            color: white;
        }
        .filter-panel .price-range {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: #8a7a6a;
        }
        .filter-panel .price-range .value {
            font-weight: 700;
            color: #c67a3a;
        }
        .filter-panel input[type="range"] {
            width: 100%;
            accent-color: #c67a3a;
            padding: 0;
        }

        .btn-recommend {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            font-family: 'Quicksand', sans-serif;
            color: white;
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            transition: 0.3s;
            box-shadow: 0 4px 16px rgba(198,122,58,0.2);
            margin-top: 16px;
        }
        .btn-recommend:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(198,122,58,0.3);
        }

        /* ===== 推荐结果 ===== */
        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 8px;
        }
        .result-header h5 {
            font-weight: 700;
            color: #2d1e12;
            margin: 0;
        }
        .result-header h5 i { color: #c67a3a; }
        .result-header .count {
            color: #c67a3a;
            font-weight: 700;
        }
        .result-header .sort-hint {
            color: #8a7a6a;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .recommend-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #efe6db;
            transition: 0.4s;
            margin-bottom: 16px;
        }
        .recommend-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.06);
            border-color: #d4c0b0;
        }
        .recommend-card .row { margin: 0; }
        .recommend-card .img-col {
            padding: 0;
            min-height: 140px;
        }
        .recommend-card .img-col img {
            width: 100%;
            height: 100%;
            min-height: 140px;
            object-fit: cover;
        }
        .recommend-card .body-col {
            padding: 16px 20px;
        }
        .recommend-card .body-col .name {
            font-weight: 700;
            font-size: 1.05rem;
            color: #2d1e12;
        }
        .recommend-card .body-col .tag {
            background: #f5ede4;
            color: #7a6a5a;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 2px 12px;
            border-radius: 30px;
            text-transform: uppercase;
        }
        .recommend-card .body-col .score {
            color: #f5b342;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .recommend-card .body-col .meta {
            color: #8a7a6a;
            font-size: 0.82rem;
        }
        .recommend-card .body-col .meta i { color: #c67a3a; }
        .recommend-card .body-col .actions {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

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

        .footer-cute {
            background: #f5ede4;
            padding: 2rem 0;
            margin-top: 3rem;
            border-top: 1px solid #e8d5c0;
        }
        .footer-cute a { color: #7a6a5a; font-weight: 500; margin: 0 10px; }
        .footer-cute a:hover { color: #c67a3a; }

        @media (max-width: 768px) {
            .filter-panel { position: relative; top: 0; margin-bottom: 20px; padding: 1.2rem; }
            .recommend-card .img-col { min-height: 100px; }
            .recommend-card .img-col img { min-height: 100px; }
        }
        @media (max-width: 576px) {
            .search-wrapper { max-width: 100%; }
            .filter-panel { padding: 1rem; }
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
                    <option value="北京" selected>📍 北京</option>
                    <option value="上海">📍 上海</option>
                    <option value="广州">📍 广州</option>
                    <option value="深圳">📍 深圳</option>
                </select>
                <input type="search" placeholder="搜店名、菜系..." id="searchInput" />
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
<main class="container my-4">

    <div class="row g-4">
        <!-- ===== 左列：推荐条件 ===== -->
        <div class="col-lg-4">
            <div class="filter-panel">
                <h5><i class="bi bi-magic"></i> 推荐条件</h5>

                <!-- 位置 -->
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-geo-alt-fill" style="color:#c67a3a;"></i> 位置</label>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary-cute btn-sm" onclick="getLocation()">
                            <i class="bi bi-crosshair"></i> 定位
                        </button>
                        <input type="text" class="form-control form-control-sm" placeholder="或手动输入地址" id="locationInput" />
                    </div>
                </div>

                <!-- 预算 -->
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-coin" style="color:#c67a3a;"></i> 预算区间</label>
                    <div class="price-range">
                        <span>¥0</span>
                        <span class="value" id="priceDisplay">¥100</span>
                        <span>¥200+</span>
                    </div>
                    <input type="range" class="form-range" min="0" max="200" value="100" step="5" id="priceRange" oninput="document.getElementById('priceDisplay').textContent='¥'+this.value" />
                </div>

                <!-- 口味偏好 -->
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-utensils" style="color:#c67a3a;"></i> 口味偏好</label>
                    <div class="tag-group" id="tasteGroup">
                        <span class="tag-option" data-taste="日料">日料</span>
                        <span class="tag-option" data-taste="韩餐">韩餐</span>
                        <span class="tag-option" data-taste="西餐">西餐</span>
                        <span class="tag-option" data-taste="中餐">中餐</span>
                        <span class="tag-option" data-taste="咖啡甜品">咖啡甜品</span>
                        <span class="tag-option" data-taste="面食米粉">面食米粉</span>
                    </div>
                </div>

                <!-- 特殊标签 -->
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-tags" style="color:#c67a3a;"></i> 特殊标签</label>
                    <div class="tag-group" id="tagGroup">
                        <span class="tag-option" data-tag="单人吧台">单人吧台</span>
                        <span class="tag-option" data-tag="独立隔间">独立隔间</span>
                        <span class="tag-option" data-tag="小份菜">小份菜</span>
                        <span class="tag-option" data-tag="安静无推销">安静无推销</span>
                        <span class="tag-option" data-tag="单人套餐">单人套餐</span>
                        <span class="tag-option" data-tag="平价单人餐">平价单人餐</span>
                    </div>
                </div>

                <button class="btn-recommend" onclick="doRecommend()">
                    <i class="bi bi-rocket-takeoff"></i> 开始推荐
                </button>
            </div>
        </div>

        <!-- ===== 右列：推荐结果 ===== -->
        <div class="col-lg-8">
            <div class="result-header">
                <h5><i class="bi bi-list-ul"></i> 推荐结果 <span class="count" id="resultCount">(共 <?= count($restaurants) ?> 家)</span></h5>
                <span class="sort-hint">⭐ 按评分由高到低排序</span>
            </div>

            <div id="resultContainer">
                <?php if(!empty($restaurants)): ?>
                    <?php foreach($restaurants as $r):
                        $tags = array_filter(explode(',', $r['tags'] ?? ''));
                    ?>
                    <div class="recommend-card">
                        <div class="row">
                            <div class="col-md-4 img-col">
                                <img src="<?= htmlspecialchars($r['cover_img'] ?? 'https://picsum.photos/seed/r' . $r['rid'] . '/400/300') ?>" alt="<?= htmlspecialchars($r['r_name']) ?>" />
                            </div>
                            <div class="col-md-8 body-col">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="name"><?= htmlspecialchars($r['r_name']) ?></span>
                                        <?php if(!empty($tags)): ?>
                                            <span class="tag"><?= htmlspecialchars($tags[0]) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="score"><i class="bi bi-star-fill"></i> <?= number_format($r['score'] ?? 0, 1) ?></span>
                                </div>
                                <div class="meta"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($r['address'] ?? '') ?></div>
                                <div class="meta"><i class="bi bi-tag"></i> <?= htmlspecialchars($r['category'] ?? '') ?></div>
                                <div class="actions">
                                    <a href="restaurant_detail.php?rid=<?= $r['rid'] ?>" class="btn btn-primary-cute btn-sm">查看详情</a>
                                    <a href="#" class="btn btn-outline-cute btn-sm" onclick="alert('🗺️ 导航功能开发中')">路线</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="icon">🔍</div>
                        <h5>还没有门店数据</h5>
                        <p>快去后台添加门店吧！</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</main>

<!-- ===== 页脚 ===== -->
<footer class="footer-cute">
    <div class="container text-center">
        <p class="mb-1">🍜 一人食地图 · 让每一顿一人食都吃得明白</p>
        <p class="small">
            <a href="#">关于我们</a>
            <a href="merchant_apply.php">商户入驻</a>
            <a href="#">联系方式</a>
        </p>
        <p class="small mb-0 text-muted">© 2026 一人食地图 · 温暖你的每一餐</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ===== 搜索 =====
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

// ===== 定位 =====
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                alert('📍 定位成功：经度 ' + pos.coords.longitude.toFixed(4) + '，纬度 ' + pos.coords.latitude.toFixed(4));
            },
            function() {
                alert('📍 定位失败，已使用默认位置（北京）');
            }
        );
    } else {
        alert('📍 定位功能不可用，已使用默认位置（北京）');
    }
}

// ===== 标签切换 =====
document.querySelectorAll('.tag-option').forEach(function(el) {
    el.addEventListener('click', function() {
        this.classList.toggle('active');
    });
});

// ===== 推荐 =====
function doRecommend() {
    var price = document.getElementById('priceRange').value;
    var location = document.getElementById('locationInput').value.trim() || '北京';

    // 获取选中的口味
    var tastes = [];
    document.querySelectorAll('#tasteGroup .tag-option.active').forEach(function(el) {
        tastes.push(el.dataset.taste);
    });

    // 获取选中的标签
    var tags = [];
    document.querySelectorAll('#tagGroup .tag-option.active').forEach(function(el) {
        tags.push(el.dataset.tag);
    });

    var msg = '🚀 正在推荐...\n';
    msg += '📍 位置：' + location + '\n';
    msg += '💰 预算：¥' + price + '\n';
    if (tastes.length) msg += '🍽️ 口味：' + tastes.join('、') + '\n';
    if (tags.length) msg += '🏷️ 标签：' + tags.join('、') + '\n';
    alert(msg + '\n（演示版显示全部门店）');
}
</script>

</body>
</html>