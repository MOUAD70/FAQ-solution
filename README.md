# Local Intent-Based FAQ Chatbot

A rule-based chatbot built with **Laravel 12** that matches user messages against stored intents and returns appropriate responses. Intents and patterns are managed via the database, making it easy to extend without changing code.

---

## Requirements

- PHP >= 8.2
- Composer
- Node.js & npm
- SQLite (default) or any supported database

---

## Setup

### 1. Clone the repository

```bash
git clone https://github.com/MOUAD70/FAQ-solution.git
cd FAQ-solution-main
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

> Edit `.env` if you want to use a different database (MySQL, PostgreSQL). By default, **SQLite** is used — no additional setup needed.

### 4. Run migrations

```bash
php artisan migrate
```

## Running the App

Start all services (Laravel server, queue worker, Vite, and log watcher) with a single command:

```bash
php artisan serve
```

The app will be available at: **http://localhost:8000**

---

## API

### `POST /api/rule-chat`

Send a message to the chatbot.

**Request body:**
```json
{
  "message": "your question here"
}
```

**Response:**
```json
{
  "reply": "The matched answer",
  "intent": "intent_name",
  "method": "rule_based"
}
```

