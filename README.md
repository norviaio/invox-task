# invox-task (AI Analysis Logger)

指定された画像ファイルのパス（`image_path`）を AI 分析 API に送信し、
レスポンスを DB に保存する REST API を Laravel で実装しました。  
実際の AI API は存在しないため、課題仕様に基づいた **Mock API** を同一アプリ内に実装しています。

---

# 技術スタック

- PHP 8.5.3
- Laravel 12.53.0
- MySQL 9.6.0

---

# Architecture

```
Client
 ↓
POST /api/analysis
 ↓
AnalysisController
 ↓
AiAnalysisService
 ↓
Mock AI API
 ↓
MySQL ai_analysis_log
```

- AI API URL は `.env` の `AI_API_URL` で差し替え可能
- デフォルトでは Mock API を使用
- 外部API通信処理は Service 層に分離し Controller の責務を最小化
- 成功・失敗に関わらずログを DB に保存する設計

---

# API仕様

## POST /api/analysis

AI分析APIへリクエストを送り、結果をDBに保存します。

### Request

```json
{
    "image_path": "/image/test.jpg"
}
```

### Response (success)

```json
{
    "saved": true,
    "log_id": 1,
    "ai_response": {
        "success": true,
        "message": "success",
        "estimated_data": {
            "class": 3,
            "confidence": 0.8683
        }
    }
}
```

### Response (failure)

```json
{
    "saved": true,
    "log_id": 2,
    "ai_response": {
        "success": false,
        "message": "Error:E50012",
        "estimated_data": {}
    }
}
```

## POST /api/mock-ai

課題仕様の AI API を模した Mock API。
• image_path に fail が含まれる場合は failure を返す
• それ以外は success を返す

---

## Design

- 外部AI APIは存在しないため、Mock APIを実装
- 外部API呼び出し処理はService層に分離
- Controllerはリクエスト処理のみを担当
- 成功・失敗に関わらずログをDBに保存
- request_timestamp / response_timestampを記録

### Database

Table: ai_analysis_log

| column | type | description |
|------|------|-------------|
| id | bigint | primary key |
| image_path | string | request image path |
| class | int | AI classification result |
| confidence | float | AI confidence score |
| success | boolean | API result |
| message | string | API message |
| request_timestamp | datetime | API request time |
| response_timestamp | datetime | API response time |

### 開発時間

実装時間: 約 8 時間

---

## Setup (Local)

### 1. Install

```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Database設定

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_logger
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. AI API設定

```
AI_API_URL=http://127.0.0.1:8001/api/mock-ai
AI_API_TIMEOUT=5
```

### 4. Migration

```bash
php artisan migrate
```

### 5. サーバー起動

本体API

```bash
php artisan serve
```

Mock API

```bash
php artisan serve --port=8001
```

---

## 動作確認

### Mock API

```bash
curl -X POST http://127.0.0.1:8001/api/mock-ai \
  -H "Content-Type: application/json" \
  -d '{"image_path":"/image/test.jpg"}'
```

### Analysis API (success)

```bash
curl -X POST http://127.0.0.1:8000/api/analysis \
  -H "Content-Type: application/json" \
  -d '{"image_path":"/image/test.jpg"}'
```

### Analysis API (failure)

```bash
curl -X POST http://127.0.0.1:8000/api/analysis \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{}'
```

```bash
curl -X POST http://127.0.0.1:8000/api/analysis \
  -H "Content-Type: application/json" \
  -d '{"image_path":"/image/fail/test.jpg"}'
```

### DB確認

```bash
mysql -u root -p

USE ai_logger;

SELECT * FROM ai_analysis_log ORDER BY id DESC;
```

---

## 開発時に使用した主なコマンド

### Laravelプロジェクト作成

```bash
composer create-project laravel/laravel invox-task
```

### Controller作成

```bash
php artisan make:controller AnalysisController
php artisan make:controller MockAiController
```

### Request作成

```bash
php artisan make:request AnalyzeRequest
```

### Migration作成

```bash
php artisan make:migration create_ai_analysis_log_table
```

### Migration実行

```bash
php artisan migrate
```

### 開発サーバー起動

本アプリでは **本体API (8000)** と **Mock AI API (8001)** の2つのサーバーを使用します。  
そのため、以下のコマンドで **それぞれ起動してください。**

#### API Server（本体API）

```bash
php artisan serve
```

#### Mock AI API

```bash
php artisan serve --port=8001
```

