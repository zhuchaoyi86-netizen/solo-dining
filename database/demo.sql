SET NAMES utf8mb4;

CREATE TABLE `admin` (
  `aid` int(11) NOT NULL AUTO_INCREMENT,
  `admin_name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `create_time` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`aid`),
  UNIQUE KEY `admin_name` (`admin_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `user` (
  `uid` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nickname` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1 COMMENT '1',
  `create_time` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`uid`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `restaurant` (
  `rid` int(11) NOT NULL AUTO_INCREMENT,
  `r_name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `longitude` decimal(10,6) DEFAULT NULL,
  `latitude` decimal(10,6) DEFAULT NULL,
  `cover_img` varchar(255) DEFAULT NULL,
  `score` decimal(3,1) DEFAULT 0.0 COMMENT 'ƽ',
  `description` text DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1 COMMENT '1',
  `create_time` datetime DEFAULT current_timestamp(),
  `tags` varchar(255) DEFAULT '',
  PRIMARY KEY (`rid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `recipe` (
  `pid` int(11) NOT NULL AUTO_INCREMENT,
  `rid` int(11) NOT NULL,
  `food_name` varchar(100) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `food_img` varchar(255) DEFAULT NULL,
  `food_desc` text DEFAULT NULL,
  PRIMARY KEY (`pid`),
  KEY `rid` (`rid`),
  CONSTRAINT `recipe_ibfk_1` FOREIGN KEY (`rid`) REFERENCES `restaurant` (`rid`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `review` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` int(11) NOT NULL,
  `rid` int(11) NOT NULL,
  `score` tinyint(4) DEFAULT NULL,
  `privacy_score` tinyint(4) DEFAULT 3,
  `service_score` tinyint(4) DEFAULT 3,
  `portion_score` tinyint(4) DEFAULT 3,
  `atmosphere_score` tinyint(4) DEFAULT 3,
  `value_score` tinyint(4) DEFAULT 3,
  `content` text DEFAULT NULL,
  `is_checkin` tinyint(4) DEFAULT 0 COMMENT '0δ',
  `is_collect` tinyint(4) DEFAULT 0 COMMENT '0δ',
  `audit_status` tinyint(4) DEFAULT 0 COMMENT '0',
  `create_time` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `uid` (`uid`),
  KEY `rid` (`rid`),
  CONSTRAINT `review_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `user` (`uid`) ON DELETE CASCADE,
  CONSTRAINT `review_ibfk_2` FOREIGN KEY (`rid`) REFERENCES `restaurant` (`rid`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `shop_apply` (
  `apply_id` int(11) NOT NULL AUTO_INCREMENT,
  `applicant_name` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `shop_name` varchar(100) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `apply_status` tinyint(4) DEFAULT 0 COMMENT '0',
  `create_time` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`apply_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `restaurant` VALUES (1,'餐饮中心','中餐','北京市海淀区夏日广场附近（坐标定位）',116.320520,39.991860,'uploads/restaurants/restaurant-1.jpg',4.5,'人均60元，标签：中餐',1,'2026-07-22 21:30:34','单人吧台,小份菜'),(2,'婺源小镇江西菜','中餐','北京市海淀区北四环中路附近（坐标定位）',116.351240,39.986410,'uploads/restaurants/restaurant-2.jpg',4.6,'人均60元，标签：中餐',1,'2026-07-22 21:30:34','安静无推销,单人套餐'),(3,'老上海城隍庙小吃','简餐','北京市海淀区北四环中路附近（坐标定位）',116.349880,39.985720,'uploads/restaurants/restaurant-3.jpg',4.7,'人均28元，标签：单人友好候选,中置信度,套餐候选,快餐简餐',1,'2026-07-22 21:30:34','单人吧台,小份菜'),(4,'微薄之盐（Just Kids）','咖啡甜品','北京市海淀区北四环中路附近（坐标定位）',116.347960,39.987150,'uploads/restaurants/restaurant-4.jpg',4.8,'人均35元，标签：单人友好候选,中置信度,适合单人停留,咖啡甜品',1,'2026-07-22 21:30:34','安静无推销,单人套餐'),(5,'厚朴西餐厅','西餐','北京市海淀区成府路附近（坐标定位）',116.338810,39.992180,'uploads/restaurants/restaurant-5.jpg',4.9,'人均65元，标签：单人友好候选,中置信度,套餐候选,西餐',1,'2026-07-22 21:30:34','独立隔间,单人吧台'),(6,'Cafeteria No. 1','咖啡甜品','北京市海淀区成府路附近（坐标定位）',116.336950,39.991470,'uploads/restaurants/restaurant-6.jpg',4.5,'人均35元，标签：单人友好候选,中置信度,适合单人停留,咖啡甜品',1,'2026-07-22 21:30:34','独立隔间,单人吧台'),(7,'老城一锅羊蝎子','中餐','北京市海淀区学院路附近（坐标定位）',116.354220,39.983640,'uploads/restaurants/restaurant-7.jpg',4.6,'人均60元，标签：中餐',1,'2026-07-22 21:30:34','单人吧台,安静无推销'),(8,'米大碗','中餐','北京市海淀区北四环中路附近（坐标定位）',116.345730,39.986820,'uploads/restaurants/restaurant-8.jpg',4.7,'人均60元，标签：中餐',1,'2026-07-22 21:30:34','单人吧台,安静无推销'),(9,'库迪咖啡','咖啡','北京市海淀区校园北路附近（坐标定位）',116.342610,39.996230,'uploads/restaurants/restaurant-9.jpg',4.8,'人均35元，标签：单人友好候选,中置信度,适合单人停留,咖啡甜品',1,'2026-07-22 21:30:34','小份菜,平价单人餐'),(10,'Khan Baba','印度菜','北京市海淀区展春园西路附近（坐标定位）',116.334780,39.989760,'uploads/restaurants/restaurant-10.jpg',4.9,'人均65元，标签：东南亚/国际',1,'2026-07-22 21:30:34','小份菜,平价单人餐'),(11,'麦当劳','西式快餐','北京市海淀区学院路附近（坐标定位）',116.352840,39.982910,'uploads/restaurants/restaurant-11.jpg',4.5,'人均65元，标签：单人友好候选,高置信度,快餐,按份点单,西餐',1,'2026-07-22 21:30:34','独立隔间,单人套餐'),(12,'鸿运老北平','中餐','北京市海淀区展春园西路附近（坐标定位）',116.332920,39.988430,'uploads/restaurants/restaurant-12.jpg',4.6,'人均60元，标签：中餐',1,'2026-07-22 21:30:34','独立隔间,单人套餐'),(13,'肯德基','简餐','北京市海淀区学院路附近（坐标定位）',116.356110,39.984730,'uploads/restaurants/restaurant-13.jpg',4.7,'人均28元，标签：单人友好候选,高置信度,快餐,按份点单,快餐简餐',1,'2026-07-22 21:30:34',''),(14,'麦当劳','西式快餐','北京市海淀区成府路附近（坐标定位）',116.340260,39.990580,'uploads/restaurants/restaurant-14.jpg',4.8,'人均65元，标签：单人友好候选,高置信度,快餐,按份点单,西餐',1,'2026-07-22 21:30:34',''),(15,'兰熊鲜奶','小吃茶饮','北京市海淀区成府路附近（坐标定位）',116.337620,39.993310,'uploads/restaurants/restaurant-15.jpg',4.9,'人均18元，标签：单人友好候选,中置信度,适合单人停留,小吃茶饮',1,'2026-07-22 21:30:34',''),(16,'葫芦娃','中餐','北京市海淀区成府路附近（坐标定位）',116.335410,39.992620,'uploads/restaurants/restaurant-16.jpg',4.5,'人均60元，标签：中餐',1,'2026-07-22 21:30:34',''),(17,'沃歌斯','咖啡','北京市海淀区成府路附近（坐标定位）',116.339570,39.994060,'uploads/restaurants/restaurant-17.jpg',4.6,'人均35元，标签：单人友好候选,中置信度,适合单人停留,咖啡甜品',1,'2026-07-22 21:30:34',''),(18,'巴黎贝甜','咖啡甜品','北京市海淀区成府路',116.341120,39.991960,'uploads/restaurants/restaurant-18.jpg',4.7,'人均35元，标签：单人友好候选,高置信度,单人主食,按份点单,咖啡甜品',1,'2026-07-22 21:30:34',''),(19,'星巴克','咖啡','北京市海淀区成府路附近（坐标定位）',116.343480,39.990910,'uploads/restaurants/restaurant-19.jpg',4.8,'人均35元，标签：单人友好候选,中置信度,适合单人停留,咖啡甜品',1,'2026-07-22 21:30:34',''),(20,'肯德基','简餐','北京市海淀区学院路附近（坐标定位）',116.350930,39.981860,'uploads/restaurants/restaurant-20.jpg',4.9,'人均28元，标签：单人友好候选,高置信度,快餐,按份点单,快餐简餐',1,'2026-07-22 21:30:34',''),(21,'Twosome Coffee','咖啡','北京市海淀区成府路附近（坐标定位）',116.336220,39.995120,'uploads/restaurants/restaurant-21.jpg',4.5,'人均35元，标签：单人友好候选,中置信度,适合单人停留,咖啡甜品',1,'2026-07-22 21:30:34',''),(22,'嘉和一品粥','中餐','北京市海淀区成府路附近（坐标定位）',116.344930,39.992730,'uploads/restaurants/restaurant-22.jpg',4.6,'人均60元，标签：中餐',1,'2026-07-22 21:30:34',''),(23,'火齐潮汕砂锅粥','中餐','北京市海淀区五道口北巷附近（坐标定位）',116.338170,39.987310,'uploads/restaurants/restaurant-23.jpg',4.7,'人均60元，标签：中餐',1,'2026-07-22 21:30:34',''),(24,'BRBR叙利亚餐厅','中餐','北京市海淀区财经东路附近（坐标定位）',116.348540,39.988920,'uploads/restaurants/restaurant-24.jpg',4.8,'人均60元，标签：中餐',1,'2026-07-22 21:30:34','');

INSERT INTO `recipe` VALUES (1,1,'农家小炒肉',32.00,'uploads/recipes/recipe-1.jpg','肥瘦相间，香辣入味'),(2,1,'番茄炒蛋',22.00,'uploads/recipes/recipe-2.jpg','家常经典，酸甜适口'),(3,1,'清炒时蔬',18.00,'uploads/recipes/recipe-3.jpg','当日新鲜青菜'),(4,2,'江西粉蒸肉',38.00,'uploads/recipes/recipe-4.jpg','米粉裹肉，软糯不腻'),(5,2,'瓦罐排骨汤',26.00,'uploads/recipes/recipe-5.jpg','慢炖瓦罐，鲜香浓郁'),(6,3,'鲜肉小笼包',18.00,'uploads/recipes/recipe-6.jpg','皮薄多汁，鲜香味美'),(7,3,'葱油拌面',16.00,'uploads/recipes/recipe-7.jpg','上海经典拌面'),(8,4,'拿铁咖啡',28.00,'uploads/recipes/recipe-8.jpg','醇厚牛奶搭配浓缩咖啡'),(9,4,'芝士巴斯克',32.00,'uploads/recipes/recipe-9.jpg','绵密芝士蛋糕'),(10,5,'西冷牛排',68.00,'uploads/recipes/recipe-10.jpg','外焦里嫩，搭配黑椒汁'),(11,5,'蔬菜沙拉',36.00,'uploads/recipes/recipe-11.jpg','新鲜生菜配油醋汁'),(12,5,'意式肉酱面',42.00,'uploads/recipes/recipe-12.jpg','番茄肉酱浓郁'),(13,6,'美式咖啡',24.00,'uploads/recipes/recipe-13.jpg','清爽无糖黑咖啡'),(14,6,'提拉米苏',34.00,'uploads/recipes/recipe-14.jpg','经典意式甜品'),(15,7,'羊蝎子大锅',128.00,'uploads/recipes/recipe-15.jpg','招牌羊蝎子火锅'),(16,7,'冻豆腐',12.00,'uploads/recipes/recipe-16.jpg','火锅配菜'),(17,8,'鱼香肉丝',30.00,'uploads/recipes/recipe-17.jpg','酸甜微辣，下饭神器'),(18,8,'水煮肉片',36.00,'uploads/recipes/recipe-18.jpg','麻辣鲜香'),(19,9,'生椰拿铁',22.00,'uploads/recipes/recipe-19.jpg','椰香浓郁'),(20,9,'陨石拿铁',24.00,'uploads/recipes/recipe-20.jpg','黑糖风味拿铁'),(21,10,'咖喱鸡肉',52.00,'uploads/recipes/recipe-21.jpg','正宗印度黄咖喱'),(22,10,'印度薄饼',18.00,'uploads/recipes/recipe-22.jpg','蘸咖喱绝佳搭配'),(23,11,'巨无霸汉堡',36.00,'uploads/recipes/recipe-23.jpg','双层牛肉汉堡'),(24,11,'麦辣鸡翅',22.00,'uploads/recipes/recipe-24.jpg','香辣炸鸡翅'),(25,12,'京酱肉丝',34.00,'uploads/recipes/recipe-25.jpg','北平传统名菜'),(26,12,'炸酱面',28.00,'uploads/recipes/recipe-26.jpg','老北京炸酱面'),(27,13,'香辣鸡腿堡',26.00,'uploads/recipes/recipe-27.jpg','招牌鸡腿汉堡'),(28,13,'薯条中份',16.00,'uploads/recipes/recipe-28.jpg','金黄酥脆薯条'),(29,14,'麦香鱼',32.00,'uploads/recipes/recipe-29.jpg','深海鱼排汉堡'),(30,14,'草莓奶昔',18.00,'uploads/recipes/recipe-30.jpg','香甜奶昔'),(31,15,'鲜奶酸奶',16.00,'uploads/recipes/recipe-31.jpg','手工鲜酸奶'),(32,15,'芋泥鲜奶',20.00,'uploads/recipes/recipe-32.jpg','厚芋泥搭配鲜奶'),(33,16,'麻辣香锅',58.00,'uploads/recipes/recipe-33.jpg','自选荤素麻辣香锅'),(34,16,'酸梅汤',10.00,'uploads/recipes/recipe-34.jpg','解辣饮品'),(35,17,'牛油果鸡胸沙拉',38.00,'uploads/recipes/recipe-35.jpg','轻食健身沙拉'),(36,17,'燕麦拿铁',30.00,'uploads/recipes/recipe-36.jpg','燕麦奶咖啡'),(37,18,'奶油牛角包',16.00,'uploads/recipes/recipe-37.jpg','松软起酥面包'),(38,18,'水果千层',36.00,'uploads/recipes/recipe-38.jpg','新鲜水果千层蛋糕'),(39,19,'焦糖玛奇朵',36.00,'uploads/recipes/recipe-39.jpg','焦糖风味咖啡'),(40,19,'蓝莓麦芬',22.00,'uploads/recipes/recipe-40.jpg','松软蓝莓蛋糕'),(41,20,'奥尔良烤翅',24.00,'uploads/recipes/recipe-41.jpg','甜香烤鸡翅'),(42,20,'土豆泥',12.00,'uploads/recipes/recipe-42.jpg','奶香土豆泥'),(43,21,'榛果拿铁',34.00,'uploads/recipes/recipe-43.jpg','榛果香气拿铁'),(44,21,'巧克力熔岩',32.00,'uploads/recipes/recipe-44.jpg','流心巧克力甜品'),(45,22,'皮蛋瘦肉粥',18.00,'uploads/recipes/recipe-45.jpg','咸香暖胃粥品'),(46,22,'韭菜盒子',12.00,'uploads/recipes/recipe-46.jpg','酥脆韭菜馅饼'),(47,23,'虾蟹砂锅粥',62.00,'uploads/recipes/recipe-47.jpg','鲜虾蟹熬制粥底'),(48,23,'潮汕蒸凤爪',28.00,'uploads/recipes/recipe-48.jpg','早茶经典凤爪'),(49,24,'烤肉拼盘',78.00,'uploads/recipes/recipe-49.jpg','中东风味烤肉'),(50,24,'鹰嘴豆泥',26.00,'uploads/recipes/recipe-50.jpg','特色前菜蘸酱');
