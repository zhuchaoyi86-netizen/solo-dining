<?php
// 商户申请 - 被 index.php 包含
if (!isset($pdo)) {
    session_start();
    require_once '../config.php';
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

// 获取商户申请列表
$sql = "SELECT * FROM shop_apply ORDER BY apply_id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$merchants = $stmt->fetchAll();

$status_map = [
    0 => ['text' => '待处理', 'class' => 'pending'],
    1 => ['text' => '已联系', 'class' => 'approved'],
    2 => ['text' => '已收录', 'class' => 'approved']
];
?>
<div class="section-header">
    <h4><i class="bi bi-file-earmark-text"></i> 商户申请处理</h4>
    <span class="text-muted small">预留功能 · 演示版仅做展示</span>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>门店名称</th>
                <th>联系人</th>
                <th>电话</th>
                <th>地址</th>
                <th>状态</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($merchants as $m):
                $s = $status_map[$m['apply_status'] ?? 0] ?? $status_map[0];
            ?>
            <tr>
                <td><?= $m['apply_id'] ?></td>
                <td><span class="fw-bold"><?= htmlspecialchars($m['shop_name'] ?? '') ?></span></td>
                <td><?= htmlspecialchars($m['applicant_name'] ?? '') ?></td>
                <td><?= htmlspecialchars($m['phone'] ?? '') ?></td>
                <td><?= htmlspecialchars($m['address'] ?? '') ?></td>
                <td><span class="badge-status <?= $s['class'] ?>"><?= $s['text'] ?></span></td>
                <td>
                    <?php if(($m['apply_status'] ?? 0) == 0): ?>
                        <button class="btn btn-success-cute btn-sm" onclick="updateMerchant(<?= $m['apply_id'] ?>, 1)">已联系</button>
                        <button class="btn btn-primary-cute btn-sm" onclick="updateMerchant(<?= $m['apply_id'] ?>, 2)">已收录</button>
                    <?php elseif(($m['apply_status'] ?? 0) == 1): ?>
                        <button class="btn btn-primary-cute btn-sm" onclick="updateMerchant(<?= $m['apply_id'] ?>, 2)">已收录</button>
                        <span class="text-muted small">已联系</span>
                    <?php else: ?>
                        <span class="text-muted small">✅ 已处理</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($merchants)): ?>
            <tr>
                <td colspan="7" class="text-center text-muted py-4">暂无商户申请</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function updateMerchant(id, status) {
    var text = status == 1 ? '标记为已联系' : '标记为已收录';
    if (confirm('确认' + text + '？')) {
        window.location.href = 'action.php?action=update_merchant&id=' + id + '&status=' + status;
    }
}
</script>