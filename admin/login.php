<?php
session_start();
require_once '../config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = '请输入用户名和密码';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE admin_name = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['aid'];
            $_SESSION['admin_name'] = $admin['admin_name'];
            header('Location: index.php');
            exit;
        } else {
            $error = '用户名或密码错误';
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
    <title>后台登录 · 一人食地图</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Quicksand', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #faf6ef;
            background-image:
                radial-gradient(ellipse at 10% 20%, rgba(198, 122, 58, 0.05) 0%, transparent 50%),
                radial-gradient(ellipse at 90% 80%, rgba(198, 122, 58, 0.05) 0%, transparent 50%);
        }
        .login-card {
            background: white;
            border-radius: 32px;
            padding: 3rem 2.5rem;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.06);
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
            font-size: 2rem;
            margin-bottom: 12px;
        }
        .login-card .logo h3 {
            font-weight: 800;
            color: #2d1e12;
            font-size: 1.5rem;
        }
        .login-card .logo h3 span { color: #c67a3a; }
        .login-card .subtitle {
            text-align: center;
            color: #8a7a6a;
            font-size: 0.85rem;
            margin-bottom: 28px;
        }
        .login-card .subtitle span {
            background: #f5ede4;
            padding: 2px 14px;
            border-radius: 30px;
            font-weight: 600;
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
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            background: #faf6ef;
            border-radius: 14px;
            border: 1.5px solid #efe6db;
            transition: all 0.3s;
        }
        .input-wrap:focus-within {
            border-color: #c67a3a;
            box-shadow: 0 0 0 4px rgba(198,122,58,0.08);
            background: white;
        }
        .input-wrap i {
            position: absolute;
            left: 14px;
            color: #b5a898;
            font-size: 1.1rem;
        }
        .input-wrap:focus-within i { color: #c67a3a; }
        .input-wrap input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border: none;
            background: transparent;
            font-size: 0.9rem;
            font-family: 'Quicksand', sans-serif;
            color: #2d1e12;
            outline: none;
        }
        .input-wrap input::placeholder { color: #c5b8a8; }
        /* 清除浏览器自动填充的黄色背景 */
        .input-wrap input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px #faf6ef inset !important;
            -webkit-text-fill-color: #2d1e12 !important;
        }
        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        .form-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #c67a3a;
            cursor: pointer;
        }
        .form-check label {
            font-size: 0.85rem;
            color: #7a6a5a;
            font-weight: 500;
            cursor: pointer;
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            font-family: 'Quicksand', sans-serif;
            color: white;
            background: linear-gradient(135deg, #c67a3a, #d48c4a);
            transition: all 0.3s;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(198,122,58,0.2);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(198,122,58,0.3);
        }
        .footer-links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #efe6db;
        }
        .footer-links a {
            color: #7a6a5a;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }
        .footer-links a:hover { color: #c67a3a; }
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
        .alert-error i { font-size: 1.2rem; }

        /* 提示当前登录的用户名 */
        .debug-hint {
            background: #f5ede4;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 0.75rem;
            color: #7a6a5a;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .debug-hint .clear-btn {
            background: none;
            border: none;
            color: #b05a4a;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.7rem;
        }
        .debug-hint .clear-btn:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="logo">
        <div class="icon-wrap">🔐</div>
        <h3>一人食<span>管理</span></h3>
    </div>
    <div class="subtitle">管理后台 <span>管理员</span></div>

    <?php if($error): ?>
    <div class="alert-error">
        <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- 显示当前输入的用户名（帮助调试） -->
    <div class="debug-hint">
        <span>📌 当前输入：<strong id="currentInput"><?= htmlspecialchars($_POST['username'] ?? '未输入') ?></strong></span>
        <button class="clear-btn" onclick="clearForm()">清除</button>
    </div>

    <form method="POST" id="loginForm">
        <div class="form-group">
            <label>管理员账号</label>
            <div class="input-wrap">
                <i class="bi bi-person"></i>
                <input type="text" name="username" id="usernameInput" placeholder="请输入管理员账号"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autocomplete="off" />
            </div>
        </div>
        <div class="form-group">
            <label>密码</label>
            <div class="input-wrap">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" id="passwordInput" placeholder="请输入密码" required autocomplete="off" />
            </div>
        </div>
        <div class="form-check">
            <input type="checkbox" id="remember" />
            <label for="remember">记住我</label>
        </div>
        <button type="submit" class="btn-login">登 录</button>
    </form>

    <div class="footer-links">
        <a href="../index.php"><i class="bi bi-arrow-left"></i> 返回前台</a>
        &nbsp;·&nbsp;
        <a href="setup.php" style="color:#c67a3a;">初始化管理员</a>
    </div>
</div>

<script>
// 实时显示输入的用户名
document.getElementById('usernameInput').addEventListener('input', function() {
    document.getElementById('currentInput').textContent = this.value || '未输入';
});

// 清除表单
function clearForm() {
    document.getElementById('usernameInput').value = '';
    document.getElementById('passwordInput').value = '';
    document.getElementById('currentInput').textContent = '未输入';
    document.getElementById('usernameInput').focus();
}
</script>

</body>
</html>