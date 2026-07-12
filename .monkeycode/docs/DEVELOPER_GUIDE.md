# 开发指南

## 环境要求

| 工具 | 最低版本 | 说明 |
|------|---------|------|
| PHP | 8.0+ | 需要 pdo_mysql、gd/mbstring 扩展 |
| MySQL | 5.6+ | 字符集 utf8mb4 |
| Node.js | 18+ | 用于前端开发和构建 |
| npm | 9+ | 包管理器 |

## 快速开始

### 1. 初始化数据库

```bash
# 登录 MySQL 并创建数据库
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS anon_chat DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 导入表结构
mysql -u root -p anon_chat < database/schema.sql
```

### 2. 配置后端

```bash
# 复制配置文件
cp backend/config/database.example.php backend/config/database.php

# 编辑数据库连接信息
# 修改 backend/config/database.php 中的 host/user/password/dbname
```

### 3. 安装前端依赖

```bash
cd frontend
npm install
```

### 4. 启动开发服务

```bash
# 在项目根目录执行（同时启动前后端）
bash start.sh
```

- 前端: `http://localhost:5173` (Vite 开发服务器)
- 后端: `http://localhost:8000` (PHP 内置服务器)
- Vite 已配置反向代理，前端 `/api` 请求自动转发到后端

## 项目结构说明

### 前端 (frontend/)

| 目录/文件 | 说明 |
|-----------|------|
| `src/api/index.js` | 封装所有后端 API 调用，统一错误处理 |
| `src/components/` | 可复用的 Vue 组件 |
| `src/views/` | 页面级组件，对应路由 |
| `src/router/index.js` | Vue Router 路由配置 |
| `src/utils/poll.js` | 短轮询工具，封装 setInterval 逻辑 |
| `vite.config.js` | Vite 配置，含反向代理设置 |

### 后端 (backend/)

| 目录/文件 | 说明 |
|-----------|------|
| `router.php` | 请求路由入口，解析 URL 分发到对应 handler |
| `api/*.php` | 各业务模块的 API 处理逻辑 |
| `models/*.php` | 数据模型类，封装数据库操作 |
| `config/database.php` | 数据库连接配置 |
| `middleware/cors.php` | CORS 跨域中间件 |
| `uploads/` | 上传图片存储目录（按日期分目录） |

## 开发规范

### 命名规范

- PHP 类名: PascalCase（如 `RoomModel`、`MessageHandler`）
- PHP 方法名: camelCase（如 `getRoomList`、`sendMessage`）
- Vue 组件: PascalCase（如 `ChatArea.vue`、`RoomList.vue`）
- JavaScript 变量/函数: camelCase（如 `fetchMessages`）
- 数据库表名: 小写蛇形命名（如 `rooms`、`bot_keywords`）
- 数据库字段名: 小写蛇形命名（如 `is_public`、`created_at`）

### 代码风格

- 前端使用 ESLint + Prettier，遵循 Vue 官方风格指南
- PHP 遵循 PSR-12 编码规范
- 所有 API 响应统一使用 `{"code": int, "message": string, "data": any}` 结构
- SQL 使用参数化查询（PDO Prepared Statements），禁止字符串拼接

### Git 提交规范

遵循 Conventional Commits:

```
feat: 添加消息回复功能
fix: 修复移动端消息气泡溢出
chore: 更新依赖版本
docs: 更新接口文档
```

## 常见任务

### 添加新的 API 端点

1. 在 `backend/api/` 下创建新文件（如 `reactions.php`）
2. 实现请求处理逻辑，返回统一 JSON 响应
3. 在 `backend/router.php` 中注册路由映射
4. 在前端 `src/api/index.js` 中添加对应的请求函数
5. 更新 `当前工作区` 内的 `/docs/INTERFACES.md` 接口文档

### 修改数据库结构

1. 编辑 `database/schema.sql` 添加新表或字段的建表语句
2. 编写对应的迁移 SQL（ALTER TABLE 等）
3. 更新 `backend/models/` 中相关的数据模型类

### 前端新页面开发

1. 在 `src/views/` 下创建新 Vue 组件文件
2. 在 `src/router/index.js` 中注册路由
3. 如需新的 API 调用，在 `src/api/index.js` 中封装

## 构建与部署

### 开发环境

```bash
bash start.sh
```

### 生产构建

```bash
# 构建前端
cd frontend && npm run build

# 前端静态文件输出到 frontend/dist/
# 部署时使用 Nginx/Apache 指向此目录
# PHP 后端部署到支持 PHP 8.0+ 的 Web 服务器
```

## 注意事项

1. `uploads/` 目录需要 Web 服务器写入权限
2. 图片上传限制 5MB，类型限制 jpg/png/gif/webp
3. 短轮询间隔建议 2 秒，避免服务器压力过大
4. 消息表 `messages` 数据量会持续增长，建议定期归档旧数据
5. 私密房间的邀请码在创建时自动生成，不可修改
