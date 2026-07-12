# anonchat - 匿名聊天室

无需注册、即开即聊的多房间匿名聊天室。支持文字、图片、表情消息，房主可配置机器人进行敏感词自动过滤（禁言/撤回/禁止发送），适配手机端和桌面端。

## 功能

- 多房间模式（公开/私密），6 位邀请码加入私密房间
- 文字 + 表情 + 图片消息
- 匿名身份，自定昵称（无需注册）
- 机器人敏感词过滤（三种处理方式）
- 消息持久化存储 + 历史消息加载
- 短轮询 2s 实时消息更新
- 响应式布局，手机端与桌面端均无横向溢出

## 技术栈

| 层 | 技术 |
|----|------|
| 前端 | Vue 3 + Vite + Vue Router |
| 后端 | PHP 8.0+ |
| 数据库 | MySQL 5.6+ / MariaDB 10+ |
| 通信 | 短轮询 |

## 快速开始

```bash
# 1. 创建数据库
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS anon_chat DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. 导入表结构
mysql -u root -p anon_chat < database/schema.sql

# 3. 启动服务
bash start.sh
```

- 前端: `http://localhost:5173`
- 后端: `http://localhost:8000`

前端 Vite 开发服务器已配置 `/api` 和 `/uploads` 反向代理到 PHP 后端。

## 项目结构

```
anonchat/
├── database/schema.sql        # 数据库表结构
├── backend/                   # PHP 后端
│   ├── router.php            # 路由入口
│   ├── config/database.php   # 数据库连接
│   ├── models/               # Room / Message / Bot
│   └── api/                  # rooms / messages / upload / bot
├── frontend/                  # Vue 3 前端
│   ├── src/views/            # HomeView / RoomView
│   ├── src/components/       # ChatArea / MessageBubble / EmojiPicker / ...
│   ├── src/api/index.js      # API 封装
│   └── src/utils/poll.js     # 短轮询工具
├── start.sh                   # 一键启动
└── .monkeycode/docs/         # 项目文档
```

## 截图

...

## License

MIT
