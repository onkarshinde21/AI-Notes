# AI Notes API

## Overview

AI Notes API is a Laravel-based RESTful API that allows users to create, manage, summarize, and semantically search notes using Artificial Intelligence techniques.

The project implements:

* CRUD Operations for Notes
* Pagination
* Request Validation
* AI-Powered Semantic Search using Embeddings
* AI Summary Generation
* Gemini API Integration
* SQLite/MySQL Database Support

---

## Tech Stack

### Backend

* Laravel 12
* PHP 8.2+

### Database

* MySQL / SQLite

### AI Services

* Google Gemini API
* Gemini Embeddings

---

## Database Schema

### notes

| Column     | Type         |
| ---------- | ------------ |
| id         | bigint       |
| title      | varchar(255) |
| content    | longText     |
| summary    | longText     |
| embedding  | longText     |
| created_at | timestamp    |
| updated_at | timestamp    |

---

## Installation

### Clone Repository

```bash
git clone <repository-url>
cd ai-notes-app
```

### Install Dependencies

```bash
composer install
```

### Configure Environment

```bash
cp .env.example .env
```

Update database and Gemini API settings:

```env
DB_CONNECTION=mysql

GEMINI_API_KEY=YOUR_API_KEY
```

### Generate Application Key

```bash
php artisan key:generate
```

### Run Migrations

```bash
php artisan migrate
```

### Start Server

```bash
php artisan serve
```

---

## API Endpoints

### Create Note

POST /api/notes

Request:

```json
{
    "title": "Artificial Intelligence",
    "content": "AI helps computers understand human language."
}
```

Response:

```json
{
    "success": true,
    "message": "Note created successfully"
}
```

---

### Get All Notes

GET /api/notes

Supports pagination.

---

### Get Single Note

GET /api/notes/{id}

Example:

```http
GET /api/notes/1
```

---

### Update Note

PUT /api/notes/{id}

Request:

```json
{
    "title": "Updated Title",
    "content": "Updated Content"
}
```

---

### Delete Note

DELETE /api/notes/{id}

---

## AI Summary

Generate a concise summary of a note.

Endpoint:

```http
GET /api/notes/{id}/summary
```

Response:

```json
{
    "success": true,
    "summary": "Artificial Intelligence helps computers understand language and make decisions."
}
```

If Gemini quota is unavailable, a fallback summarization mechanism is used.

---

## AI Semantic Search

Search notes based on meaning rather than exact keyword matching.

Endpoint:

```http
GET /api/notes/search?q=artificial intelligence
```

Example Response:

```json
{
    "success": true,
    "query": "artificial intelligence",
    "results": [
        {
            "id": 3,
            "title": "Artificial Intelligence",
            "score": 0.7425
        }
    ]
}
```

---

## How Semantic Search Works

1. Note content is converted into embeddings using Gemini Embedding API.
2. Embeddings are stored in the database.
3. Search queries are converted into embeddings.
4. Cosine Similarity is calculated between query embeddings and stored note embeddings.
5. Notes are ranked by similarity score.

This enables searching by meaning instead of exact keywords.

---

## Features Implemented

### Core Features

* Create Note
* Read Note
* Update Note
* Delete Note

### AI Features

* AI Embeddings
* Semantic Search
* AI Summary Generation

### Additional Features

* Pagination
* Validation
* Error Handling
* JSON API Responses

---

## Future Enhancements

* Authentication using Laravel Sanctum
* User-specific notes
* Vector database integration
* AI-powered note categorization
* Frontend dashboard using React or Vue
* Real-time search suggestions

---

## Author

Onkar Shinde

Software Developer

Built as part of the AI Notes API Assignment.
