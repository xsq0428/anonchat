# 接口定义

## 基础约定

- 基础路径: `/api`
- 请求格式: `application/json` (除文件上传)
- 响应格式: `application/json`
- 响应结构:

```json
{
  "code": 0,
  "message": "ok",
  "data": {}
}
```

| code | 含义 |
|------|------|
| 0 | 成功 |
| 400 | 请求参数错误 |
| 404 | 资源不存在 |
| 500 | 服务器内部错误 |

## 1. 房间接口

### 1.1 创建房间

```
POST /api/rooms
```

**请求体**:

| 字段 | 类型 | 必填 | 说明 |
|------|------|------|------|
| name | string | 是 | 房间名称，1-50 字符 |
| is_public | int | 否 | 0=私密(默认) 1=公开 |

**响应**:

```json
{
  "code": 0,
  "data": {
    "id": 1,
    "name": "闲聊大厅",
    "code": "A3xK9m",
    "is_public": 1,
    "created_at": "2026-07-12 10:00:00"
  }
}
```

### 1.2 获取房间列表

```
GET /api/rooms
```

**查询参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| page | int | 否 | 页码，默认 1 |
| per_page | int | 否 | 每页条数，默认 20 |

**响应**:

```json
{
  "code": 0,
  "data": {
    "list": [],
    "total": 0,
    "page": 1,
    "per_page": 20
  }
}
```

### 1.3 通过邀请码加入房间

```
POST /api/rooms/join
```

**请求体**:

| 字段 | 类型 | 必填 | 说明 |
|------|------|------|------|
| code | string | 是 | 6 位邀请码 |

**响应**:

```json
{
  "code": 0,
  "data": {
    "id": 1,
    "name": "秘密基地",
    "is_public": 0
  }
}
```

### 1.4 获取房间信息

```
GET /api/rooms/:id
```

**响应**:

```json
{
  "code": 0,
  "data": {
    "id": 1,
    "name": "闲聊大厅",
    "code": "A3xK9m",
    "is_public": 1,
    "member_count": 12,
    "created_at": "2026-07-12 10:00:00"
  }
}
```

## 2. 消息接口

### 2.1 发送消息

```
POST /api/rooms/:id/messages
```

**请求体**:

| 字段 | 类型 | 必填 | 说明 |
|------|------|------|------|
| nickname | string | 是 | 发送者昵称，1-20 字符 |
| content | string | 否 | 文字内容（type=0 时必填） |
| type | int | 是 | 0=文字 1=图片 |
| reply_to | int | 否 | 回复的消息 ID |

**响应**:

```json
{
  "code": 0,
  "data": {
    "id": 42,
    "nickname": "小明",
    "content": "大家好！",
    "type": 0,
    "reply_to": null,
    "created_at": "2026-07-12 10:05:30"
  }
}
```

### 2.2 获取消息列表

```
GET /api/rooms/:id/messages
```

**查询参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| after_id | int | 否 | 获取此 ID 之后的消息（用于轮询） |
| before_id | int | 否 | 获取此 ID 之前的消息（用于加载历史） |
| limit | int | 否 | 每次获取条数，默认 50，最大 100 |

**响应**:

```json
{
  "code": 0,
  "data": {
    "list": [
      {
        "id": 42,
        "nickname": "小明",
        "content": "大家好！",
        "image_url": null,
        "type": 0,
        "reply_to": null,
        "filtered": 0,
        "created_at": "2026-07-12 10:05:30"
      }
    ],
    "has_more": false
  }
}
```

## 3. 文件上传接口

### 3.1 上传图片

```
POST /api/upload
Content-Type: multipart/form-data
```

**表单字段**:

| 字段 | 类型 | 必填 | 说明 |
|------|------|------|------|
| file | file | 是 | 图片文件，支持 jpg/png/gif/webp，最大 5MB |
| room_id | int | 是 | 所属房间 ID |
| nickname | string | 是 | 发送者昵称 |

**响应**:

```json
{
  "code": 0,
  "data": {
    "message_id": 43,
    "image_url": "/uploads/20260712/abc123.jpg",
    "created_at": "2026-07-12 10:06:00"
  }
}
```

## 4. 机器人接口

### 4.1 添加机器人

```
POST /api/rooms/:id/bot
```

**请求体**:

| 字段 | 类型 | 必填 | 说明 |
|------|------|------|------|
| name | string | 是 | 机器人名称，1-20 字符 |
| keywords | array | 是 | 敏感词列表，如 `["广告","诈骗"]` |

**响应**:

```json
{
  "code": 0,
  "data": {
    "id": 1,
    "name": "内容审核官",
    "keywords": ["广告", "诈骗"],
    "created_at": "2026-07-12 10:10:00"
  }
}
```

### 4.2 更新机器人配置

```
PUT /api/rooms/:id/bot/:bot_id
```

**请求体**: 同创建，字段均可选

### 4.3 删除机器人

```
DELETE /api/rooms/:id/bot/:bot_id
```

### 4.4 获取房间机器人列表

```
GET /api/rooms/:id/bot
```

**响应**:

```json
{
  "code": 0,
  "data": [
    {
      "id": 1,
      "name": "内容审核官",
      "keywords": ["广告", "诈骗"],
      "created_at": "2026-07-12 10:10:00"
    }
  ]
}
```

## 5. 轮询端点

### 5.1 拉取新消息

```
GET /api/rooms/:id/messages?after_id=:last_message_id&limit=50
```

这是消息接口的特化用法，前端以固定间隔（建议 2 秒）调用，传入当前已拉取到的最后一条消息 ID，获取增量新消息。

## 错误响应示例

```json
{
  "code": 400,
  "message": "房间名称不能为空",
  "data": null
}
```

```json
{
  "code": 404,
  "message": "房间不存在",
  "data": null
}
```
