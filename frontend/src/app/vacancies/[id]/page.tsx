'use client';

import { useVacancy } from '@/hooks/useVacancies';
import { useParams, useRouter } from 'next/navigation';
import { MapPin, Briefcase, Banknote, Calendar, ArrowLeft } from 'lucide-react';
import { Button } from '@/components/ui/Button';

export default function VacancyDetailPage() {
    const params = useParams();
    const router = useRouter();
    const id = params.id as string;
    const { data: vacancy, isLoading, isError } = useVacancy(id);

    if (isLoading) {
        return (
            <div className="max-w-4xl mx-auto p-6 space-y-6 animate-pulse">
                <div className="h-8 bg-gray-200 w-1/3 mb-4"></div>
                <div className="h-4 bg-gray-200 w-1/4 mb-8"></div>
                <div className="space-y-3">
                    <div className="h-4 bg-gray-200 w-full"></div>
                    <div className="h-4 bg-gray-200 w-full"></div>
                    <div className="h-4 bg-gray-200 w-2/3"></div>
                </div>
            </div>
        );
    }

    if (isError || !vacancy) {
        return (
            <div className="max-w-4xl mx-auto p-6 text-center">
                <h2 className="text-xl font-bold text-red-600 mb-2">Error</h2>
                <p className="text-gray-600 mb-4">Could not load vacancy details.</p>
                <Button onClick={() => router.back()}>Go Back</Button>
            </div>
        );
    }

    return (
        <div className="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div className="p-6 border-b border-gray-200">
                <Button
                    variant="ghost"
                    className="mb-4 pl-0 hover:bg-transparent hover:text-blue-600"
                    onClick={() => router.back()}
                >
                    <ArrowLeft className="w-4 h-4 mr-2" />
                    Back to List
                </Button>
                <h1 className="text-3xl font-bold text-gray-900 mb-2">{vacancy.title}</h1>
                <div className="text-xl text-gray-700 font-medium mb-4">{vacancy.company_name}</div>

                <div className="flex flex-wrap gap-6 text-sm text-gray-500">
                    <div className="flex items-center">
                        <MapPin className="w-4 h-4 mr-2" />
                        {vacancy.location}
                    </div>
                    <div className="flex items-center">
                        <Briefcase className="w-4 h-4 mr-2" />
                        {vacancy.employment_type}
                    </div>
                    {vacancy.salary_range && (
                        <div className="flex items-center">
                            <Banknote className="w-4 h-4 mr-2" />
                            {vacancy.salary_range}
                        </div>
                    )}
                    <div className="flex items-center">
                        <Calendar className="w-4 h-4 mr-2" />
                        Posted {new Date().toLocaleDateString()} {/* Mock date as it is not in the type explicitly but usually exists */}
                    </div>
                </div>
            </div>

            <div className="p-6">
                <h2 className="text-lg font-semibold text-gray-900 mb-4">Job Description</h2>
                <div className="prose max-w-none text-gray-700 whitespace-pre-line">
                    {vacancy.description}
                </div>
            </div>

            <div className="p-6 bg-gray-50 border-t border-gray-200">
                <Button size="lg" className="w-full sm:w-auto">
                    Apply Now
                </Button>
            </div>
        </div>
    );
}
