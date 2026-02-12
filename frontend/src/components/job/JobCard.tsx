import Link from 'next/link';
import { Vacancy } from '@/types/vacancy';
import { MapPin, Briefcase, Banknote } from 'lucide-react';

interface JobCardProps {
    vacancy: Vacancy;
}

export default function JobCard({ vacancy }: JobCardProps) {
    return (
        <Link
            href={`/vacancies/${vacancy.id}`}
            className="block p-6 bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200"
        >
            <div className="flex flex-col space-y-3">
                <div className="flex justify-between items-start">
                    <h3 className="text-xl font-semibold text-gray-900 group-hover:text-blue-600">
                        {vacancy.title}
                    </h3>
                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {vacancy.employment_type}
                    </span>
                </div>

                <p className="text-lg text-gray-700 font-medium">{vacancy.company_name}</p>

                <div className="flex flex-wrap gap-4 text-sm text-gray-500 mt-2">
                    <div className="flex items-center">
                        <MapPin className="w-4 h-4 mr-1" />
                        {vacancy.location}
                    </div>
                    <div className="flex items-center">
                        <Briefcase className="w-4 h-4 mr-1" />
                        {vacancy.employment_type}
                    </div>
                    {vacancy.salary_range && (
                        <div className="flex items-center">
                            <Banknote className="w-4 h-4 mr-1" />
                            {vacancy.salary_range}
                        </div>
                    )}
                </div>
            </div>
        </Link>
    );
}
