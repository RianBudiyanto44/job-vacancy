'use client';

import { Suspense, useState } from 'react';
import JobCard from '@/components/job/JobCard';
import JobSearchInput from '@/components/job/JobSearchInput';
import { useVacancies } from '@/hooks/useVacancies';
import { AlertCircle } from 'lucide-react';

export default function VacanciesPage() {
    const [search, setSearch] = useState('');
    const { data, isLoading, isError, error } = useVacancies(search);

    // In Next.js 13+, wrapping in Suspense might be needed for useSearchParams if used, 
    // but here we are using local state for search, so it's fine.

    return (
        <div className="space-y-6">
            <div className="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                <h2 className="text-lg font-medium text-gray-900 mb-4">Search Jobs</h2>
                <JobSearchInput onSearch={setSearch} />
            </div>

            <div className="space-y-4">
                {isLoading && (
                    <div className="space-y-4">
                        {/* Skeleton Loader */}
                        {[...Array(3)].map((_, i) => (
                            <div key={i} className="h-32 bg-gray-100 rounded-lg animate-pulse" />
                        ))}
                    </div>
                )}

                {isError && (
                    <div className="bg-red-50 p-4 rounded-md flex items-center text-red-700">
                        <AlertCircle className="w-5 h-5 mr-2" />
                        <p>Error loading vacancies. Please try again later.</p>
                    </div>
                )}

                {!isLoading && !isError && data?.data.length === 0 && (
                    <div className="text-center py-12 bg-white rounded-lg border border-dashed border-gray-300">
                        <p className="text-gray-500">No vacancies found matching your criteria.</p>
                    </div>
                )}

                {!isLoading && !isError && data?.data.map((vacancy) => (
                    <JobCard key={vacancy.id} vacancy={vacancy} />
                ))}
            </div>
        </div>
    );
}
