<?php
require_once 'config.php';

// 检查登录
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['user_id'];
$rid = isset($_GET['rid']) ? intval($_GET['rid']) : 0;

if ($rid <= 0) {
    header('Location: restaurants.php');
    exit;
}

// 获取门店信息
$stmt = $pdo->prepare("SELECT r_name FROM restaurant WHERE rid = ?");
$stmt->execute([$rid]);
$restaurant = $stmt->fetch();
if (!$restaurant) {
    header('Location: restaurants.php');
    exit;
}

// 检查是否已经评价过
$stmt = $pdo->prepare("SELECT * FROM review WHERE uid = ? AND rid = ?");
$stmt->execute([$uid, $rid]);
$existing = $stmt->fetch();

$message = '';
$error = '';

require_once __DIR__.'/review_fields.php';
$values = ['score'=>4,'privacy'=>4,'service'=>4,'portion'=>3,'atmosphere'=>4,'value'=>4];
$content = $existing['content'] ?? '';
foreach ($values as $field=>$fallback) {
    $col = $field === 'score' ? $field : $field.'_score';
    $values[$field] = !empty($existing['score']) ? (int)$existing[$col] : $fallback;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim((string)($_POST['content'] ?? ''));
    foreach ($values as $field=>$fallback) {
        $v = filter_var($_POST[$field] ?? null, FILTER_VALIDATE_INT);
        if ($v === false || $v < 1 || $v > 5) $error = '每项评分须为 1 至 5 星';
        else $values[$field] = $v;
    }
    if (mb_strlen($content) < 10 || mb_strlen($content) > 500) $error = '评价内容需为 10 至 500 字';
    if (!$error) {
        $params = [...array_values($values), $content, $uid, $rid];
        $sql = $existing
          ? "UPDATE review SET score=?, privacy_score=?, service_score=?, portion_score=?, atmosphere_score=?, value_score=?, content=?, audit_status=0, create_time=NOW() WHERE uid=? AND rid=?"
          : "INSERT INTO review(score,privacy_score,service_score,portion_score,atmosphere_score,value_score,content,uid,rid) VALUES (?,?,?,?,?,?,?,?,?)";
        $pdo->prepare($sql)->execute($params);
        $message = '评价已提交，等待审核';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>写评价 · 一人食地图</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Quicksand', sans-serif;
            background: #faf6ef;
            color: #3d2c1e;
            min-height: 100vh;
        }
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
            padding: 10px 32px;
            transition: 0.3s;
        }
        .btn-primary-cute:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(198,122,58,0.25); color: white; }
        .btn-outline-cute {
            border: 1.5px solid #d4c0b0;
            color: #7a6a5a;
            border-radius: 60px;
            font-weight: 600;
            background: transparent;
            padding: 9px 28px;
            transition: 0.3s;
        }
        .btn-outline-cute:hover { border-color: #c67a3a; color: #c67a3a; }

        .form-card {
            background: white;
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid #efe6db;
            max-width: 680px;
            margin: 0 auto;
        }
        .form-card .store-name {
            background: #faf6ef;
            padding: 14px 20px;
            border-radius: 16px;
            border: 1px solid #efe6db;
            font-weight: 600;
            color: #c67a3a;
        }
        .form-card .store-name i { margin-right: 8px; }
        .form-control {
            border-radius: 14px;
            border: 1.5px solid #efe6db;
            padding: 12px 16px;
            transition: 0.3s;
        }
        .form-control:focus {
            border-color: #c67a3a;
            box-shadow: 0 0 0 4px rgba(198,122,58,0.08);
        }
        .form-select {
            border-radius: 14px;
            border: 1.5px solid #efe6db;
            padding: 12px 16px;
            transition: 0.3s;
        }
        .form-select:focus {
            border-color: #c67a3a;
            box-shadow: 0 0 0 4px rgba(198,122,58,0.08);
        }
        label {
            font-weight: 600;
            font-size: 0.88rem;
            color: #5a4a3a;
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
            .form-card { padding: 1.5rem; }
        }
    </style>
</head>
<body>

<!-- ===== 导航栏 ===== -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">🍜 一人食地图</a>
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

<!-- ===== 主要内容 ===== -->
<main class="container my-4">

    <div class="form-card">
        <!-- 提示 -->
        <div class="store-name">
            <i class="bi bi-shop"></i>
            正在评价：<strong><?= htmlspecialchars($restaurant['r_name']) ?></strong>
        </div>

        <?php if($message): ?>
            <div class="alert alert-success mt-3">
                <i class="bi bi-check-circle-fill"></i> <?= $message ?>
                <br><a href="restaurant_detail.php?rid=<?= $rid ?>" style="color:#c67a3a;">← 返回门店详情</a>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert alert-danger mt-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if(!$message): ?>
        <form method="POST">
            <div class="row g-3 mt-2">
                <?php foreach (['score'=>'综合评分'] + DIMENSIONS as $field=>$label): ?>
                <div class="col-md-6">
                  <label for="<?= $field ?>"><?= $label ?></label>
                  <select id="<?= $field ?>" name="<?= $field ?>" class="form-select" required>
                  <?php for ($n=5;$n>=1;$n--): ?>
                    <option value="<?= $n ?>" <?= $values[$field]===$n?'selected':'' ?>><?= str_repeat('★',$n) ?> (<?= $n ?> 星)</option>
                  <?php endfor ?>
                  </select>
                </div>
                <?php endforeach ?>
                <div>
                </div>

                <!-- 文字评价 -->
                <div class="col-12">
                    <label>文字评价 <span class="text-danger">*</span></label>
                    <textarea name="content" class="form-control" rows="5" placeholder="分享你的一人食体验吧（10~500字）..." required><?= htmlspecialchars($content) ?></textarea>
                    <div class="text-muted small mt-1">10~500字，必填</div>
                </div>

                <!-- 图片上传（演示） -->
                <div class="col-12">
                    <label>📷 实拍图片</label>
                    <input type="file" class="form-control" accept="image/*" multiple disabled />
                    <div class="text-muted small mt-1">最多3张，jpg/png，单张≤5MB（演示版暂不支持上传）</div>
                </div>

                <!-- 提交 -->
                <div class="col-12 text-center mt-3">
                    <button type="submit" class="btn btn-primary-cute">
                        <i class="bi bi-send"></i> 提交评价
                    </button>
                    <a href="restaurant_detail.php?rid=<?= $rid ?>" class="btn btn-outline-cute ms-2">取消</a>
                    <p class="text-muted small mt-2">提交后进入「待审核」状态，审核通过后公开展示</p>
                </div>
            </div>
        </form>
        <?php endif; ?>
    </div>

</main>

<!-- ===== 页脚 ===== -->
<footer class="footer-cute">
    <div class="container text-center">
        <p class="mb-1">🍜 一人食地图 · 让每一顿一人食都吃得明白</p>
        <p class="small"><a href="#">关于我们</a> <a href="merchant_apply.php">商户入驻</a> <a href="#">联系方式</a></p>
        <p class="small mb-0 text-muted">© 2026 一人食地图 · 温暖你的每一餐</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>