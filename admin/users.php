<?php
// 用户管理 - 被 index.php 包含
if (!isset($pdo)) {
    session_start();
    require_once '../config.php';
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

// 获取用户列表
$keyword = $_GET['keyword'] ?? '';
$conditions = [];
$params = [];

if ($keyword) {
    $conditions[] = "username LIKE ? OR nickname LIKE ?";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

$where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
$sql = "SELECT * FROM user $where ORDER BY uid DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

// 统计每个用户的评价数
$review_counts = [];
foreach ($users as $u) {
    $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM review WHERE uid = ? AND score IS NOT NULL");
    $stmt2->execute([$u['uid']]);
    $review_counts[$u['uid']] = $stmt2->fetchColumn();
}
?>
<div class="section-header">
    <h4><i class="bi bi-people"></i> 用户管理</h4>
    <span class="text-muted small">共 <?= count($users) ?> 位用户</span>
</div>

<!-- 搜索 -->
<div class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" class="form-control" style="border-radius:14px;border:1.5px solid #efe6db;padding:10px 16px;" placeholder="🔍 搜索用户..." id="userSearch" value="<?= htmlspecialchars($keyword) ?>" onkeypress="if(event.key==='Enter') doUserSearch()" />
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary-cute w-100" onclick="doUserSearch()">搜索</button>
    </div>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>昵称</th>
                <th>用户名</th>
                <th>手机号</th>
                <th>注册时间</th>
                <th>评价数</th>
                <th>状态</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $u): ?>
            <tr>
                <td><?= $u['uid'] ?></td>
                <td><span class="fw-bold"><?= htmlspecialchars($u['nickname'] ?? $u['username']) ?></span></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['phone'] ?? '') ?></td>
                <td><?= date('Y-m-d', strtotime($u['create_time'] ?? 'now')) ?></td>
                <td><?= $review_counts[$u['uid']] ?? 0 ?></td>
                <td>
                    <span class="badge-status <?= $u['status'] == 1 ? 'active' : 'inactive' ?>">
                        <?= $u['status'] == 1 ? '正常' : '已禁用' ?>
                    </span>
                </td>
                <td>
                    <button class="btn btn-danger-cute btn-sm" onclick="toggleUser(<?= $u['uid'] ?>, <?= $u['status'] ?>)">
                        <?= $u['status'] == 1 ? '禁用' : '恢复' ?>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function doUserSearch() {
    var keyword = document.getElementById('userSearch').value.trim();
    var url = 'index.php?page=users';
    if (keyword) url += '&keyword=' + encodeURIComponent(keyword);
    window.location.href = url;
}

function toggleUser(uid, current) {
    var action = current == 1 ? '禁用' : '恢复';
    if (confirm('确认' + action + '该用户？')) {
        window.location.href = 'action.php?action=' + (current == 1 ? 'ban_user' : 'unban_user') + '&uid=' + uid;
    }
}
</script>