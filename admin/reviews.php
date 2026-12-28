<?php
require_once __DIR__.'/../review_fields.php';
// 评价审核 - 被 index.php 包含
if (!isset($pdo)) {
    session_start();
    require_once '../config.php';
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

// 获取待审核评价
$status = $_GET['status'] ?? 'pending'; // pending, all

if ($status === 'pending') {
    $sql = "SELECT r.*, u.nickname, rt.r_name FROM review r
            JOIN user u ON r.uid = u.uid
            JOIN restaurant rt ON r.rid = rt.rid
            WHERE r.score IS NOT NULL AND r.audit_status = 0
            ORDER BY r.create_time DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $reviews = $stmt->fetchAll();
    $title = '待审核评价';
    $badge_text = '待审核：' . count($reviews) . ' 条';
    $badge_class = 'orange';
} else {
    $sql = "SELECT r.*, u.nickname, rt.r_name FROM review r
            JOIN user u ON r.uid = u.uid
            JOIN restaurant rt ON r.rid = rt.rid
            WHERE r.score IS NOT NULL AND r.audit_status != 0
            ORDER BY r.create_time DESC LIMIT 20";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $reviews = $stmt->fetchAll();
    $title = '所有评价';
    $badge_text = '共 ' . count($reviews) . ' 条';
    $badge_class = 'blue';
}

// 统计待审核数量
$stmt2 = $pdo->query("SELECT COUNT(*) FROM review WHERE score IS NOT NULL AND audit_status = 0");
$pending_count = $stmt2->fetchColumn();
?>
<div class="section-header">
    <h4><i class="bi bi-star"></i> <?= $title ?></h4>
    <div>
        <a href="index.php?page=reviews&status=pending" class="btn btn-outline-cute btn-sm <?= $status === 'pending' ? 'active' : '' ?>">
            ⏳ 待审核 <span class="badge" style="background:#e67e22;color:white;font-size:0.6rem;"><?= $pending_count ?></span>
        </a>
        <a href="index.php?page=reviews&status=all" class="btn btn-outline-cute btn-sm <?= $status === 'all' ? 'active' : '' ?>">
            📋 全部评价
        </a>
    </div>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>用户</th>
                <th>门店</th>
                <th>评分</th>
                <th>评价内容</th>
                <th>时间</th>
                <th>状态</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($reviews as $r):
                $status_map = [
                    0 => ['text' => '待审核', 'class' => 'pending'],
                    1 => ['text' => '已通过 ✅', 'class' => 'approved'],
                    2 => ['text' => '已驳回', 'class' => 'rejected']
                ];
                $s = $status_map[$r['audit_status'] ?? 0] ?? $status_map[0];
            ?>
            <tr>
                <td><span class="fw-bold"><?= htmlspecialchars($r['nickname'] ?? '用户') ?></span></td>
                <td><?= htmlspecialchars($r['r_name'] ?? '') ?></td>
                <td>
                    <span style="color:#f5b342;"><?= str_repeat('★', $r['score'] ?? 0) ?></span>
                </td>
                <td style="max-width:200px;"><?= rating_line($r) ?><?= htmlspecialchars(mb_substr($r['content'] ?? '', 0, 30)) ?>...</td>
                <td><?= date('Y-m-d', strtotime($r['create_time'] ?? 'now')) ?></td>
                <td><span class="badge-status <?= $s['class'] ?>"><?= $s['text'] ?></span></td>
                <td>
                    <?php if(($r['audit_status'] ?? 0) == 0): ?>
                        <button class="btn btn-success-cute btn-sm" onclick="approveReview(<?= $r['id'] ?>)">通过</button>
                        <button class="btn btn-danger-cute btn-sm" onclick="rejectReview(<?= $r['id'] ?>)">驳回</button>
                    <?php else: ?>
                        <span class="text-muted small">已处理</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($reviews)): ?>
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    <?= $status === 'pending' ? '🎉 暂无待审核评价' : '暂无评价记录' ?>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function approveReview(id) {
    if (confirm('确认通过该评价？')) {
        window.location.href = 'action.php?action=approve_review&id=' + id;
    }
}
function rejectReview(id) {
    if (confirm('确认驳回该评价？')) {
        window.location.href = 'action.php?action=reject_review&id=' + id;
    }
}
</script>