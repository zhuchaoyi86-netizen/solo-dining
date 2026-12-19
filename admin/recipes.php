<?php
// 食谱管理 - 被 index.php 包含
if (!isset($pdo)) {
    session_start();
    require_once '../config.php';
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

// 获取食谱列表（关联门店）
$sql = "SELECT r.*, rt.r_name FROM recipe r
        LEFT JOIN restaurant rt ON r.rid = rt.rid
        ORDER BY r.pid DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$recipes = $stmt->fetchAll();

// 获取门店列表（用于新增）
$stmt2 = $pdo->query("SELECT rid, r_name FROM restaurant WHERE status = 1 ORDER BY r_name");
$restaurants = $stmt2->fetchAll();
?>
<div class="section-header">
    <h4><i class="bi bi-book"></i> 食谱管理</h4>
    <button class="btn btn-primary-cute" data-bs-toggle="modal" data-bs-target="#modalRecipe">
        <i class="bi bi-plus-lg"></i> 新增食谱
    </button>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>标题</th>
                <th>所属门店</th>
                <th>价格</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($recipes as $r): ?>
            <tr>
                <td><?= $r['pid'] ?></td>
                <td><span class="fw-bold"><?= htmlspecialchars($r['food_name']) ?></span></td>
                <td><?= htmlspecialchars($r['r_name'] ?? '未关联') ?></td>
                <td>¥<?= number_format($r['price'] ?? 0, 0) ?></td>
                <td>
                    <button class="btn btn-outline-cute btn-sm" data-bs-toggle="modal" data-bs-target="#modalRecipeEdit"
                            onclick="editRecipe(<?= $r['pid'] ?>, '<?= addslashes($r['food_name']) ?>', <?= $r['rid'] ?? 0 ?>, <?= $r['price'] ?? 0 ?>)">
                        编辑
                    </button>
                    <button class="btn btn-danger-cute btn-sm" onclick="deleteRecipe(<?= $r['pid'] ?>)">删除</button>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($recipes)): ?>
            <tr>
                <td colspan="5" class="text-center text-muted py-4">暂无食谱</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- 新增食谱模态框 -->
<div class="modal fade" id="modalRecipe" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:24px;border:1px solid #efe6db;">
            <div class="modal-header" style="border-bottom:1px solid #efe6db;">
                <h5 class="modal-title fw-bold"><i class="bi bi-book" style="color:#c67a3a;"></i> 新增食谱</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="action.php?action=add_recipe">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-bold">食谱名称 <span class="text-danger">*</span></label>
                        <input type="text" name="food_name" class="form-control" style="border-radius:14px;border:1.5px solid #efe6db;padding:10px 16px;" required />
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">所属门店</label>
                        <select name="rid" class="form-select" style="border-radius:14px;border:1.5px solid #efe6db;padding:10px 16px;">
                            <option value="0">未关联</option>
                            <?php foreach($restaurants as $rt): ?>
                            <option value="<?= $rt['rid'] ?>"><?= htmlspecialchars($rt['r_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">价格 <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" style="border-radius:14px;border:1.5px solid #efe6db;padding:10px 16px;" step="0.01" required />
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">描述</label>
                        <textarea name="food_desc" class="form-control" style="border-radius:14px;border:1.5px solid #efe6db;padding:10px 16px;" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #efe6db;">
                    <button type="button" class="btn btn-outline-cute" data-bs-dismiss="modal">取消</button>
                    <button type="submit" class="btn btn-primary-cute">保存食谱</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function deleteRecipe(pid) {
    if (confirm('确认删除该食谱？')) {
        window.location.href = 'action.php?action=delete_recipe&pid=' + pid;
    }
}
function editRecipe(pid, name, rid, price) {
    // 简单编辑 - 跳转到编辑页面
    window.location.href = 'action.php?action=edit_recipe&pid=' + pid;
}
</script>