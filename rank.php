<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <link rel="icon" href="data:,">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>城市榜单 · 一人食地图</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet" />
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
        .rank-card {
            background: white;
            border-radius: 28px;
            padding: 1.5rem;
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.12);
            border: 1px solid #FFF3C4;
            margin-bottom: 1.5rem;
        }
        .rank-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #F5F0E8;
            gap: 12px;
        }
        .rank-item:last-child { border-bottom: none; }
        .rank-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #FFF3C4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #795548;
            flex-shrink: 0;
        }
        .rank-number.top1 { background: #FFD54F; color: #4E342E; }
        .rank-number.top2 { background: #FFE082; color: #4E342E; }
        .rank-number.top3 { background: #FFECB3; color: #4E342E; }
        .nav-pills .nav-link {
            color: #795548;
            border-radius: 30px;
            font-weight: 600;
        }
        .nav-pills .nav-link.active {
            background-color: #FFD54F;
            color: #4E342E;
        }
        .nav-pills .nav-link:hover {
            background-color: #FFE082;
            color: #4E342E;
        }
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

    <!-- 城市选择器 -->
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h4 class="fw-bold"><i class="bi bi-trophy-fill" style="color:#F57F17;"></i> 城市榜单</h4>
        <select class="form-select w-auto border-2 border-warning-subtle">
            <option selected>北京</option>
            <option>上海</option>
            <option>广州</option>
            <option>深圳</option>
        </select>
    </div>

    <!-- Tab 切换 -->
    <ul class="nav nav-pills mt-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab1" type="button">🍚 平价单人餐榜</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab2" type="button">🕊️ 治愈安静小店榜</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab3" type="button">🍱 单人简餐榜</button>
        </li>
    </ul>

    <!-- Tab 内容 -->
    <div class="tab-content mt-3">
        <!-- 平价单人餐榜 -->
        <div class="tab-pane fade show active" id="tab1">
            <div class="rank-card">
                <div class="rank-item">
                    <span class="rank-number top1">1</span>
                    <div>
                        <div class="fw-bold">小川料理 <span class="badge bg-warning text-dark ms-2">⭐ 4.8</span></div>
                        <div class="text-muted small">人均 ¥45 · 朝阳区 · 日料</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number top2">2</span>
                    <div>
                        <div class="fw-bold">慢时光咖啡馆 <span class="badge bg-warning text-dark ms-2">⭐ 4.9</span></div>
                        <div class="text-muted small">人均 ¥38 · 海淀区 · 咖啡简餐</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number top3">3</span>
                    <div>
                        <div class="fw-bold">面屋一人前 <span class="badge bg-warning text-dark ms-2">⭐ 4.7</span></div>
                        <div class="text-muted small">人均 ¥32 · 西城区 · 拉面</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number">4</span>
                    <div>
                        <div class="fw-bold">小锅演义 <span class="badge bg-warning text-dark ms-2">⭐ 4.6</span></div>
                        <div class="text-muted small">人均 ¥58 · 东城区 · 火锅</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number">5</span>
                    <div>
                        <div class="fw-bold">深夜食堂 <span class="badge bg-warning text-dark ms-2">⭐ 4.5</span></div>
                        <div class="text-muted small">人均 ¥68 · 朝阳区 · 日料</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
            </div>
        </div>

        <!-- 治愈安静小店榜 -->
        <div class="tab-pane fade" id="tab2">
            <div class="rank-card">
                <div class="rank-item">
                    <span class="rank-number top1">1</span>
                    <div>
                        <div class="fw-bold">慢时光咖啡馆 <span class="badge bg-warning text-dark ms-2">⭐ 4.9</span></div>
                        <div class="text-muted small">海淀区 · 咖啡简餐</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number top2">2</span>
                    <div>
                        <div class="fw-bold">小川料理 <span class="badge bg-warning text-dark ms-2">⭐ 4.8</span></div>
                        <div class="text-muted small">朝阳区 · 日料</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number top3">3</span>
                    <div>
                        <div class="fw-bold">面屋一人前 <span class="badge bg-warning text-dark ms-2">⭐ 4.7</span></div>
                        <div class="text-muted small">西城区 · 拉面</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number">4</span>
                    <div>
                        <div class="fw-bold">深夜食堂 <span class="badge bg-warning text-dark ms-2">⭐ 4.5</span></div>
                        <div class="text-muted small">朝阳区 · 日料</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number">5</span>
                    <div>
                        <div class="fw-bold">一人食小馆 <span class="badge bg-warning text-dark ms-2">⭐ 4.4</span></div>
                        <div class="text-muted small">海淀区 · 简餐</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
            </div>
        </div>

        <!-- 单人简餐榜 -->
        <div class="tab-pane fade" id="tab3">
            <div class="rank-card">
                <div class="rank-item">
                    <span class="rank-number top1">1</span>
                    <div>
                        <div class="fw-bold">小锅演义 <span class="badge bg-warning text-dark ms-2">⭐ 4.6</span></div>
                        <div class="text-muted small">东城区 · 火锅 · 单人套餐</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number top2">2</span>
                    <div>
                        <div class="fw-bold">小川料理 <span class="badge bg-warning text-dark ms-2">⭐ 4.8</span></div>
                        <div class="text-muted small">朝阳区 · 日料 · 小份菜</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number top3">3</span>
                    <div>
                        <div class="fw-bold">面屋一人前 <span class="badge bg-warning text-dark ms-2">⭐ 4.7</span></div>
                        <div class="text-muted small">西城区 · 拉面</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number">4</span>
                    <div>
                        <div class="fw-bold">一人食小馆 <span class="badge bg-warning text-dark ms-2">⭐ 4.4</span></div>
                        <div class="text-muted small">海淀区 · 简餐</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
                </div>
                <div class="rank-item">
                    <span class="rank-number">5</span>
                    <div>
                        <div class="fw-bold">慢时光咖啡馆 <span class="badge bg-warning text-dark ms-2">⭐ 4.9</span></div>
                        <div class="text-muted small">海淀区 · 咖啡简餐</div>
                    </div>
                    <a href="restaurant_detail.html" class="btn btn-outline-cute btn-sm ms-auto">查看</a>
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
</body>
</html>