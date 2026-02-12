# DICODING JOBS – FRONTEND MASTER PLAN  
## Next.js Application – Vacancy Listing & Search

Dokumen ini adalah referensi utama untuk AI Agent dalam membangun frontend Next.js yang terintegrasi dengan Laravel Backend API.

---

# 1. Project Overview

Frontend bertanggung jawab untuk:

- Menampilkan daftar vacancy
- Menyediakan fitur pencarian berdasarkan title
- Menampilkan detail vacancy
- Integrasi API Laravel
- Implementasi reusable component
- End-to-End testing dengan Playwright

Tech Stack:

- Next.js 14+ (App Router recommended)
- TypeScript (recommended)
- TanStack Query (recommended)
- Tailwind / CSS Modules
- Playwright (E2E testing)

---

# 2. Functional Requirements

## 2.1 Vacancy List Page

User dapat:
- Melihat daftar vacancy
- Melakukan pencarian berdasarkan title

---

## 2.2 Vacancy Detail Page

User dapat:
- Melihat detail vacancy
- Kembali ke halaman list

---

# 3. Folder Structure (App Router)

Struktur direkomendasikan:
src/
├── app/
│ ├── vacancies/
│ │ ├── page.tsx // Vacancy List Page
│ │ ├── [id]/
│ │ │ └── page.tsx // Vacancy Detail Page
│ │
│ └── layout.tsx
│
├── components/
│ ├── job/
│ │ ├── JobCard.tsx
│ │ └── JobSearchInput.tsx
│ │
│ └── ui/
│ ├── Button.tsx
│ └── Input.tsx
│
├── lib/
│ ├── api.ts
│ └── queryClient.ts
│
├── hooks/
│ └── useVacancies.ts
│
├── types/
│ └── vacancy.ts
│
└── tests/
└── e2e/
└── vacancy.spec.ts


---

# 4. Page Specification
## 4.1 Vacancy List Page
Path: `/vacancies`
Features:
- Fetch data dari backend
- Display list menggunakan JobCard
- Search by title
- Loading state
- Empty state
- Error state

---

## 4.2 Vacancy Detail Page
Path:`/vacancies/:id`
Features:
- Fetch detail berdasarkan ID
- Display full information
- Back button

---

# 5. API Integration
Base API:`http://localhost:8000/api/v1`

## 5.1 Fetch Vacancies
Endpoint: GET `/vacancies?search=frontend`

## 5.2 Fetch Detail Vacancy
Endpoint: GET `/vacancies/{id}`

---

# 6. TanStack Query Setup

AI Agent must:
- Setup QueryClientProvider
- Create custom hooks
- Handle loading & error properly
- Enable caching

Example Hook:
```
useQuery({
queryKey: ['vacancies', search],
queryFn: () => fetchVacancies(search),
})
```

---

# 7. Reusable Components
## 7.1 JobCard Component
Props:
- id
- title
- company_name
- location
- employment_type
- salary_range

Responsibilities:
- Display job summary
- Clickable (navigate to detail page)
- Follow Figma spacing & typography

## 7.2 JobSearchInput Component

Responsibilities:
- Controlled input
- Debounced search (300ms recommended)
- Trigger refetch on change

# 8. State Management Rules
- Use TanStack Query for server state
- Avoid unnecessary global state
- Use local state only for UI interaction
- Do not use Redux

# 9. UI & Styling Requirements
- Follow Figma strictly, use design prototype in folder `/figma-design/`
- Use consistent spacing
- Maintain typography scale
- Use responsive layout
- Ensure accessible color contrast

Styling Options:
- Tailwind (recommended)
- CSS Modules
- Styled-components

---

# 10. Loading & Error UX
Must include:
- Skeleton loader OR spinner
- "No jobs found" state
- Error message if API fails

---

# 11. Type Definition
Create strong typing:
```
type Vacancy = {
id: number
title: string
company_name: string
location: string
employment_type: string
salary_range?: string
description: string
}
```

---

# 12. Navigation Rules
- Use Next.js `Link`
- Avoid full page reload
- Use dynamic routing for detail page

---

# 13. Performance Guidelines
- Use server components where possible
- Avoid unnecessary re-render
- Implement debounce search
- Optimize image usage
- Enable caching via TanStack Query

---

# 14. Testing Requirement (Playwright)
File: `tests/e2e/vacancy.spec.ts`
Test Cases:
1. User opens vacancy list page
2. User sees vacancy list
3. User types in search input
4. List updates
5. User clicks vacancy
6. Detail page opens
7. User sees vacancy detail

---

# 15. E2E Scenario Specification
Test Flow:
User → /vacancies
User → types "frontend"
System → list filtered
User → clicks first job
System → navigates to /vacancies/{id}
System → displays detail

---

# 16. Error Handling Rules
- If API returns error → show friendly message
- If vacancy not found → show 404 page
- Do not crash UI

---

# 17. AI Agent Implementation Constraints
AI Agent MUST:
- Use App Router
- Use TypeScript
- Implement TanStack Query
- Create reusable JobCard
- Implement search debounce
- Implement loading & error state
- Implement Playwright test
- Follow clean folder structure
- Not hardcode API URL (use env)

---

# 18. Environment Variables
Create:
`NEXT_PUBLIC_API_URL=http://localhost:8000/api/v1`

Use in `api.ts` file.

---

# 19. Definition of Done
Frontend dianggap selesai jika:
- Vacancy list works
- Search works
- Detail works
- Responsive design
- Clean reusable component
- E2E test passes
- Ready for production build

---




