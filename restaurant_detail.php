<?php
require_once __DIR__.'/review_fields.php';
require_once 'config.php';

$rid = isset($_GET['rid']) ? intval($_GET['rid']) : 0;
if ($rid <= 0) {
    header('Location: restaurants.php');
    exit;
}

// 获取门店信息
$stmt = $pdo->prepare("SELECT * FROM restaurant WHERE rid = ? AND status = 1");
$stmt->execute([$rid]);
$restaurant = $stmt->fetch();

if (!$restaurant) {
    header('Location: restaurants.php');
    exit;
}

// 获取推荐菜品
$stmt2 = $pdo->prepare("SELECT * FROM recipe WHERE rid = ? LIMIT 5");
$stmt2->execute([$rid]);
$recipes = $stmt2->fetchAll();

// 获取评价
$stmt3 = $pdo->prepare("SELECT r.*, u.nickname FROM review r JOIN user u ON r.uid = u.uid WHERE r.rid = ? AND r.score IS NOT NULL AND r.audit_status = 1 ORDER BY r.create_time DESC LIMIT 10");
$stmt3->execute([$rid]);
$reviews = $stmt3->fetchAll();

// 获取用户状态
$is_checkin = false;
$is_collect = false;
$user_review = null;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $stmt4 = $pdo->prepare("SELECT * FROM review WHERE uid = ? AND rid = ?");
    $stmt4->execute([$uid, $rid]);
    $user_review = $stmt4->fetch();
    if ($user_review) {
        $is_checkin = $user_review['is_checkin'] == 1;
        $is_collect = $user_review['is_collect'] == 1;
    }
}

// 获取消息
$action_msg = $_SESSION['action_msg'] ?? '';
unset($_SESSION['action_msg']);

// 解析标签
$tags = array_filter(explode(',', $restaurant['tags'] ?? ''));
$longitude = (float)($restaurant['longitude'] ?? 116.3103);
$latitude = (float)($restaurant['latitude'] ?? 39.9930);
$amapNavigationUrl = 'https://uri.amap.com/marker?position='
    . rawurlencode($longitude . ',' . $latitude)
    . '&name=' . rawurlencode($restaurant['r_name'])
    . '&src=yirenshiditu&coordinate=gaode&callnative=0';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($restaurant['r_name']) ?> · 一人食地图</title>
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
        }
        a { text-decoration: none; }

        /* 导航栏 */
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

        /* ===== 详情卡片 ===== */
        .detail-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid #efe6db;
            margin-bottom: 24px;
        }
        .detail-card:last-child { margin-bottom: 0; }

        .restaurant-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
        }
        .restaurant-header h2 {
            font-weight: 800;
            color: #2d1e12;
            font-size: 1.8rem;
        }
        .score-badge {
            background: linear-gradient(135deg, #f5b342, #f5a623);
            color: white;
            padding: 4px 18px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .score-badge i { font-size: 0.8rem; }

        .tag-group {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin: 8px 0 4px;
        }
        .tag-group .tag {
            background: #f5ede4;
            color: #6a5a4a;
            padding: 4px 16px;
            border-radius: 30px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px 24px;
            margin: 12px 0;
            color: #5a4a3a;
            font-size: 0.9rem;
        }
        .info-grid .item i { color: #c67a3a; width: 20px; }

        /* ===== 五维评分 ===== */
        .score-bar-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 6px;
        }
        .score-bar-wrap .label {
            width: 90px;
            font-weight: 600;
            font-size: 0.82rem;
            color: #5a4a3a;
            flex-shrink: 0;
        }
        .score-bar-wrap .progress {
            flex: 1;
            height: 6px;
            border-radius: 10px;
            background: #efe6db;
            overflow: hidden;
        }
        .score-bar-wrap .progress .bar {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, #f5b342, #d48c4a);
            transition: width 0.8s ease;
        }
        .score-bar-wrap .value {
            width: 36px;
            font-weight: 700;
            font-size: 0.82rem;
            color: #c67a3a;
            text-align: right;
            flex-shrink: 0;
        }

        /* ===== 操作按钮 ===== */
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #efe6db;
        }
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 22px;
            border-radius: 60px;
            font-weight: 700;
            font-size: 0.85rem;
            border: 1.5px solid #d4c0b0;
            color: #7a6a5a;
            background: transparent;
            transition: 0.3s;
            cursor: pointer;
            text-decoration: none;
        }
        .action-btn:hover {
            border-color: #c67a3a;
            color: #c67a3a;
            transform: translateY(-2px);
        }
        .action-btn.active {
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            border-color: #c67a3a;
            color: white;
            box-shadow: 0 4px 16px rgba(198,122,58,0.2);
        }
        .action-btn.active:hover { opacity: 0.85; transform: translateY(-2px); }
        .action-btn.primary {
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            border-color: #c67a3a;
            color: white;
        }
        .action-btn.primary:hover { opacity: 0.85; transform: translateY(-2px); }

        /* ===== 推荐菜品 ===== */
        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 10px;
            margin-top: 8px;
        }
        .recipe-item {
            background: #faf6ef;
            border-radius: 14px;
            padding: 12px 14px;
            text-align: center;
            border: 1px solid #efe6db;
            transition: 0.3s;
        }
        .recipe-item:hover {
            border-color: #c67a3a;
            transform: translateY(-2px);
        }
        .recipe-item .name { font-weight: 700; font-size: 0.85rem; color: #2d1e12; }
        .recipe-item .price { font-weight: 600; color: #c67a3a; font-size: 0.8rem; }

        /* ===== 评价 ===== */
        .review-item {
            padding: 14px 0;
            border-bottom: 1px solid #efe6db;
        }
        .review-item:last-child { border-bottom: none; }
        .review-item .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #c67a3a, #e8a75d);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .review-item .stars { color: #f5b342; font-size: 0.85rem; }

        /* ===== 地图 ===== */
        .map-placeholder {
            border-radius: 16px;
            overflow: hidden;
            background: #efe6db;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8a7a6a;
            font-size: 0.9rem;
        }
        .map-placeholder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center bottom;
        }

        /* ===== 消息提示 ===== */
        .toast-msg {
            position: fixed;
            top: 80px;
            right: 20px;
            background: white;
            padding: 14px 24px;
            border-radius: 16px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.12);
            border-left: 4px solid #c67a3a;
            font-weight: 600;
            z-index: 999;
            animation: slideIn 0.4s ease;
            max-width: 320px;
        }
        .toast-msg i { color: #c67a3a; margin-right: 8px; }
        @keyframes slideIn {
            from { transform: translateX(100px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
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
            .detail-card { padding: 1.2rem; }
            .restaurant-header h2 { font-size: 1.4rem; }
            .info-grid { grid-template-columns: 1fr; }
            .score-bar-wrap .label { width: 70px; font-size: 0.72rem; }
            .action-btn { padding: 6px 14px; font-size: 0.78rem; }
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
                <select><option selected>北京</option><option>上海</option></select>
                <input type="search" placeholder="搜店名、菜系..." />
                <button><i class="bi bi-search"></i></button>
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

<!-- ===== 消息提示 ===== -->
<?php if($action_msg): ?>
<div class="toast-msg" id="toastMsg">
    <i class="bi <?= strpos($action_msg, '✅') !== false ? 'bi-check-circle-fill' : 'bi-heart-fill' ?>"></i>
    <?= htmlspecialchars($action_msg) ?>
</div>
<script>
    setTimeout(function() {
        var el = document.getElementById('toastMsg');
        if(el) el.style.display = 'none';
    }, 2500);
</script>
<?php endif; ?>

<!-- ===== 主要内容 ===== -->
<main class="container my-4">

    <div class="row g-4">
        <!-- ===== 左列 ===== -->
        <div class="col-lg-8">

            <!-- 基本信息 -->
            <div class="detail-card">
                <div class="restaurant-header">
                    <div>
                        <h2><?= htmlspecialchars($restaurant['r_name']) ?></h2>
                        <div class="tag-group">
                            <?php foreach($tags as $t): ?>
                                <span class="tag">#<?= htmlspecialchars(trim($t)) ?></span>
                            <?php endforeach; ?>
                            <span class="tag">#<?= htmlspecialchars($restaurant['category'] ?? '') ?></span>
                        </div>
                    </div>
                    <span class="score-badge"><i class="bi bi-star-fill"></i> <?= number_format($restaurant['score'] ?? 0, 1) ?></span>
                </div>

                <div class="info-grid">
                    <span class="item"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($restaurant['address'] ?? '地址待完善') ?></span>
                    <span class="item"><i class="bi bi-tag-fill"></i> <?= htmlspecialchars($restaurant['category'] ?? '') ?></span>
                    <span class="item"><i class="bi bi-coin"></i> <?= htmlspecialchars($restaurant['description'] ?? '') ?></span>
                </div>

                <!-- 五维评分（已审核） -->
                <div style="margin-top: 16px;">
                    <h6 class="fw-bold mb-2" style="color:#2d1e12;">📊 五维评分</h6>
                    <?php
                    $summary = $pdo->prepare("SELECT COUNT(*) AS n, AVG(privacy_score) AS privacy,
                        AVG(service_score) AS service, AVG(portion_score) AS `portion`,
                        AVG(atmosphere_score) AS atmosphere, AVG(value_score) AS value_avg
                        FROM review WHERE rid=? AND audit_status=1 AND score IS NOT NULL");
                    $summary->execute([$rid]);
                    $mean = $summary->fetch();
                    $dimensions = [];
                    if ($mean['n']) {
                        echo '<small>已通过审核的评价共 '.(int)$mean['n'].' 条 · 店铺卡片为课程样本评分</small>';
                        foreach (DIMENSIONS as $field=>$label) {
                            $v = $mean[$field==='value'?'value_avg':$field];
                            if ($v !== null) $dimensions[] = [$label, $v*20];
                        }
                    } else echo '<small>暂无通过审核的分项评分</small>';
                    foreach($dimensions as $dim):
                    ?>
                    <div class="score-bar-wrap">
                        <span class="label"><?= $dim[0] ?></span>
                        <div class="progress"><div class="bar" style="width:<?= $dim[1] ?>%;"></div></div>
                        <span class="value"><?= number_format($dim[1] / 20, 1) ?>★</span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- 推荐菜品 -->
                <?php if(!empty($recipes)): ?>
                <div style="margin-top: 16px;">
                    <h6 class="fw-bold mb-2" style="color:#2d1e12;">🍽️ 推荐菜品</h6>
                    <div class="recipe-grid">
                        <?php foreach($recipes as $recipe): ?>
                        <div class="recipe-item">
                            <div class="name"><?= htmlspecialchars($recipe['food_name']) ?></div>
                            <div class="price">¥<?= number_format($recipe['price'] ?? 0, 0) ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- 操作按钮 -->
                <div class="action-buttons">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <!-- 收藏按钮 -->
                        <a href="action.php?action=collect&rid=<?= $rid ?>" class="action-btn <?= $is_collect ? 'active' : '' ?>">
                            <i class="bi <?= $is_collect ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                            <?= $is_collect ? '已收藏' : '收藏' ?>
                        </a>

                        <!-- 打卡按钮 -->
                        <a href="action.php?action=checkin&rid=<?= $rid ?>" class="action-btn <?= $is_checkin ? 'active' : '' ?>">
                            <i class="bi <?= $is_checkin ? 'bi-pin-map-fill' : 'bi-pin-map' ?>"></i>
                            <?= $is_checkin ? '已打卡 ✅' : '打卡' ?>
                        </a>

                        <!-- 写评价 -->
                        <a href="review_add.php?rid=<?= $rid ?>" class="action-btn primary">
                            <i class="bi bi-pencil"></i> 写评价
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="action-btn"><i class="bi bi-heart"></i> 收藏需登录</a>
                        <a href="login.php" class="action-btn"><i class="bi bi-pin-map"></i> 打卡需登录</a>
                        <a href="login.php" class="action-btn primary"><i class="bi bi-pencil"></i> 写评价需登录</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 评价列表 -->
            <div class="detail-card">
                <h6 class="fw-bold mb-2" style="color:#2d1e12;">💬 用户评价 (<?= count($reviews) ?>)</h6>

                <?php foreach($reviews as $review): ?>
                <div class="review-item">
                    <div class="d-flex gap-3">
                        <div class="avatar"><?= mb_substr(htmlspecialchars($review['nickname'] ?? 'U'), 0, 1) ?></div>
                        <div>
                            <div class="fw-bold"><?= htmlspecialchars($review['nickname'] ?? '用户') ?>
                                <span class="stars"><?= str_repeat('★', $review['score'] ?? 0) ?></span>
                            </div>
                            <div class="text-muted small"><?= date('Y-m-d', strtotime($review['create_time'] ?? 'now')) ?></div>
                            <?= rating_line($review) ?><p class="mb-0 mt-1"><?= nl2br(htmlspecialchars($review['content'] ?? '')) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if(empty($reviews)): ?>
                <div class="text-center text-muted py-4">
                    <p class="mb-0">还没有评价，<a href="review_add.php?rid=<?= $rid ?>" style="color:#c67a3a;">写下第一条评价</a></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ===== 右列：地图 ===== -->
        <div class="col-lg-4">
            <div class="detail-card">
                <h6 class="fw-bold" style="color:#2d1e12;"><i class="bi bi-map-fill" style="color:#c67a3a;"></i> 位置</h6>
                <div class="map-placeholder mt-2">
                    <img src="uploads/maps/restaurants/restaurant-<?= $rid ?>.jpg" alt="<?= htmlspecialchars($restaurant['r_name']) ?>在高德地图中的位置" />
                </div>
                <a href="<?= htmlspecialchars($amapNavigationUrl) ?>" target="_blank" rel="noopener" class="btn btn-primary-cute btn-sm w-100 mt-3">
                    <i class="bi bi-navigation"></i> 导航
                </a>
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
<script src="assets/site-enhancements.js"></script>
</body>
</html>
