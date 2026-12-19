<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm = trim($_POST['confirm'] ?? '');
    $nickname = trim($_POST['nickname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (empty($username) || empty($password) || empty($confirm)) {
        $error = '请填写完整信息';
    } elseif (strlen($password) < 6) {
        $error = '密码至少6位';
    } elseif ($password !== $confirm) {
        $error = '两次密码不一致';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM user WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = '用户名已被占用';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO user (username, password, nickname, phone) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $hashed, $nickname ?: $username, $phone]);
            $success = '注册成功！<a href="login.php" style="color:#c67a3a;font-weight:700;">去登录 →</a>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>注册 · 一人食地图</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Quicksand', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #faf6ef;
            background-image:
                radial-gradient(ellipse at 10% 20%, rgba(198, 122, 58, 0.04) 0%, transparent 50%),
                radial-gradient(ellipse at 90% 80%, rgba(198, 122, 58, 0.04) 0%, transparent 50%);
        }

        .login-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .login-card {
            background: white;
            border-radius: 32px;
            padding: 3rem 2.5rem;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(239, 230, 219, 0.5);
            position: relative;
            overflow: hidden;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #c67a3a, #e8a75d, #c67a3a);
            background-size: 200% 100%;
            animation: shimmer 3s ease-in-out infinite;
        }
        @keyframes shimmer {
            0%, 100% { background-position: 0% 0%; }
            50% { background-position: 100% 0%; }
        }

        .login-card .logo {
            text-align: center;
            margin-bottom: 8px;
        }
        .login-card .logo .icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #f5ede4, #efe6db);
            border-radius: 20px;
            font-size: 2.2rem;
            margin-bottom: 12px;
            box-shadow: 0 4px 16px rgba(198, 122, 58, 0.08);
        }
        .login-card .logo h3 {
            font-weight: 800;
            color: #2d1e12;
            font-size: 1.6rem;
            letter-spacing: -0.5px;
        }
        .login-card .logo h3 span {
            color: #c67a3a;
        }
        .login-card .subtitle {
            text-align: center;
            color: #8a7a6a;
            font-size: 0.9rem;
            margin-bottom: 28px;
            font-weight: 500;
        }
        .login-card .subtitle i {
            color: #c67a3a;
            margin-right: 4px;
        }

        .login-card .form-group {
            margin-bottom: 16px;
        }
        .login-card .form-group label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #5a4a3a;
            display: block;
            margin-bottom: 6px;
        }
        .login-card .form-group .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            background: #faf6ef;
            border-radius: 14px;
            border: 1.5px solid #efe6db;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .login-card .form-group .input-wrap:focus-within {
            border-color: #c67a3a;
            box-shadow: 0 0 0 4px rgba(198, 122, 58, 0.08);
            background: white;
        }
        .login-card .form-group .input-wrap i {
            position: absolute;
            left: 14px;
            color: #b5a898;
            font-size: 1.1rem;
            transition: 0.3s;
        }
        .login-card .form-group .input-wrap:focus-within i {
            color: #c67a3a;
        }
        .login-card .form-group .input-wrap input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border: none;
            background: transparent;
            font-size: 0.9rem;
            font-family: 'Quicksand', sans-serif;
            color: #2d1e12;
            outline: none;
        }
        .login-card .form-group .input-wrap input::placeholder {
            color: #c5b8a8;
            font-weight: 400;
        }

        .login-card .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            font-family: 'Quicksand', sans-serif;
            color: white;
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 16px rgba(198, 122, 58, 0.2);
            margin-top: 6px;
        }
        .login-card .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(198, 122, 58, 0.3);
        }

        .login-card .footer-links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #efe6db;
        }
        .login-card .footer-links .text {
            color: #8a7a6a;
            font-size: 0.9rem;
        }
        .login-card .footer-links a {
            color: #c67a3a;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }
        .login-card .footer-links a:hover {
            color: #a8652a;
        }

        .login-card .alert-error {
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
        .login-card .alert-error i {
            font-size: 1.2rem;
        }
        .login-card .alert-success {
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
        .login-card .alert-success i {
            font-size: 1.2rem;
        }

        .footer-cute {
            background: transparent;
            padding: 1.5rem 0;
            border-top: 1px solid rgba(239, 230, 219, 0.3);
        }
        .footer-cute p {
            color: #b5a898;
            font-size: 0.8rem;
            margin: 0;
            text-align: center;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 2rem 1.5rem;
                border-radius: 24px;
            }
            .login-card .logo .icon-wrap {
                width: 52px;
                height: 52px;
                font-size: 1.8rem;
            }
            .login-card .logo h3 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <div class="logo">
            <div class="icon-wrap">🍜</div>
            <h3>一人食<span>地图</span></h3>
        </div>

        <p class="subtitle">
            <i class="bi bi-person-plus-fill"></i> 加入一人食社区，发现更多美味
        </p>

        <?php if($error): ?>
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <?php if($success): ?>
        <div class="alert-success">
            <i class="bi bi-check-circle-fill"></i>
            注册成功！<a href="login.php" style="color:#2a7a3a;font-weight:700;text-decoration:underline;">去登录 →</a>
        </div>
        <?php endif; ?>

        <?php if(!$success): ?>
        <form method="POST">
            <div class="form-group">
                <label>用户名 <span class="text-danger">*</span></label>
                <div class="input-wrap">
                    <i class="bi bi-person"></i>
                    <input type="text" name="username" placeholder="请输入用户名" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required />
                </div>
            </div>

            <div class="form-group">
                <label>昵称</label>
                <div class="input-wrap">
                    <i class="bi bi-tag"></i>
                    <input type="text" name="nickname" placeholder="请输入昵称（可选）" value="<?= htmlspecialchars($_POST['nickname'] ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label>手机号</label>
                <div class="input-wrap">
                    <i class="bi bi-phone"></i>
                    <input type="tel" name="phone" placeholder="请输入手机号（可选）" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label>密码 <span class="text-danger">*</span></label>
                <div class="input-wrap">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" placeholder="至少6位" required />
                </div>
            </div>

            <div class="form-group">
                <label>确认密码 <span class="text-danger">*</span></label>
                <div class="input-wrap">
                    <i class="bi bi-shield-lock"></i>
                    <input type="password" name="confirm" placeholder="再次输入密码" required />
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-person-plus"></i> 立即注册
            </button>
        </form>

        <div class="footer-links">
            <span class="text">已有账号？</span>
            <a href="login.php">去登录</a>
        </div>
        <?php endif; ?>

    </div>
</div>

<footer class="footer-cute">
    <div class="container">
        <p>© 2026 一人食地图 · 温暖你的每一餐</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>