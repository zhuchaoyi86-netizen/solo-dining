<?php
require_once 'config.php';

// 检查登录
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['user_id'];

// 获取用户信息
$stmt = $pdo->prepare("SELECT * FROM user WHERE uid = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// 处理更新
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nickname = trim($_POST['nickname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm = trim($_POST['confirm'] ?? '');

    if ($password && strlen($password) < 6) {
        $error = '密码至少6位';
    } elseif ($password && $password !== $confirm) {
        $error = '两次密码不一致';
    } else {
        if ($password) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE user SET nickname = ?, phone = ?, password = ? WHERE uid = ?");
            $stmt->execute([$nickname, $phone, $hashed, $uid]);
        } else {
            $stmt = $pdo->prepare("UPDATE user SET nickname = ?, phone = ? WHERE uid = ?");
            $stmt->execute([$nickname, $phone, $uid]);
        }
        $_SESSION['nickname'] = $nickname;
        $success = '资料更新成功！';

        // 重新获取
        $stmt = $pdo->prepare("SELECT * FROM user WHERE uid = ?");
        $stmt->execute([$uid]);
        $user = $stmt->fetch();
    }
}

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
    <title>个人资料 · 一人食地图</title>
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

        /* ===== 侧边栏 ===== */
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

        /* ===== 内容区 ===== */
        .content-card {
            background: white;
            border-radius: 24px;
            padding: 2rem 2.2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid #efe6db;
            min-height: 500px;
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

        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #5a4a3a;
            display: block;
            margin-bottom: 6px;
        }
        .form-group .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            background: #faf6ef;
            border-radius: 14px;
            border: 1.5px solid #efe6db;
            transition: all 0.3s;
        }
        .form-group .input-wrap:focus-within {
            border-color: #c67a3a;
            box-shadow: 0 0 0 4px rgba(198, 122, 58, 0.08);
            background: white;
        }
        .form-group .input-wrap i {
            position: absolute;
            left: 14px;
            color: #b5a898;
            font-size: 1rem;
            transition: 0.3s;
        }
        .form-group .input-wrap:focus-within i {
            color: #c67a3a;
        }
        .form-group .input-wrap input,
        .form-group .input-wrap select {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: none;
            background: transparent;
            font-size: 0.9rem;
            font-family: 'Quicksand', sans-serif;
            color: #2d1e12;
            outline: none;
        }
        .form-group .input-wrap input:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .form-group .input-wrap select {
            padding-right: 12px;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23b5a898' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
        }

        .btn-save {
            padding: 12px 40px;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.95rem;
            font-family: 'Quicksand', sans-serif;
            color: white;
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(198, 122, 58, 0.2);
        }
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(198, 122, 58, 0.3);
        }
        .btn-save:active {
            transform: scale(0.98);
        }

        .alert-success {
            background: #edf7ee;
            border: 1px solid #c5e0c8;
            color: #2a7a3a;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-error {
            background: #fdf0ed;
            border: 1px solid #f5d4cc;
            color: #b05a4a;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-cute {
            background: #f5ede4;
            padding: 2rem 0;
            margin-top: 3rem;
            border-top: 1px solid #e8d5c0;
        }
        .footer-cute a { color: #7a6a5a; font-weight: 500; margin: 0 10px; }
        .footer-cute a:hover { color: #c67a3a; }

        /* ===== 响应式 ===== */
        @media (max-width: 992px) {
            .sidebar-card {
                position: relative;
                top: 0;
                margin-bottom: 20px;
            }
        }
        @media (max-width: 768px) {
            .content-card { padding: 1.5rem; }
            .sidebar-card { padding: 1.2rem; }
            .sidebar-card .avatar-wrap { width: 60px; height: 60px; font-size: 1.8rem; }
        }
        @media (max-width: 576px) {
            .search-wrapper { max-width: 100%; }
            .content-card { padding: 1.2rem; }
            .btn-save { width: 100%; }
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
                <span class="btn btn-primary-cute btn-sm" style="cursor:default;">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['nickname'] ?? '用户') ?>
                </span>
                <a href="logout.php" class="btn btn-outline-cute btn-sm">退出</a>
            </div>
        </div>
    </div>
</nav>

<!-- ===== 主要内容 ===== -->
<main class="container my-4">

    <div class="row g-4">
        <!-- ===== 侧边栏 ===== -->
        <div class="col-lg-3">
            <div class="sidebar-card">
                <div class="avatar-wrap">
                    <?= substr(htmlspecialchars($user['nickname'] ?? $user['username']), 0, 1) ?>
                </div>
                <div class="user-name"><?= htmlspecialchars($user['nickname'] ?? $user['username']) ?></div>
                <div class="user-meta">
                    <i class="bi bi-geo-alt"></i> 北京 · 注册于 <?= date('Y-m', strtotime($user['create_time'] ?? 'now')) ?>
                </div>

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

                <a href="user_profile.php" class="sidebar-link active">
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
                <a href="my_reviews.php" class="sidebar-link">
                    <i class="bi bi-star"></i> 我的评价
                    <span class="badge-count"><?= $stats['total'] ?? 0 ?></span>
                </a>
            </div>
        </div>

        <!-- ===== 内容区 ===== -->
        <div class="col-lg-9">
            <div class="content-card">

                <div class="section-title">
                    <i class="bi bi-person"></i> 个人资料
                </div>

                <?php if($success): ?>
                <div class="alert-success">
                    <i class="bi bi-check-circle-fill"></i> <?= $success ?>
                </div>
                <?php endif; ?>

                <?php if($error): ?>
                <div class="alert-error">
                    <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>用户名</label>
                                <div class="input-wrap">
                                    <i class="bi bi-person"></i>
                                    <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>昵称</label>
                                <div class="input-wrap">
                                    <i class="bi bi-tag"></i>
                                    <input type="text" name="nickname" value="<?= htmlspecialchars($user['nickname'] ?? '') ?>" placeholder="请输入昵称" />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>手机号</label>
                                <div class="input-wrap">
                                    <i class="bi bi-phone"></i>
                                    <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="请输入手机号" />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>注册时间</label>
                                <div class="input-wrap">
                                    <i class="bi bi-calendar3"></i>
                                    <input type="text" value="<?= htmlspecialchars($user['create_time'] ?? '') ?>" disabled />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>修改密码（留空不改）</label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" name="password" placeholder="新密码（至少6位）" />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>确认密码</label>
                                <div class="input-wrap">
                                    <i class="bi bi-shield-lock"></i>
                                    <input type="password" name="confirm" placeholder="再次输入新密码" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn-save">
                            <i class="bi bi-check2"></i> 保存修改
                        </button>
                    </div>
                </form>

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
            <a href="#">免责声明</a>
        </p>
        <p class="small mb-0 text-muted">© 2026 一人食地图 · 温暖你的每一餐</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>