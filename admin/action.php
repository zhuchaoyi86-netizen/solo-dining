<?php
session_start();
require_once '../config.php';

// 检查登录
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$action = $_GET['action'] ?? '';

switch ($action) {
    // ===== 门店上下架 =====
    case 'online':
        $rid = intval($_GET['rid'] ?? 0);
        if ($rid) {
            $stmt = $pdo->prepare("UPDATE restaurant SET status = 1 WHERE rid = ?");
            $stmt->execute([$rid]);
        }
        header('Location: index.php?page=restaurants');
        break;

    case 'offline':
        $rid = intval($_GET['rid'] ?? 0);
        if ($rid) {
            $stmt = $pdo->prepare("UPDATE restaurant SET status = 0 WHERE rid = ?");
            $stmt->execute([$rid]);
        }
        header('Location: index.php?page=restaurants');
        break;

    // ===== 用户禁用/恢复 =====
    case 'ban_user':
        $uid = intval($_GET['uid'] ?? 0);
        if ($uid) {
            $stmt = $pdo->prepare("UPDATE user SET status = 0 WHERE uid = ?");
            $stmt->execute([$uid]);
        }
        header('Location: index.php?page=users');
        break;

    case 'unban_user':
        $uid = intval($_GET['uid'] ?? 0);
        if ($uid) {
            $stmt = $pdo->prepare("UPDATE user SET status = 1 WHERE uid = ?");
            $stmt->execute([$uid]);
        }
        header('Location: index.php?page=users');
        break;

    // ===== 评价审核 =====
    case 'approve_review':
        $id = intval($_GET['id'] ?? 0);
        if ($id) {
            $stmt = $pdo->prepare("UPDATE review SET audit_status = 1 WHERE id = ? AND score IS NOT NULL AND audit_status=0");
            $stmt->execute([$id]);
        }
        header('Location: index.php?page=reviews');
        break;

    case 'reject_review':
        $id = intval($_GET['id'] ?? 0);
        if ($id) {
            $stmt = $pdo->prepare("UPDATE review SET audit_status = 2 WHERE id = ? AND score IS NOT NULL AND audit_status=0");
            $stmt->execute([$id]);
        }
        header('Location: index.php?page=reviews');
        break;

    // ===== 食谱管理 =====
    case 'add_recipe':
        $food_name = trim($_POST['food_name'] ?? '');
        $rid = intval($_POST['rid'] ?? 0);
        $price = floatval($_POST['price'] ?? 0);
        $food_desc = trim($_POST['food_desc'] ?? '');

        if ($food_name && $price > 0) {
            $stmt = $pdo->prepare("INSERT INTO recipe (food_name, rid, price, food_desc) VALUES (?, ?, ?, ?)");
            $stmt->execute([$food_name, $rid, $price, $food_desc]);
        }
        header('Location: index.php?page=recipes');
        break;

    case 'delete_recipe':
        $pid = intval($_GET['pid'] ?? 0);
        if ($pid) {
            $stmt = $pdo->prepare("DELETE FROM recipe WHERE pid = ?");
            $stmt->execute([$pid]);
        }
        header('Location: index.php?page=recipes');
        break;

    // ===== 商户申请 =====
    case 'update_merchant':
        $id = intval($_GET['id'] ?? 0);
        $status = intval($_GET['status'] ?? 0);
        if ($id && $status > 0) {
            $stmt = $pdo->prepare("UPDATE shop_apply SET apply_status = ? WHERE apply_id = ?");
            $stmt->execute([$status, $id]);
        }
        header('Location: index.php?page=merchants');
        break;

    default:
        header('Location: index.php');
        break;
}
exit;