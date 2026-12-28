# 一人食地图 · 从选店到评价审核

[公开演示](https://zhuchaoyi86-netizen.github.io/solo-dining/) · [课程版首页](docs/home.png) · [本地安装与 ER 图](README.md)

![公开版首页](docs/web.jpg)

## 一个人想吃两道菜，怎样缩小选择范围？

沿用课程页面的橙色标题、场景标签、门店卡片和菜品入口。先按预算和标签选店，再看人均、地址与菜品。没决定时可在筛选结果里随机选一家。收藏表示想去，打卡表示去过，评价才表示对用餐体验的判断。

课程小组的 PHP 与 MariaDB 项目保留在 main。公开版和本轮评价审核、聚合改造属于 AI 辅助的作品集扩展。演示样本为 24 家门店与 50 道菜，不能据此判断实时价格或营业情况。

| 操作 | GitHub Pages 公开版 | 本机 PHP 版 |
|---|---|---|
| 查店 | [gh-pages](https://github.com/zhuchaoyi86-netizen/solo-dining/tree/gh-pages) 中 data.js 供 app.js 筛选 | [restaurants.php](restaurants.php) 用 PDO 参数查询，EXISTS 匹配菜名，避免一道菜对应一行门店 |
| 记录 | 浏览器本地保存，足迹和打卡地图供本人查看 | 登录后按用户和门店读写 review |
| 审核 | 同一浏览器切换到本机审核，模拟通过或驳回 | 独立管理员登录，审核后由数据库决定可见性 |

公开站是静态文件，两个版本不互传数据。修改公开站的标签、菜品或卡片，请在 gh-pages 分支调整数据和渲染。修改 PHP 版需要调整本机数据库。两边的样本不会自动同步。

## 为什么收藏不会拉低均分

restaurant.rid 对应 recipe.rid 和 review.rid，user.uid 对应 review.uid。review.id 标识单条记录。应用按 uid 和 rid 查找记录，收藏和打卡各有标志位。仅收藏也可能产生一行，统计评价不能直接数整张表。当前表没有强制用户与门店组合唯一，多人并发写入前应检查重复并补唯一约束。

1. [填写评价](review_add.php) 校验综合分及五项评分为 1 至 5，正文 10 至 500 字。复用已有记录时保留收藏和打卡，修改评价重新待审。[字段表](review_fields.php) 管理维度名。
2. [管理员列表](admin/reviews.php) 查看内容，[审核处理](admin/action.php) 仅对待审记录操作。audit_status 为 0 待审、1 通过、2 驳回。
3. [门店详情](restaurant_detail.php) 只展示通过的评价，五项均分取自获批记录。首页门店原有推荐分仍为样本字段，两种分数口径不同。

```sql
SELECT rid, COUNT(score) AS reviews, AVG(privacy_score) AS avg_privacy
FROM review
WHERE audit_status = 1 AND score IS NOT NULL
GROUP BY rid;
```

## 双角色复测

按 README 在空测试库导入样本并创建管理员，用普通窗口和隐私窗口分开登录。以没有其他评价的门店为例。

| 操作 | 预期结果 |
|---|---|
| 收藏并打卡 | 个人记录可查，未新增有效评价 |
| 写评价，私密性选 1 | 个人页待审，公开详情没有该正文 |
| 管理员通过 | 详情可见，私密性均分 1.0 |
| 改为 4 分重新提交 | 恢复待审，原评价暂时退出公开统计 |
| 管理员驳回 | 门店不显示该评价，个人可继续修改 |

新增评分维度时同步更新数据库字段、表单校验、写入参数和详情聚合。仅修改页面标签不能保存新分数。课程版部分状态操作仍使用 GET，限定在本机测试，公开部署前需补齐请求防伪与服务端权限检查。
