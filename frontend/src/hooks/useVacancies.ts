import { useQuery } from '@tanstack/react-query';
import { fetcher } from '@/lib/api';
import { Vacancy, VacancyListResponse } from '@/types/vacancy';

export function useVacancies(search: string = '') {
    return useQuery({
        queryKey: ['vacancies', search],
        queryFn: () => {
            const queryParams = new URLSearchParams();
            if (search) {
                queryParams.append('search', search);
            }
            return fetcher<VacancyListResponse>(`/vacancies?${queryParams.toString()}`);
        },
    });
}

export function useVacancy(id: string) {
    return useQuery({
        queryKey: ['vacancy', id],
        queryFn: () => fetcher<Vacancy>(`/vacancies/${id}`),
        enabled: !!id,
    });
}
