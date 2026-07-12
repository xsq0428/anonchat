#!/bin/bash
set -e

echo "=== 匿名聊天室 - 启动脚本 ==="

# 确保 MySQL 运行
if ! pgrep -x mysqld > /dev/null 2>&1; then
  echo "[1/4] 启动 MySQL..."
  mysqld_safe --skip-grant-tables &>/dev/null &
  sleep 2
else
  echo "[1/4] MySQL 已在运行"
fi

# 导入数据库（幂等）
echo "[2/4] 初始化数据库..."
mysql -u root anon_chat < database/schema.sql 2>/dev/null
echo "  数据库就绪"

# 启动 PHP 后端
echo "[3/4] 启动 PHP 后端 (端口 8000)..."
if pgrep -f "php -S 0.0.0.0:8000" > /dev/null 2>&1; then
  echo "  PHP 后端已在运行"
else
  php -S 0.0.0.0:8000 backend/router.php &>/dev/null &
  sleep 1
  echo "  PHP 后端已启动"
fi

# 启动前端
echo "[4/4] 启动 Vue 前端 (端口 5173)..."
cd frontend
npx vite --host 0.0.0.0 --port 5173
