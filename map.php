<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>打卡地图 · 一人食地图</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/site-enhancements.css" />
    <style>
        body { font-family: 'Quicksand', sans-serif; background-color: #FFFDF5; color: #5D4037; }
        .navbar-custom {
            background-color: #FFF8E1;
            border-bottom: 3px solid #FFD54F;
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.2);
        }
        .navbar-custom .navbar-brand {
            font-weight: 700;
            color: #F57F17 !important;
            font-size: 1.6rem;
        }
        .search-group {
            display: flex;
            align-items: stretch;
            width: 100%;
            max-width: 480px;
            border-radius: 60px;
            overflow: hidden;
            border: 2px solid #FFD54F;
            background: white;
        }
        .search-group select {
            border: none;
            background: white;
            padding: 6px 12px;
            font-size: 0.9rem;
            color: #5D4037;
            font-weight: 600;
            flex-shrink: 0;
            width: auto;
            min-width: 80px;
            outline: none;
            border-right: 1px solid #f0e0b0;
        }
        .search-group input {
            border: none;
            flex: 1;
            padding: 6px 12px;
            font-size: 0.9rem;
            outline: none;
            min-width: 120px;
        }
        .search-group button {
            border: none;
            background: #FFD54F;
            color: #4E342E;
            font-weight: 700;
            padding: 0 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
            flex-shrink: 0;
        }
        .search-group button:hover { background: #FFCA28; }
        .btn-cute-yellow {
            background-color: #FFD54F;
            border: none;
            color: #4E342E;
            font-weight: 700;
            border-radius: 30px;
            padding: 8px 22px;
            transition: 0.3s;
        }
        .btn-cute-yellow:hover { background-color: #FFCA28; transform: scale(1.04); }
        .btn-outline-cute {
            border: 2px solid #FFD54F;
            color: #795548;
            border-radius: 30px;
            font-weight: 600;
            background: transparent;
        }
        .btn-outline-cute:hover { background-color: #FFD54F; color: #4E342E; }
        .map-container {
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.12);
            border: 2px solid #FFF3C4;
            height: 500px;
            background: #f5f0e8;
        }
        .map-container iframe,
        .map-container img {
            width: 100%;
            height: 100%;
            border: none;
            object-fit: cover;
            object-position: center bottom;
        }
        .checkin-list {
            background: white;
            border-radius: 28px;
            padding: 1.5rem;
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.12);
            border: 1px solid #FFF3C4;
            height: 100%;
            min-height: 500px;
        }
        .checkin-item {
            padding: 10px 0;
            border-bottom: 1px solid #F5F0E8;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .checkin-item:last-child { border-bottom: none; }
        .checkin-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #FFD54F;
            flex-shrink: 0;
        }
        .checkin-dot.gray { background: #ddd; }
        .footer-cute {
            background: #FFF3C4;
            color: #5D4037;
            border-top: 4px solid #FFD54F;
            padding: 1.5rem 0;
            margin-top: 3rem;
        }
        .footer-cute a { color: #795548; font-weight: 600; text-decoration: none; }
        .footer-cute a:hover { color: #F57F17; }
        @media (max-width: 768px) {
            .search-group { max-width: 100%; }
            .map-container { height: 300px; }
        }
    </style>
</head>
<body>

<!-- ===== 导航栏 ===== -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.html">🍜 一人食地图</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <div class="search-group mx-auto my-2 my-lg-0">
                <select><option selected>北京</option><option>上海</option></select>
                <input type="search" placeholder="搜店名、菜系..." />
                <button>🔍</button>
            </div>
            <div class="d-flex ms-2">
                <a href="login.html" class="btn btn-outline-cute btn-sm me-2">登录</a>
                <a href="register.html" class="btn btn-cute-yellow btn-sm">注册</a>
            </div>
        </div>
    </div>
</nav>

<!-- ===== 主要内容 ===== -->
<main class="container my-4">

    <div class="row g-4">
        <!-- 地图主区 -->
        <div class="col-lg-8">
            <div class="map-container">
                <img src="uploads/maps/haidian-amap.png" alt="高德地图海淀区截图" />
            </div>
            <div class="mt-2 text-muted small text-center">
                <i class="bi bi-info-circle"></i> 图钉颜色：<span style="color:#FFD54F;">●</span> 已打卡 &nbsp; <span style="color:#ccc;">●</span> 未打卡
            </div>
        </div>

        <!-- 我的打卡侧栏 -->
        <div class="col-lg-4">
            <div class="checkin-list">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold"><i class="bi bi-pin-map-fill" style="color:#F57F17;"></i> 我的打卡</h5>
                    <span class="badge bg-warning text-dark">共 0 家</span>
                </div>
                <hr />
                <div class="text-center text-muted py-5">
                    <i class="bi bi-emoji-smile fs-1"></i>
                    <p class="mt-2">还没有打卡记录</p>
                    <p class="small">去门店详情页点击「打卡」按钮吧</p>
                    <a href="restaurants.html" class="btn btn-cute-yellow btn-sm">去探索门店</a>
                </div>
            </div>
        </div>
    </div>

</main>

<!-- ===== 页脚 ===== -->
<footer class="footer-cute">
    <div class="container text-center">
        <p class="mb-1">🍜 一人食地图 · 让每一顿一人食都吃得明白</p>
        <p class="small"><a href="#">关于我们</a> · <a href="merchant_apply.html">商户入驻</a> · <a href="#">联系方式</a> · <a href="#">免责声明</a></p>
        <p class="small mb-0">© 2026 一人食地图 · 温暖你的每一餐</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/site-enhancements.js"></script>
</body>
</html>
