# 架构设计

## 系统概述

系统采用前后端分离架构。前端为 Vue 3 SPA 应用，通过 Vite 开发服务器运行；后端为 PHP RESTful API，提供所有业务逻辑和数据存取。前端通过 Vite 反向代理将 `/api` 请求转发到 PHP 后端，解决跨域问题同时适配线上单端口部署。

```mermaid
graph TD
    A["浏览器 (Vue SPA)"] -->|"/api/*"| B["Vite Dev Server (端口 5173)"]
    B -->|"proxy /api"| C["PHP Built-in Server (端口 8000)"]
    C --> D["MySQL 5.6+"]
    A -->|"短轮询 /api/poll"| B
    C -->|"文件读写"| E["本地存储 uploads/"]
```

## 技术栈

| 层 | 技术 | 版本 |
|----|------|------|
| 前端框架 | Vue 3 + Composition API | 3.x |
| 构建工具 | Vite | 5.x |
| HTTP 客户端 | Fetch API (原生) | - |
| 后端语言 | PHP | 8.0+ |
| 数据库 | MySQL | 5.6+ |
| 图片处理 | GD/Imagick (PHP 扩展) | - |
| 实时通信 | 短轮询 | - |

## 项目结构

```
/workspace/
├── frontend/                  # Vue 3 前端项目
│   ├── public/
│   ├── src/
│   │   ├── api/               # API 请求封装
│   │   │   └── index.js
│   │   ├── components/        # 可复用组件
│   │   │   ├── ChatArea.vue   # 聊天区域
│   │   │   ├── MessageBubble.vue  # 消息气泡
│   │   │   ├── RoomList.vue   # 房间列表
│   │   │   ├── RoomCreate.vue # 创建房间表单
│   │   │   ├── EmojiPicker.vue    # 表情选择器
│   │   │   └── ImageUpload.vue    # 图片上传
│   │   ├── views/             # 页面视图
│   │   │   ├── HomeView.vue   # 首页 (房间列表)
│   │   │   └── RoomView.vue   # 聊天室页面
│   │   ├── router/            # 路由配置
│   │   │   └── index.js
│   │   ├── utils/             # 工具函数
│   │   │   └── poll.js        # 轮询工具
│   │   ├── App.vue
│   │   └── main.js
│   ├── index.html
│   ├── vite.config.js
│   └── package.json
├── backend/                   # PHP 后端
│   ├── api/                   # API 端点
│   │   ├── rooms.php
│   │   ├── messages.php
│   │   ├── upload.php
│   │   └── bot.php
│   ├── models/                # 数据模型
│   │   ├── Room.php
│   │   ├── Message.php
│   │   └── Bot.php
│   ├── config/
│   │   └── database.php       # 数据库连接配置
│   ├── middleware/
│   │   └── cors.php           # CORS 中间件
│   ├── uploads/               # 上传文件目录
│   └── router.php             # 路由入口
├── database/
│   └── schema.sql             # 数据库初始化脚本
└── start.sh                   # 一键启动脚本
```

## 核心模块

### 前端模块

| 模块 | 职责 |
|------|------|
| RoomList | 展示公开房间列表，提供创建/加入入口 |
| ChatArea | 消息展示区域，滚动加载历史消息 |
| MessageBubble | 单条消息渲染（文字/图片/表情） |
| EmojiPicker | 内置表情选择面板 |
| ImageUpload | 图片选择、预览、上传 |
| Poll Service | 短轮询定时器，拉取新消息 |

### 后端模块

| 模块 | 职责 |
|------|------|
| rooms.php | 房间 CRUD、列表、加入/退出 |
| messages.php | 消息发送、历史查询、轮询拉取 |
| upload.php | 图片上传、类型校验、存储 |
| bot.php | 机器人创建、配置、敏感词匹配 |

## 关键流程

### 消息发送与接收

```mermaid
sequenceDiagram
    participant U as 用户 A
    participant F as Vue 前端
    participant B as PHP 后端
    participant D as MySQL
    U->>F: 输入消息并发送
    F->>B: POST /api/rooms/:id/messages
    B->>B: 机器人敏感词检测
    B->>D: INSERT 消息记录
    B-->>F: 返回成功
    F->>F: 更新本地消息列表
    Note over F,B: 轮询每 2 秒执行
    F->>B: GET /api/rooms/:id/messages?after_id=N
    B->>D: SELECT 新消息
    B-->>F: 返回新消息列表
    F->>F: 追加新消息到界面
```

### 机器人敏感词过滤

```mermaid
sequenceDiagram
    participant U as 用户
    participant B as PHP 后端
    participant Bot as 机器人模块
    participant D as MySQL
    U->>B: 发送消息
    B->>D: 查询房间机器人及敏感词列表
    D-->>B: 返回机器人配置
    B->>Bot: 逐条匹配敏感词
    alt 命中敏感词
        Bot-->>B: 返回命中词
        B->>D: 标记消息为已过滤
        B-->>U: 返回提示（消息含敏感内容）
    else 未命中
        Bot-->>B: 通过
        B->>D: 正常存储消息
        B-->>U: 返回成功
    end
```

## 数据库设计

```mermaid
erDiagram
    rooms {
        int id PK "自增主键"
        varchar name "房间名称"
        varchar code "6 位唯一邀请码"
        tinyint is_public "0=私密 1=公开"
        varchar creator_session "创建者 Session"
        datetime created_at "创建时间"
    }
    messages {
        bigint id PK "自增主键"
        int room_id FK "所属房间"
        varchar nickname "发送者昵称"
        varchar session_id "发送者 Session"
        text content "文字内容"
        varchar image_url "图片路径"
        tinyint type "0=文字 1=图片 2=系统消息"
        tinyint filtered "0=正常 1=被过滤"
        bigint reply_to "回复消息 ID"
        datetime created_at "发送时间"
    }
    bots {
        int id PK "自增主键"
        int room_id FK "所属房间"
        varchar name "机器人名称"
        text keywords "敏感词列表 JSON"
        datetime created_at "创建时间"
    }

    rooms ||--o{ messages : contains
    rooms ||--o{ bots : has
```

## 设计决策

1. **短轮询替代 WebSocket**: PHP 原生不支持 WebSocket，引入 Swoole/Ratchet 增加运维复杂度，短轮询对中小规模聊天室足够使用
2. **Session 标识用户**: 匿名场景不引入注册登录体系，通过 PHP Session 加自定义昵称标识用户，简单可靠
3. **图片本地存储**: 避免引入云存储依赖，图片以日期分目录存储，路径存入数据库
4. **邀请码机制**: 私密房间通过 6 位字母数字邀请码分享，创建房间时自动生成唯一码
