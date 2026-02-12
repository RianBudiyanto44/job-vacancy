export type Vacancy = {
    id: number;
    title: string;
    company_name: string;
    location: string;
    employment_type: string;
    salary_range?: string;
    description: string;
    created_at?: string;
    updated_at?: string;
}

export type VacancyListResponse = {
    data: Vacancy[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}
