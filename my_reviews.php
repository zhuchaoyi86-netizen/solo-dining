<?php
require_once __DIR__.'/review_fields.php';
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['user_id'];

// 获取我的评价
$stmt = $pdo->prepare("
    SELECT r.*, re.privacy_score,re.service_score,re.portion_score,re.atmosphere_score,re.value_score,re.score, re.content, re.audit_status, re.create_time as review_time
    FROM review re
    JOIN restaurant r ON re.rid = r.rid
    WHERE re.score IS NOT NULL AND re.uid = ?
    ORDER BY re.create_time DESC
");
$stmt->execute([$uid]);
$reviews = $stmt->fetchAll();

// 统计数据
$stmt2 = $pdo->prepare("SELECT COUNT(*) as total FROM review WHERE uid = ? AND score IS NOT NULL");
$stmt2->execute([$uid]);
$stats = $stmt2->fetch();

$stmt3 = $pdo->prepare("SELECT COUNT(*) as count FROM review WHERE uid = ? AND is_collect = 1");
$stmt3->execute([$uid]);
$collect_count = $stmt3->fetch();

$stmt4 = $pdo->prepare("SELECT COUNT(*) as count FROM review WHERE uid = ? AND is_checkin = 1");
$stmt4->execute([$uid]);
$checkin_count = $stmt4->fetch();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>我的评价 · 一人食地图</title>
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

        .sidebar-card {
            background: white;
            border-radius: 24px;
            padding: 1.8rem 1.5rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid #efe6db;
            position: sticky;
            top: 80px;
        }
        .sidebar-card .avatar-wrap {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #c67a3a, #e8a75d);
            color: white;
            font-size: 2.4rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            box-shadow: 0 4px 20px rgba(198,122,58,0.2);
        }
        .sidebar-card .user-name {
            font-weight: 700;
            font-size: 1.1rem;
            color: #2d1e12;
            text-align: center;
        }
        .sidebar-card .user-meta {
            color: #8a7a6a;
            font-size: 0.8rem;
            text-align: center;
            margin-bottom: 16px;
        }
        .sidebar-card .stats {
            display: flex;
            justify-content: space-around;
            padding: 12px 0;
            border-top: 1px solid #efe6db;
            border-bottom: 1px solid #efe6db;
            margin-bottom: 16px;
        }
        .sidebar-card .stats .stat-item {
            text-align: center;
        }
        .sidebar-card .stats .stat-item .num {
            font-weight: 700;
            font-size: 1.2rem;
            color: #c67a3a;
        }
        .sidebar-card .stats .stat-item .label {
            font-size: 0.7rem;
            color: #8a7a6a;
            font-weight: 500;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 14px;
            color: #5a4a3a;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
            margin-bottom: 2px;
        }
        .sidebar-link:hover {
            background: #faf6ef;
            color: #c67a3a;
        }
        .sidebar-link.active {
            background: linear-gradient(135deg, #f5ede4, #efe6db);
            color: #c67a3a;
        }
        .sidebar-link i {
            width: 22px;
            font-size: 1.1rem;
        }
        .sidebar-link .badge-count {
            margin-left: auto;
            background: #f5ede4;
            color: #7a6a5a;
            font-size: 0.7rem;
            padding: 1px 10px;
            border-radius: 30px;
            font-weight: 700;
        }
        .sidebar-link.active .badge-count {
            background: #d4c0b0;
            color: white;
        }

        .content-card {
            background: white;
            border-radius: 24px;
            padding: 2rem 2.2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid #efe6db;
            min-height: 400px;
        }
        .content-card .section-title {
            font-weight: 800;
            color: #2d1e12;
            font-size: 1.2rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .content-card .section-title i {
            color: #c67a3a;
        }

        .review-item {
            padding: 14px 0;
            border-bottom: 1px solid #efe6db;
        }
        .review-item:last-child { border-bottom: none; }
        .review-item .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }
        .review-item .review-header .name {
            font-weight: 700;
            color: #2d1e12;
            font-size: 1rem;
        }
        .review-item .review-header .stars {
            color: #f5b342;
            font-size: 0.9rem;
        }
        .review-item .review-header .status {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 2px 12px;
            border-radius: 30px;
        }
        .review-item .review-header .status.pending {
            background: #fff3e0;
            color: #e67e22;
        }
        .review-item .review-header .status.approved {
            background: #edf7ee;
            color: #2a7a3a;
        }
        .review-item .review-header .status.rejected {
            background: #fdf0ed;
            color: #b05a4a;
        }
        .review-item .review-content {
            color: #5a4a3a;
            font-size: 0.9rem;
            margin: 6px 0 4px;
        }
        .review-item .review-meta {
            color: #8a7a6a;
            font-size: 0.75rem;
        }
        .review-item .review-actions {
            margin-top: 6px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 0;
        }
        .empty-state .icon {
            font-size: 3.5rem;
            color: #d4c8b8;
        }
        .empty-state h5 {
            margin-top: 12px;
            color: #5a4a3a;
        }
        .empty-state p {
            color: #8a7a6a;
            font-size: 0.9rem;
        }

        .btn-sm-cute {
            padding: 3px 14px;
            border-radius: 30px;
            font-size: 0.72rem;
            font-weight: 600;
            border: 1.5px solid #d4c0b0;
            background: transparent;
            color: #7a6a5a;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-sm-cute:hover {
            border-color: #c67a3a;
            color: #c67a3a;
        }

        .footer-cute {
            background: #f5ede4;
            padding: 2rem 0;
            margin-top: 3rem;
            border-top: 1px solid #e8d5c0;
        }
        .footer-cute a { color: #7a6a5a; font-weight: 500; margin: 0 10px; }
        .footer-cute a:hover { color: #c67a3a; }

        @media (max-width: 992px) {
            .sidebar-card { position: relative; top: 0; margin-bottom: 20px; }
        }
        @media (max-width: 768px) {
            .content-card { padding: 1.2rem; }
        }
    </style>
</head>
<body>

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
                <span class="btn btn-primary-cute btn-sm" style="cursor:default;">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['nickname'] ?? '用户') ?>
                </span>
                <a href="logout.php" class="btn btn-outline-cute btn-sm">退出</a>
            </div>
        </div>
    </div>
</nav>

<main class="container my-4">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="sidebar-card">
                <div class="avatar-wrap">
                    <?= substr(htmlspecialchars($_SESSION['nickname'] ?? 'U'), 0, 1) ?>
                </div>
                <div class="user-name"><?= htmlspecialchars($_SESSION['nickname'] ?? '用户') ?></div>
                <div class="user-meta"><i class="bi bi-geo-alt"></i> 北京 · 一人食探索者</div>
                <div class="stats">
                    <div class="stat-item">
                        <div class="num"><?= $stats['total'] ?? 0 ?></div>
                        <div class="label">评价</div>
                    </div>
                    <div class="stat-item">
                        <div class="num"><?= $collect_count['count'] ?? 0 ?></div>
                        <div class="label">收藏</div>
                    </div>
                    <div class="stat-item">
                        <div class="num"><?= $checkin_count['count'] ?? 0 ?></div>
                        <div class="label">打卡</div>
                    </div>
                </div>
                <a href="user_profile.php" class="sidebar-link">
                    <i class="bi bi-person"></i> 个人资料
                </a>
                <a href="favorites.php" class="sidebar-link">
                    <i class="bi bi-heart"></i> 我的收藏
                    <span class="badge-count"><?= $collect_count['count'] ?? 0 ?></span>
                </a>
                <a href="checkins.php" class="sidebar-link">
                    <i class="bi bi-pin-map"></i> 我的打卡
                    <span class="badge-count"><?= $checkin_count['count'] ?? 0 ?></span>
                </a>
                <a href="my_reviews.php" class="sidebar-link active">
                    <i class="bi bi-star-fill"></i> 我的评价
                    <span class="badge-count"><?= $stats['total'] ?? 0 ?></span>
                </a>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="content-card">
                <div class="section-title">
                    <i class="bi bi-star-fill"></i> 我的评价
                    <span style="font-size:0.8rem;color:#8a7a6a;font-weight:500;">共 <?= count($reviews) ?> 条</span>
                </div>

                <?php if(empty($reviews)): ?>
                <div class="empty-state">
                    <div class="icon">✍️</div>
                    <h5>还没有发表过评价</h5>
                    <p>去门店详情页点击「写评价」分享你的一人食体验吧</p>
                    <a href="restaurants.php" class="btn btn-primary-cute btn-sm">去探索 →</a>
                </div>
                <?php else: ?>
                <div class="review-list">
                    <?php foreach($reviews as $item):
                        $status_map = [
                            0 => ['text' => '待审核', 'class' => 'pending'],
                            1 => ['text' => '已通过 ✅', 'class' => 'approved'],
                            2 => ['text' => '已驳回', 'class' => 'rejected']
                        ];
                        $status = $status_map[$item['audit_status'] ?? 0] ?? $status_map[0];
                    ?>
                    <div class="review-item">
                        <div class="review-header">
                            <span class="name"><?= htmlspecialchars($item['r_name']) ?></span>
                            <span class="stars"><?= str_repeat('★', $item['score'] ?? 0) ?></span>
                            <span class="status <?= $status['class'] ?>"><?= $status['text'] ?></span>
                        </div>
                        <div class="review-content"><?= rating_line($item) ?><?= nl2br(htmlspecialchars(mb_substr($item['content'] ?? '', 0, 100))) ?><?= mb_strlen($item['content'] ?? '') > 100 ? '...' : '' ?></div>
                        <div class="review-meta"><?= date('Y-m-d', strtotime($item['review_time'] ?? 'now')) ?></div>
                        <div class="review-actions">
                            <a href="restaurant_detail.php?rid=<?= $item['rid'] ?>" class="btn-sm-cute">查看门店</a>
                            <?php if(($item['audit_status'] ?? 0) == 0): ?>
                                <a href="review_add.php?rid=<?= $item['rid'] ?>" class="btn-sm-cute">编辑</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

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
</body>
</html>