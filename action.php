<?php
// action.php - 处理收藏、打卡、取消收藏、取消打卡
require_once 'config.php';

// 检查登录
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';
$rid = isset($_GET['rid']) ? intval($_GET['rid']) : 0;

if ($rid <= 0) {
    header('Location: restaurants.php');
    exit;
}

// 获取门店信息
$stmt = $pdo->prepare("SELECT r_name FROM restaurant WHERE rid = ?");
$stmt->execute([$rid]);
$restaurant = $stmt->fetch();
if (!$restaurant) {
    header('Location: restaurants.php');
    exit;
}

// 检查是否已有评价记录
$stmt = $pdo->prepare("SELECT * FROM review WHERE uid = ? AND rid = ?");
$stmt->execute([$uid, $rid]);
$review = $stmt->fetch();

switch ($action) {
    case 'collect':
        // 切换收藏状态
        if ($review) {
            $new_status = $review['is_collect'] ? 0 : 1;
            $stmt2 = $pdo->prepare("UPDATE review SET is_collect = ? WHERE uid = ? AND rid = ?");
            $stmt2->execute([$new_status, $uid, $rid]);
            $msg = $new_status ? '已收藏' : '已取消收藏';
        } else {
            // 新建记录
            $stmt2 = $pdo->prepare("INSERT INTO review (uid, rid, is_collect) VALUES (?, ?, 1)");
            $stmt2->execute([$uid, $rid]);
            $msg = '已收藏';
        }
        break;

    case 'uncollect':
        // 取消收藏
        if ($review) {
            $stmt2 = $pdo->prepare("UPDATE review SET is_collect = 0 WHERE uid = ? AND rid = ?");
            $stmt2->execute([$uid, $rid]);
            $msg = '已取消收藏';
        } else {
            $msg = '尚未收藏';
        }
        break;

    case 'checkin':
        // 切换打卡状态
        if ($review) {
            $new_status = $review['is_checkin'] ? 0 : 1;
            $stmt2 = $pdo->prepare("UPDATE review SET is_checkin = ? WHERE uid = ? AND rid = ?");
            $stmt2->execute([$new_status, $uid, $rid]);
            $msg = $new_status ? '打卡成功 ✅' : '已取消打卡';
        } else {
            $stmt2 = $pdo->prepare("INSERT INTO review (uid, rid, is_checkin) VALUES (?, ?, 1)");
            $stmt2->execute([$uid, $rid]);
            $msg = '打卡成功 ✅';
        }
        break;

    case 'uncheckin':
        // 取消打卡
        if ($review) {
            $stmt2 = $pdo->prepare("UPDATE review SET is_checkin = 0 WHERE uid = ? AND rid = ?");
            $stmt2->execute([$uid, $rid]);
            $msg = '已取消打卡';
        } else {
            $msg = '尚未打卡';
        }
        break;
}

// 返回原页面并显示消息
$_SESSION['action_msg'] = $msg;
$referer = $_SERVER['HTTP_REFERER'] ?? 'restaurant_detail.php?rid=' . $rid;
header('Location: ' . $referer);
exit;
?>