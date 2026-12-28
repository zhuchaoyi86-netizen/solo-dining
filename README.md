# 一人食地图 · 北京餐厅与菜品检索

[在线体验一人食地图](https://zhuchaoyi86-netizen.github.io/solo-dining/) · [浏览个人作品集](https://zhuchaoyi86-netizen.github.io/) · [静态版源码](https://github.com/zhuchaoyi86-netizen/solo-dining/tree/gh-pages)

[需求、页面与验收](DESIGN.md) · 在线版可按标签和预算选店、查看菜品、随机选店、收藏、打卡、写评价与模拟审核。个人记录只存在当前浏览器。下方保留 PHP 版首页截图，真实账号和数据库审核需按本文在本地运行。

一个人吃饭时，餐厅是否有合适的分量和相对独立的座位？这个课程小组项目将门店、菜品和个人评价放在同一条浏览路径中。使用 PHP、PDO 和 MariaDB，演示数据包含 **24 家餐厅、50 道菜品**。

![一人食地图首页](docs/home.png)

## 体验路径

1. 从首页进入餐厅列表，搜索“餐饮中心”，打开门店详情查看地图和菜品。
2. 注册本地测试账号，收藏餐厅，在“我的收藏”核对结果。还可以打卡，按私密性、服务、分量、氛围与性价比评价。
3. 管理员从 `/admin/login.php` 进入后台，管理餐厅、菜品、用户、评价和商户申请。

首页推荐按门店已有评分排序。演示评分随餐厅数据提供，无法从清空后的评论表还原。

## 本地运行

已在 PHP 8.2 与 XAMPP 自带的 MariaDB 下测试。需要 pdo_mysql 和 mbstring 扩展。请先建一个**空的** UTF-8 数据库 solo_dining，准备具有该库建表和读写权限的本地用户。以下命令在仓库根目录用 Bash 执行，用户名按实际情况调整。

```bash
export DB_HOST=127.0.0.1 DB_PORT=3306 DB_NAME=solo_dining DB_USER=solo_app
read -rsp '数据库密码 ' DB_PASSWORD
echo
export DB_PASSWORD
mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" -p "$DB_NAME" < database/demo.sql
php scripts/check.php
php -S 127.0.0.1:8000
```

访问 [本地首页](http://127.0.0.1:8000)。导入只需一次。使用 Unix socket 时，设置 DB_SOCKET，mysql 导入命令也要改用对应的 -S 参数。检查脚本只读，核对六张表和菜品归属。页面样式、图标和部分地图服务依赖外网。

后台没有预设账号。可在启动 PHP 服务前，在同一个已配置数据库变量的 Bash 会话执行以下命令创建 admin。密码为 12 至 72 字节，已有同名账号时请勿重复创建。

```bash
read -rsp '管理员密码 ' ADMIN_INPUT
echo
printf '%s' "$ADMIN_INPUT" | php scripts/create_admin.php
unset ADMIN_INPUT
```

## 数据结构

```mermaid
erDiagram
    RESTAURANT ||--o{ RECIPE : offers
    RESTAURANT ||--o{ REVIEW : receives
    USER ||--o{ REVIEW : writes
```

- [初始化脚本](database/demo.sql) 只提供业务表结构与餐厅、菜品记录。review 同时保存评价、打卡和收藏状态。admin 与 shop_apply 分别管理后台身份和入驻申请。
- [页面资源](assets/) 与 uploads 中的图片随交付版保留。scripts 下的媒体维护脚本不属于启动步骤，部分需要额外素材或网络。
- 本仓库仅供课程演示。未附原账号、学生记录、历史评论、商户联系方式或原始数据库备份。菜品、图片与地图的使用范围需在公开发布前核实。
- 本地 PHP 服务仅绑定回环地址。部分状态操作沿用 GET 请求，公开部署前还需补齐请求防伪、权限检查及静态资源访问限制。
