<?php
session_start();
require_once 'config.php';

$pid = max(1, (int)($_GET['pid'] ?? 1));
$statement = $pdo->prepare(
    'SELECT f.*, r.r_name
     FROM recipe f
     LEFT JOIN restaurant r ON f.rid = r.rid
     WHERE f.pid = ?'
);
$statement->execute([$pid]);
$recipe = $statement->fetch();

if (!$recipe) {
    header('Location: recipes.php');
    exit;
}

$relatedStatement = $pdo->prepare(
    'SELECT f.*, r.r_name
     FROM recipe f
     LEFT JOIN restaurant r ON f.rid = r.rid
     WHERE f.pid <> ?
     ORDER BY CASE WHEN f.rid = ? THEN 0 ELSE 1 END, f.pid
     LIMIT 3'
);
$relatedStatement->execute([$pid, $recipe['rid']]);
$relatedRecipes = $relatedStatement->fetchAll();

function detailRecipeImage(array $recipe): string
{
    $path = 'uploads/recipes/recipe-' . $recipe['pid'] . '.jpg';
    return is_file(__DIR__ . '/' . $path) ? $path : 'images/default.jpg';
}

function detailMinutes(string $name): int
{
    if (preg_match('/咖啡|拿铁|奶昔|鲜奶|酸梅汤|酸奶/u', $name)) return 8;
    if (preg_match('/沙拉|薯条|土豆泥|鹰嘴豆泥|薄饼/u', $name)) return 15;
    if (preg_match('/汤|粥|羊蝎子|粉蒸肉|烤肉/u', $name)) return 35;
    return 22;
}

$minutes = detailMinutes($recipe['food_name']);
$steps = [
    ['备好食材', '按一人份准备主料和基础调味，提前清洗、切配并分装。'],
    ['处理主料', '根据食材特点完成腌制、焯水或预热，让成熟度更均匀。'],
    ['掌握火候', '先处理需要较长时间的食材，再加入配料与调味，边做边尝。'],
    ['收尾装盘', '调整咸淡与浓稠度，趁热装盘，给自己留出慢慢吃饭的时间。'],
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($recipe['food_name']) ?> · 一人食谱</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&family=ZCOOL+XiaoWei&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/site-enhancements.css" />
    <style>
        body { font-family:'Quicksand',sans-serif; color:#443127; }
        .navbar-custom { background:rgba(255,248,235,.92); border-bottom:1px solid #ead9c8; }
        .navbar-brand { color:#b9642c !important; font-weight:700; }
        .detail-card { border:1px solid rgba(201,119,53,.14); border-radius:28px; padding:28px; }
        .hero-image { width:100%; max-height:460px; aspect-ratio:16/9; object-fit:cover; border-radius:22px; }
        .recipe-tag {
            display:inline-flex; align-items:center; gap:5px; padding:6px 13px;
            background:#f8ead8; color:#805439; border-radius:999px; font-size:.82rem; font-weight:700;
        }
        .inspiration-box { padding:18px; border-radius:18px; background:#fff6eb; color:#6d5443; }
        .step-item { display:flex; gap:15px; padding:18px 0; border-bottom:1px solid #f1e5d8; }
        .step-item:last-child { border:0; }
        .step-number {
            display:grid; place-items:center; width:38px; height:38px; flex:0 0 38px;
            border-radius:50%; color:white; background:#c97735; font-weight:700;
        }
        .related-card { display:grid; grid-template-columns:90px 1fr; gap:14px; padding:10px; border-radius:18px; color:inherit; text-decoration:none; }
        .related-card:hover { background:#fff6eb; color:inherit; }
        .related-card img { width:90px; height:78px; object-fit:cover; border-radius:13px; }
        .btn-warm { color:white; background:#c97735; border:0; border-radius:999px; font-weight:700; }
        .btn-warm:hover { color:white; background:#a85e29; }
        @media(max-width:767px) { .detail-card { padding:18px; border-radius:22px; } }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container py-2">
        <a class="navbar-brand" href="index.php">🍜 一人食地图</a>
        <div class="d-flex gap-2">
            <a href="recipes.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">返回食谱</a>
            <a href="restaurants.php" class="btn btn-sm btn-warm px-3">找餐厅</a>
        </div>
    </div>
</nav>

<main class="container my-4 my-lg-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <article class="detail-card">
                <img src="<?= htmlspecialchars(detailRecipeImage($recipe)) ?>" class="hero-image mb-4" alt="<?= htmlspecialchars($recipe['food_name']) ?>" />
                <div class="text-uppercase small fw-bold mb-2" style="color:#b96b34;letter-spacing:.13em;">Solo recipe <?= str_pad((string)$pid, 2, '0', STR_PAD_LEFT) ?></div>
                <h1 class="fw-bold mb-2" style="font-family:'ZCOOL XiaoWei',serif;"><?= htmlspecialchars($recipe['food_name']) ?></h1>
                <p class="lead text-muted"><?= htmlspecialchars($recipe['food_desc'] ?: '简单准备，认真吃饭。') ?></p>

                <div class="d-flex flex-wrap gap-2 my-3">
                    <span class="recipe-tag"><i class="bi bi-clock"></i><?= $minutes ?> 分钟</span>
                    <span class="recipe-tag"><i class="bi bi-coin"></i>参考成本 ¥<?= number_format((float)$recipe['price'], 0) ?></span>
                    <span class="recipe-tag"><i class="bi bi-person"></i>一人份</span>
                </div>

                <div class="inspiration-box mt-4">
                    <div class="small fw-bold mb-1">味道灵感</div>
                    来自「<?= htmlspecialchars($recipe['r_name'] ?? '附近餐厅') ?>」的菜单记录。以下为适合家庭操作的一人份制作思路，可按个人口味调整。
                </div>

                <h2 class="h5 fw-bold mt-4 mb-1">制作思路</h2>
                <?php foreach ($steps as $index => [$title, $description]): ?>
                    <div class="step-item">
                        <div class="step-number"><?= $index + 1 ?></div>
                        <div>
                            <div class="fw-bold mb-1"><?= htmlspecialchars($title) ?></div>
                            <p class="text-muted small mb-0"><?= htmlspecialchars($description) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </article>
        </div>

        <aside class="col-lg-4">
            <div class="detail-card position-sticky" style="top:92px;">
                <h2 class="h5 fw-bold mb-3">继续看看</h2>
                <?php foreach ($relatedRecipes as $related): ?>
                    <a class="related-card mb-2" href="recipe_detail.php?pid=<?= $related['pid'] ?>">
                        <img src="<?= htmlspecialchars(detailRecipeImage($related)) ?>" alt="<?= htmlspecialchars($related['food_name']) ?>" loading="lazy" />
                        <span>
                            <strong class="d-block mb-1"><?= htmlspecialchars($related['food_name']) ?></strong>
                            <small class="text-muted"><?= htmlspecialchars($related['food_desc'] ?? '') ?></small>
                        </span>
                    </a>
                <?php endforeach; ?>
                <a href="recipes.php" class="btn btn-warm w-100 mt-3">浏览全部食谱</a>
            </div>
        </aside>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/site-enhancements.js"></script>
</body>
</html>
