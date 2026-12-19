<?php
// 此文件被 index.php 包含，但也支持直接访问
if (!isset($pdo)) {
    session_start();
    require_once '../config.php';
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

// 获取门店列表
$keyword = $_GET['keyword'] ?? '';
$city = $_GET['city'] ?? '';

$conditions = ["status IN (0, 1)"];
$params = [];

if ($keyword) {
    $conditions[] = "r_name LIKE ?";
    $params[] = "%$keyword%";
}
if ($city && $city != '全部城市') {
    $conditions[] = "address LIKE ?";
    $params[] = "%$city%";
}

$where = implode(' AND ', $conditions);
$sql = "SELECT * FROM restaurant WHERE $where ORDER BY rid DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$restaurants = $stmt->fetchAll();
?>
<div class="section-header">
    <h4><i class="bi bi-shop"></i> 门店管理</h4>
    <button class="btn btn-primary-cute" data-bs-toggle="modal" data-bs-target="#modalRestaurant">
        <i class="bi bi-plus-lg"></i> 新增门店
    </button>
</div>

<!-- 搜索筛选 -->
<div class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" class="form-control" style="border-radius:14px;border:1.5px solid #efe6db;padding:10px 16px;" placeholder="🔍 搜索门店名称..." id="searchKeyword" value="<?= htmlspecialchars($keyword) ?>" onkeypress="if(event.key==='Enter') doSearch()" />
    </div>
    <div class="col-md-3">
        <select class="form-select" style="border-radius:14px;border:1.5px solid #efe6db;padding:10px 16px;" id="searchCity">
            <option value="">全部城市</option>
            <option value="北京" <?= $city === '北京' ? 'selected' : '' ?>>北京</option>
            <option value="上海">上海</option>
            <option value="广州">广州</option>
            <option value="深圳">深圳</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary-cute w-100" onclick="doSearch()">搜索</button>
    </div>
</div>

<!-- 门店列表 -->
<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>门店名称</th>
                <th>城市</th>
                <th>菜系</th>
                <th>状态</th>
                <th>收录时间</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($restaurants as $r): ?>
            <tr>
                <td><?= $r['rid'] ?></td>
                <td><span class="fw-bold"><?= htmlspecialchars($r['r_name']) ?></span></td>
                <td><?= htmlspecialchars($r['address'] ?? '') ?></td>
                <td><?= htmlspecialchars($r['category'] ?? '') ?></td>
                <td>
                    <span class="badge-status <?= $r['status'] == 1 ? 'active' : 'inactive' ?>">
                        <?= $r['status'] == 1 ? '正常' : '已下架' ?>
                    </span>
                </td>
                <td><?= date('Y-m-d', strtotime($r['create_time'] ?? 'now')) ?></td>
                <td>
                    <button class="btn btn-outline-cute btn-sm">编辑</button>
                    <button class="btn btn-danger-cute btn-sm" onclick="toggleStatus(<?= $r['rid'] ?>, <?= $r['status'] ?>)">
                        <?= $r['status'] == 1 ? '下架' : '上架' ?>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function doSearch() {
    var keyword = document.getElementById('searchKeyword').value.trim();
    var city = document.getElementById('searchCity').value;
    var url = 'index.php?page=restaurants';
    if (keyword) url += '&keyword=' + encodeURIComponent(keyword);
    if (city) url += '&city=' + encodeURIComponent(city);
    window.location.href = url;
}

function toggleStatus(rid, current) {
    var action = current == 1 ? '下架' : '上架';
    if (confirm('确认' + action + '该门店？')) {
        window.location.href = 'action.php?action=' + (current == 1 ? 'offline' : 'online') + '&rid=' + rid;
    }
}
</script>