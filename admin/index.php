<?php
session_start();
require_once '../config.php';

// 检查登录
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// 统计数据
$stmt = $pdo->query("SELECT COUNT(*) FROM restaurant WHERE status = 1");
$total_restaurants = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM user WHERE status = 1");
$total_users = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM review WHERE score IS NOT NULL");
$total_reviews = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM review WHERE score IS NOT NULL AND audit_status = 0");
$pending_reviews = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM review WHERE is_collect = 1");
$total_collects = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM review WHERE is_checkin = 1");
$total_checkins = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM recipe");
$total_recipes = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM shop_apply WHERE apply_status = 0");
$pending_merchants = $stmt->fetchColumn();

// 城市分布
$stmt = $pdo->query("SELECT address, COUNT(*) as count FROM restaurant WHERE status = 1 GROUP BY address LIMIT 5");
$city_stats = $stmt->fetchAll();

// 获取管理员名称
$admin_name = $_SESSION['admin_name'] ?? '管理员';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>管理后台 · 一人食地图</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Quicksand', sans-serif;
            background: #faf6ef;
            color: #3d2c1e;
            display: flex;
            min-height: 100vh;
        }
        a { text-decoration: none; }

        /* ===== 侧边栏 ===== */
        .sidebar {
            width: 240px;
            background: white;
            border-right: 1px solid #efe6db;
            min-height: 100vh;
            padding: 1.5rem 0;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar .logo {
            font-weight: 800;
            font-size: 1.2rem;
            color: #c67a3a;
            padding: 0 1.5rem 1.2rem;
            display: block;
            border-bottom: 1px solid #efe6db;
        }
        .sidebar .logo i { margin-right: 8px; }
        .sidebar .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 1.5rem;
            color: #5a4a3a;
            font-weight: 600;
            font-size: 0.88rem;
            transition: 0.3s;
            border-left: 3px solid transparent;
            cursor: pointer;
            text-decoration: none;
        }
        .sidebar .nav-item:hover {
            background: #faf6ef;
            color: #c67a3a;
        }
        .sidebar .nav-item.active {
            background: #f5ede4;
            color: #c67a3a;
            border-left-color: #c67a3a;
        }
        .sidebar .nav-item i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        .sidebar .nav-item .badge {
            margin-left: auto;
            background: #c67a3a;
            color: white;
            font-size: 0.6rem;
            padding: 2px 10px;
            border-radius: 30px;
            font-weight: 700;
        }
        .sidebar .nav-item .badge.green { background: #2a7a3a; }
        .sidebar .nav-item .badge.orange { background: #e67e22; }
        .sidebar .nav-item .badge.blue { background: #2a7aaa; }
        .sidebar .nav-item .badge.purple { background: #7a4aaa; }
        .sidebar .divider {
            margin: 1rem 1.5rem;
            border: none;
            border-top: 1px solid #efe6db;
        }
        .sidebar .nav-item.logout {
            color: #b05a4a;
        }
        .sidebar .nav-item.logout:hover {
            background: #fdf0ed;
        }

        /* ===== 主内容 ===== */
        .main-content {
            flex: 1;
            padding: 1.5rem 2rem 2rem;
            overflow-y: auto;
        }

        /* ===== 统计卡片 ===== */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 1.2rem 1.2rem;
            border: 1px solid #efe6db;
            transition: 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.04);
        }
        .stat-card .number {
            font-weight: 800;
            font-size: 1.6rem;
            color: #2d1e12;
        }
        .stat-card .number .highlight { color: #c67a3a; }
        .stat-card .label {
            font-size: 0.78rem;
            color: #8a7a6a;
            font-weight: 500;
        }
        .stat-card .icon {
            font-size: 1.6rem;
            opacity: 0.2;
        }

        /* ===== 页面内容 ===== */
        .page-section {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        .page-section.active { display: block; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .section-header h4 {
            font-weight: 800;
            color: #2d1e12;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-header h4 i { color: #c67a3a; }

        .btn-primary-cute {
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 60px;
            padding: 8px 24px;
            transition: 0.3s;
            font-size: 0.85rem;
        }
        .btn-primary-cute:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(198,122,58,0.25);
            color: white;
        }
        .btn-outline-cute {
            border: 1.5px solid #d4c0b0;
            color: #7a6a5a;
            border-radius: 60px;
            font-weight: 600;
            background: transparent;
            padding: 7px 20px;
            font-size: 0.82rem;
            transition: 0.3s;
        }
        .btn-outline-cute:hover {
            border-color: #c67a3a;
            color: #c67a3a;
        }
        .btn-danger-cute {
            border: 1.5px solid #f5d4cc;
            color: #b05a4a;
            border-radius: 60px;
            font-weight: 600;
            background: transparent;
            padding: 7px 18px;
            font-size: 0.78rem;
            transition: 0.3s;
        }
        .btn-danger-cute:hover {
            background: #fdf0ed;
            border-color: #b05a4a;
        }
        .btn-success-cute {
            border: 1.5px solid #c5e0c8;
            color: #2a7a3a;
            border-radius: 60px;
            font-weight: 600;
            background: transparent;
            padding: 7px 18px;
            font-size: 0.78rem;
            transition: 0.3s;
        }
        .btn-success-cute:hover {
            background: #edf7ee;
            border-color: #2a7a3a;
        }

        /* ===== 表格 ===== */
        .table-wrap {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #efe6db;
        }
        .table-wrap .table {
            margin: 0;
        }
        .table-wrap .table thead {
            background: #faf6ef;
        }
        .table-wrap .table th {
            font-weight: 700;
            font-size: 0.78rem;
            color: #5a4a3a;
            padding: 12px 16px;
            border-bottom: 1px solid #efe6db;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .table-wrap .table td {
            padding: 12px 16px;
            vertical-align: middle;
            font-size: 0.88rem;
            border-bottom: 1px solid #f5ede4;
        }
        .table-wrap .table tr:hover td { background: #faf6ef; }
        .table-wrap .table tr:last-child td { border-bottom: none; }

        .badge-status {
            padding: 3px 14px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.7rem;
        }
        .badge-status.active { background: #edf7ee; color: #2a7a3a; }
        .badge-status.inactive { background: #fdf0ed; color: #b05a4a; }
        .badge-status.pending { background: #fff3e0; color: #e67e22; }
        .badge-status.approved { background: #edf7ee; color: #2a7a3a; }
        .badge-status.rejected { background: #fdf0ed; color: #b05a4a; }

        /* ===== 页脚 ===== */
        .footer-cute {
            text-align: center;
            padding: 1.5rem 0 0;
            color: #b5a898;
            font-size: 0.8rem;
        }

        /* ===== 响应式 ===== */
        @media (max-width: 768px) {
            .sidebar { width: 60px; padding: 0.5rem 0; }
            .sidebar .logo span,
            .sidebar .nav-item span { display: none; }
            .sidebar .logo { font-size: 1rem; padding: 0.5rem; text-align: center; border-bottom: none; }
            .sidebar .nav-item { padding: 10px; justify-content: center; }
            .sidebar .nav-item .badge { display: none; }
            .sidebar .divider { margin: 0.5rem; }
            .main-content { padding: 1rem; }
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

<!-- ===== 侧边栏 ===== -->
<aside class="sidebar">
    <a href="index.php" class="logo"><i class="bi bi-egg-fried"></i> <span>一人食管理</span></a>

    <a class="nav-item active" data-page="dashboard">
        <i class="bi bi-grid-1x2-fill"></i> <span>数据总览</span>
    </a>
    <a class="nav-item" data-page="restaurants">
        <i class="bi bi-shop"></i> <span>门店管理</span>
        <span class="badge"><?= $total_restaurants ?></span>
    </a>
    <a class="nav-item" data-page="users">
        <i class="bi bi-people"></i> <span>用户管理</span>
        <span class="badge blue"><?= $total_users ?></span>
    </a>
    <a class="nav-item" data-page="reviews">
        <i class="bi bi-star"></i> <span>评价审核</span>
        <span class="badge orange"><?= $pending_reviews ?></span>
    </a>
    <a class="nav-item" data-page="recipes">
        <i class="bi bi-book"></i> <span>食谱管理</span>
        <span class="badge purple"><?= $total_recipes ?></span>
    </a>
    <a class="nav-item" data-page="merchants">
        <i class="bi bi-file-earmark-text"></i> <span>商户申请</span>
        <span class="badge"><?= $pending_merchants ?></span>
    </a>

    <hr class="divider" />
    <a href="../index.php" class="nav-item" style="color:#8a7a6a;">
        <i class="bi bi-box-arrow-right"></i> <span>返回前台</span>
    </a>
    <a href="logout.php" class="nav-item logout">
        <i class="bi bi-power"></i> <span>退出登录</span>
    </a>
</aside>

<!-- ===== 主内容 ===== -->
<main class="main-content">

    <!-- ============================================================ -->
    <!-- 页面1：数据总览 -->
    <!-- ============================================================ -->
    <section class="page-section active" id="page-dashboard">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold"><i class="bi bi-grid-1x2-fill" style="color:#c67a3a;"></i> 数据总览</h4>
            <span class="text-muted small">欢迎回来，<?= htmlspecialchars($admin_name) ?></span>
        </div>

        <div class="stat-grid">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="number"><?= $total_restaurants ?></div>
                        <div class="label">🏪 门店总数</div>
                    </div>
                    <div class="icon">🏪</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="number"><?= $total_users ?></div>
                        <div class="label">👤 注册用户</div>
                    </div>
                    <div class="icon">👤</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="number"><?= $total_reviews ?></div>
                        <div class="label">⭐ 评价总数</div>
                    </div>
                    <div class="icon">⭐</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="number"><span class="highlight"><?= $pending_reviews ?></span> / <?= $total_reviews ?></div>
                        <div class="label">📋 待审核评价</div>
                    </div>
                    <div class="icon">📋</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="number"><?= $total_collects ?></div>
                        <div class="label">❤️ 收藏总数</div>
                    </div>
                    <div class="icon">❤️</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="number"><?= $total_checkins ?></div>
                        <div class="label">📍 打卡总数</div>
                    </div>
                    <div class="icon">📍</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="number"><?= $total_recipes ?></div>
                        <div class="label">📖 食谱总数</div>
                    </div>
                    <div class="icon">📖</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="number"><span class="highlight"><?= $pending_merchants ?></span></div>
                        <div class="label">📩 待处理商户</div>
                    </div>
                    <div class="icon">📩</div>
                </div>
            </div>
        </div>

        <!-- 城市分布 -->
        <div class="stat-card" style="grid-column: span 2;">
            <div class="fw-bold mb-2">🏙️ 各城市门店分布</div>
            <div class="d-flex flex-wrap gap-3">
                <?php foreach($city_stats as $city): ?>
                <span><span class="fw-bold"><?= htmlspecialchars($city['address'] ?: '未知') ?></span> <?= $city['count'] ?>家</span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- 页面2：门店管理（通过 iframe 或 AJAX 加载，这里直接 include） -->
    <!-- ============================================================ -->
    <section class="page-section" id="page-restaurants">
        <?php include 'restaurants.php'; ?>
    </section>

    <!-- ============================================================ -->
    <!-- 页面3：用户管理 -->
    <!-- ============================================================ -->
    <section class="page-section" id="page-users">
        <?php include 'users.php'; ?>
    </section>

    <!-- ============================================================ -->
    <!-- 页面4：评价审核 -->
    <!-- ============================================================ -->
    <section class="page-section" id="page-reviews">
        <?php include 'reviews.php'; ?>
    </section>

    <!-- ============================================================ -->
    <!-- 页面5：食谱管理 -->
    <!-- ============================================================ -->
    <section class="page-section" id="page-recipes">
        <?php include 'recipes.php'; ?>
    </section>

    <!-- ============================================================ -->
    <!-- 页面6：商户申请 -->
    <!-- ============================================================ -->
    <section class="page-section" id="page-merchants">
        <?php include 'merchants.php'; ?>
    </section>

    <div class="footer-cute">
        <p>© 2026 一人食地图 · 管理后台 v1.0</p>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ===== 侧边栏切换 =====
    document.querySelectorAll('.sidebar .nav-item[data-page]').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();

            document.querySelectorAll('.sidebar .nav-item').forEach(function(el) {
                el.classList.remove('active');
            });
            this.classList.add('active');

            var pageId = this.dataset.page;
            document.querySelectorAll('.page-section').forEach(function(section) {
                section.classList.remove('active');
            });
            var target = document.getElementById('page-' + pageId);
            if (target) target.classList.add('active');
        });
    });
</script>
</body>
</html>