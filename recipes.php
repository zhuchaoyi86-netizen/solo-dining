<?php
session_start();
require_once 'config.php';

$keyword = trim($_GET['keyword'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$pageSize = 12;
$offset = ($page - 1) * $pageSize;

$where = '';
$params = [];
if ($keyword !== '') {
    $where = 'WHERE f.food_name LIKE ? OR f.food_desc LIKE ? OR r.r_name LIKE ?';
    $params = ["%{$keyword}%", "%{$keyword}%", "%{$keyword}%"];
}

$countStatement = $pdo->prepare(
    "SELECT COUNT(*) FROM recipe f
     LEFT JOIN restaurant r ON f.rid = r.rid
     {$where}"
);
$countStatement->execute($params);
$total = (int)$countStatement->fetchColumn();
$totalPages = max(1, (int)ceil($total / $pageSize));

$statement = $pdo->prepare(
    "SELECT f.*, r.r_name
     FROM recipe f
     LEFT JOIN restaurant r ON f.rid = r.rid
     {$where}
     ORDER BY f.pid ASC
     LIMIT {$pageSize} OFFSET {$offset}"
);
$statement->execute($params);
$recipes = $statement->fetchAll();

function recipeMinutes(string $name): int
{
    if (preg_match('/咖啡|拿铁|奶昔|鲜奶|酸梅汤|酸奶/u', $name)) {
        return 8;
    }
    if (preg_match('/沙拉|薯条|土豆泥|鹰嘴豆泥|薄饼/u', $name)) {
        return 15;
    }
    if (preg_match('/汤|粥|羊蝎子|粉蒸肉|烤肉/u', $name)) {
        return 35;
    }
    return 22;
}

function recipeDifficulty(int $minutes): string
{
    return $minutes <= 15 ? '简单' : ($minutes <= 25 ? '适中' : '耐心慢做');
}

function recipeImage(array $recipe): string
{
    $path = 'uploads/recipes/recipe-' . $recipe['pid'] . '.jpg';
    return is_file(__DIR__ . '/' . $path) ? $path : 'images/default.jpg';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>一人食谱 · 一人食地图</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&family=ZCOOL+XiaoWei&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/site-enhancements.css" />
    <style>
        body { font-family: 'Quicksand', sans-serif; color:#4f382a; }
        .navbar-custom {
            background:rgba(255,248,235,.91);
            border-bottom:1px solid rgba(201,119,53,.18);
            box-shadow:0 8px 28px rgba(99,61,31,.08);
        }
        .navbar-brand { color:#b9642c !important; font-weight:700; font-size:1.45rem; }
        .search-form {
            display:flex; width:min(100%,520px); padding:5px; margin:auto;
            background:white; border:1px solid #ead9c8; border-radius:999px;
            box-shadow:0 8px 20px rgba(99,61,31,.07);
        }
        .search-form input { flex:1; min-width:80px; border:0; outline:0; padding:8px 16px; background:transparent; }
        .search-form button {
            width:42px; height:42px; border:0; border-radius:50%;
            color:white; background:#c97735;
        }
        .btn-warm {
            border:0; border-radius:999px; padding:9px 20px; color:white;
            background:#c97735; font-weight:700;
        }
        .btn-warm:hover { color:white; background:#a85e29; }
        .recipe-grid { margin-top:28px; }
        .card-cute {
            border:1px solid rgba(201,119,53,.12); border-radius:24px;
            overflow:hidden; height:100%;
        }
        .recipe-image-wrap { position:relative; overflow:hidden; aspect-ratio:4/2.8; background:#f4e5d4; }
        .recipe-image-wrap img { width:100%; height:100%; object-fit:cover; }
        .recipe-image-wrap::after {
            content:""; position:absolute; inset:auto 0 0; height:46%;
            background:linear-gradient(transparent,rgba(45,28,17,.38));
        }
        .recipe-number {
            position:absolute; z-index:1; left:14px; bottom:12px;
            color:white; font-size:.75rem; font-weight:700; letter-spacing:.08em;
        }
        .card-body { padding:18px 20px 20px; }
        .card-title { color:#3b291f; font-weight:700; font-size:1.08rem; }
        .recipe-source { color:#9c7255; font-size:.78rem; margin-bottom:10px; }
        .recipe-desc { color:#78695e; min-height:44px; font-size:.88rem; }
        .recipe-tag {
            display:inline-flex; align-items:center; gap:4px; padding:4px 10px;
            color:#815436; background:#f9ead9; border-radius:999px; font-size:.72rem; font-weight:700;
        }
        .pagination .page-link { color:#9f5623; border-color:#ead9c8; }
        .pagination .active .page-link { color:white; background:#c97735; border-color:#c97735; }
        .footer-cute { margin-top:55px; padding:28px 0; color:#755b49; background:#f6e5d2; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container py-2">
        <a class="navbar-brand" href="index.php">🍜 一人食地图</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <form class="search-form my-2" method="get" action="recipes.php">
                <input name="keyword" value="<?= htmlspecialchars($keyword) ?>" type="search" placeholder="搜菜名、口味或餐厅…" />
                <button aria-label="搜索"><i class="bi bi-search"></i></button>
            </form>
            <div class="d-flex gap-2 ms-lg-3">
                <a href="restaurants.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">找餐厅</a>
                <a href="<?= isset($_SESSION['uid']) ? 'user_profile.php' : 'login.php' ?>" class="btn btn-warm btn-sm">
                    <?= isset($_SESSION['uid']) ? '个人中心' : '登录' ?>
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="container my-4 my-lg-5">
    <section class="warm-page-heading">
        <div class="position-relative" style="z-index:1;">
            <div class="text-uppercase small fw-bold mb-2" style="color:#b96b34;letter-spacing:.13em;">Solo cooking notes</div>
            <h1 class="h3 fw-bold mb-2" style="font-family:'ZCOOL XiaoWei',serif;">一人食，也值得认真摆盘</h1>
            <p class="mb-0 text-muted">从附近餐厅的招牌菜出发，收集适合一个人慢慢尝试的味道。</p>
        </div>
    </section>

    <div class="d-flex justify-content-between align-items-end mt-4">
        <div>
            <h2 class="h5 fw-bold mb-1"><?= $keyword !== '' ? '搜索结果' : '全部食谱' ?></h2>
            <div class="text-muted small">共 <?= $total ?> 道 · 当前第 <?= $page ?> 页</div>
        </div>
        <?php if ($keyword !== ''): ?>
            <a href="recipes.php" class="small text-decoration-none" style="color:#b9642c;">清除搜索</a>
        <?php endif; ?>
    </div>

    <?php if ($recipes): ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 recipe-grid">
            <?php foreach ($recipes as $recipe):
                $minutes = recipeMinutes($recipe['food_name']);
            ?>
                <div class="col">
                    <article class="card-cute">
                        <div class="recipe-image-wrap">
                            <img src="<?= htmlspecialchars(recipeImage($recipe)) ?>" alt="<?= htmlspecialchars($recipe['food_name']) ?>" loading="lazy" />
                            <span class="recipe-number">RECIPE <?= str_pad((string)$recipe['pid'], 2, '0', STR_PAD_LEFT) ?></span>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><?= htmlspecialchars($recipe['food_name']) ?></h3>
                            <div class="recipe-source"><i class="bi bi-shop"></i> 灵感来自 <?= htmlspecialchars($recipe['r_name'] ?? '一人食厨房') ?></div>
                            <p class="recipe-desc"><?= htmlspecialchars($recipe['food_desc'] ?: '简单准备，认真吃饭。') ?></p>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="recipe-tag"><i class="bi bi-clock"></i><?= $minutes ?> 分钟</span>
                                <span class="recipe-tag">¥<?= number_format((float)$recipe['price'], 0) ?></span>
                                <span class="recipe-tag"><?= recipeDifficulty($minutes) ?></span>
                            </div>
                            <a href="recipe_detail.php?pid=<?= $recipe['pid'] ?>" class="btn btn-warm btn-sm w-100">查看做法</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="detail-card text-center py-5 mt-4">
            <div class="display-6 mb-3">🥣</div>
            <h3 class="h5 fw-bold">暂时没有找到相关食谱</h3>
            <p class="text-muted mb-3">换一个菜名或口味试试看。</p>
            <a href="recipes.php" class="btn btn-warm">查看全部</a>
        </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="mt-5" aria-label="食谱分页">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</main>

<footer class="footer-cute">
    <div class="container text-center">
        <p class="mb-1 fw-bold">🍜 一人食地图 · 温暖你的每一餐</p>
        <p class="small mb-0">好好吃饭，是今天也照顾自己的方式。</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/site-enhancements.js"></script>
</body>
</html>
