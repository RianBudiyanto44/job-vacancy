# DICODING JOBS – BACKEND MASTER PLAN  
## Laravel REST API – Vacancy Management System

Dokumen ini adalah referensi teknis utama untuk AI Agent dalam membangun backend REST API menggunakan Laravel untuk sistem Dicoding Jobs.

---

# 1. Project Overview

Dicoding Jobs adalah bagian dari ekosistem Dicoding untuk membantu developer menemukan peluang kerja.

Backend ini bertanggung jawab untuk:

- Menyediakan RESTful API untuk vacancy
- Menyimpan dan mengelola data job
- Mendukung fitur search berdasarkan title
- Menyediakan testing (unit & integration)

Tech Stack:
- Laravel
- PHP
- MySQL
- PHPUnit

---

# 2. Functional Requirements

## Mandatory Features

### 1. Create Vacancy
Store job vacancy ke database.

### 2. List Vacancies
Return seluruh vacancy.

### 3. Detail Vacancy
Return detail vacancy berdasarkan ID.

---

## Optional Features

### 4. Update Vacancy
Update data vacancy.

### 5. Delete Vacancy
Delete vacancy.

---

# 3. API Design (RESTful Standard)
Base URL: `/api/v1`

---

## 3.1 Create Vacancy
POST `/api/v1/vacancies`
Request Body:
```json
{
  "title": "Frontend Developer",
  "company_name": "Dicoding",
  "location": "Bandung",
  "employment_type": "Full-time",
  "salary_range": "8-12 juta",
  "description": "We are looking for..."
}
```

## 3.2 List Vacancies
GET `/api/v1/vacancies`
Optional Query: `?search=frontend`
Response:
```json
{
  "data": [...]
}
```

## 3.3 Detail Vacancy
GET `/api/v1/vacancies/{id}`
Response:
```json
{
  "data": {...}
}
```

## 3.4 Update Vacancy (Optional)
PUT `/api/v1/vacancies/{id}`

## 3.5 Delete Vacancy (Optional)
DELETE `/api/v1/vacancies/{id}`

# 4. Database Schema
Table: vacancies
| Field           | Type        |
| --------------- | ----------- |
| id              | bigint (PK) |
| title           | string      |
| company_name    | string      |
| location        | string      |
| employment_type | string      |
| salary_range    | string      |
| description     | text        |
| created_at      | timestamp   |
| updated_at      | timestamp   |

Index Recommendation: Index on title (for search optimization)

# 5. Laravel Architecture Structure
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/V1/VacancyController.php
│   ├── Requests/
│   │   ├── StoreVacancyRequest.php
│   │   └── UpdateVacancyRequest.php
│   └── Resources/
│       └── VacancyResource.php
│
├── Models/
│   └── Vacancy.php
│
routes/
└── api.php

# 6. Implementation Rules for AI Agent
1. Use Form Request Validation
2. Use API Resource for response formatting
3. Do not return raw model directly
4. Use route model binding
5. Use proper HTTP status codes
6. Follow RESTful naming convention
7. Implement pagination for list endpoint
8. Apply search filter using query builder

# 7. Business Logic Specification
## Search Logic
If query parameter search exists: 
- Filter vacancies where title LIKE %search%

Example:
```php
Vacancy::when($request->search, function ($query) use ($request) {
    $query->where('title', 'like', '%' . $request->search . '%');
});
```

# 8. Validation Rules
## Store Vacancy
1. title → required|string|max:255
2. company_name → required|string|max:255
3. location → required|string|max:255
4. employment_type → required|string
5. salary_range → nullable|string
6. description → required|string

# 9. Error Handling Standard
## Return JSON format:
Validation Error:
```json
{
  "message": "Validation failed",
  "errors": {...}
}
```
Not Found :
```json
{
  "message": "Vacancy not found"
}
```

# 10. Testing Requirements
Testing wajib menggunakan PHPUnit.

## 10.1 Unit Test
File: `tests/Unit/VacancyTest.php`
Test Case:
- Vacancy model can be created
- Validation rule works
- Search filter logic works

## 10.2 Integration Test
File: `tests/Feature/VacancyApiTest.php`
Test Case:
- Can create vacancy
- Can list vacancies
- Can get vacancy detail
- Can search vacancy by title
- Validation error returns 422

Example:
```php
$this->postJson('/api/v1/vacancies', [...])
     ->assertStatus(201);
```

# 11. Security & Best Practice
- Use mass assignment protection ($fillable)
- Use API Resource
- Sanitize input
- Use pagination
- Avoid N+1 problem
- Enable CORS for frontend integration

# 12. Performance Considerations
- Index title
- Use pagination (default: 10 per page)
- Avoid selecting unnecessary columns
- Use eager loading if future relations added

# 13. Response Format Standard
Success:
```json
{
  "success": true,
  "message": "...",
  "data": {...}
}
```

Error:
```json
{
  "success": false,
  "message": "...",
  "errors": {...}
}
```

# 14. Future Improvement (Not Mandatory)
- Add authentication (Sanctum)
- Add recruiter role
- Add job categories
- Add soft delete
- Add full-text search
- Add caching

# 15. AI Agent Coding Constraints
AI Agent MUST:
- Generate migration first
- Generate model with fillable
- Generate controller using resource
- Generate request validation
- Implement search & pagination
- Generate unit + feature test
- Follow PSR-12 coding standard
- Not use blade views (API only)

# 16. Definition of Done
- Backend considered complete if:
- All endpoints working
- Search works
- Validation works
- Tests pass
- Clean REST structure
- Ready for Next.js integration