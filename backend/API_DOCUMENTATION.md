# Dicoding Jobs API Documentation

Base URL: `http://localhost:8000/api/v1`

## Endpoints

### 1. List Vacancies
Get a list of job vacancies with pagination and optional search.

- **URL**: `/vacancies`
- **Method**: `GET`
- **Query Parameters**:
    - `page` (optional): Page number (default: 1)
    - `search` (optional): Filter by title (e.g., `?search=backend`)

**Response (200 OK):**
```json
{
    "data": [
        {
            "id": 1,
            "title": "Backend Developer",
            "company_name": "Dicoding",
            "location": "Bandung",
            "employment_type": "Full-time",
            "salary_range": "10-15 Juta",
            "description": "Developing backend systems...",
            "created_at": "2023-10-27T10:00:00.000000Z",
            "updated_at": "2023-10-27T10:00:00.000000Z"
        }
    ],
    "links": { ... },
    "meta": { ... }
}
```

### 2. Create Vacancy
Create a new job vacancy.

- **URL**: `/vacancies`
- **Method**: `POST`
- **Headers**:
    - `Content-Type`: `application/json`
    - `Accept`: `application/json`
- **Body**:
```json
{
    "title": "Frontend Developer",
    "company_name": "Dicoding",
    "location": "Remote",
    "employment_type": "Contract",
    "salary_range": "8-12 Juta",
    "description": "We are looking for..."
}
```

**Response (201 Created):**
```json
{
    "data": {
        "id": 2,
        "title": "Frontend Developer",
        ...
    }
}
```

**Response (422 Unprocessable Entity):**
```json
{
    "message": "The title field is required.",
    "errors": {
        "title": ["The title field is required."]
    }
}
```

### 3. Get Vacancy Detail
Get detailed information about a specific vacancy.

- **URL**: `/vacancies/{id}`
- **Method**: `GET`

**Response (200 OK):**
```json
{
    "data": {
        "id": 1,
        "title": "Backend Developer",
        ...
    }
}
```

**Response (404 Not Found):**
```json
{
    "message": "Record not found."
}
```

### 4. Update Vacancy
Update an existing vacancy.

- **URL**: `/vacancies/{id}`
- **Method**: `PUT` or `PATCH`
- **Headers**:
    - `Content-Type`: `application/json`
    - `Accept`: `application/json`
- **Body** (Submit only fields to update):
```json
{
    "salary_range": "12-18 Juta"
}
```

**Response (200 OK):**
```json
{
    "data": {
        "id": 1,
        "title": "Backend Developer",
        "salary_range": "12-18 Juta",
        ...
    }
}
```

### 5. Delete Vacancy
Remove a vacancy.

- **URL**: `/vacancies/{id}`
- **Method**: `DELETE`

**Response (204 No Content):**
*(Empty Body)*
