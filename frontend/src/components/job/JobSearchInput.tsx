'use client';

import { Input } from '@/components/ui/Input';
import { Search } from 'lucide-react';
import { useDebounce } from '@/hooks/useDebounce';
import { useEffect, useState } from 'react';

interface JobSearchInputProps {
    onSearch: (value: string) => void;
    initialValue?: string;
}

export default function JobSearchInput({ onSearch, initialValue = '' }: JobSearchInputProps) {
    const [value, setValue] = useState(initialValue);
    const debouncedValue = useDebounce(value, 300);

    useEffect(() => {
        onSearch(debouncedValue);
    }, [debouncedValue, onSearch]);

    return (
        <div className="relative">
            <div className="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <Search className="w-5 h-5 text-gray-400" />
            </div>
            <Input
                type="text"
                className="pl-10 h-12 text-base"
                placeholder="Search for jobs (e.g. Frontend Developer)"
                value={value}
                onChange={(e) => setValue(e.target.value)}
            />
        </div>
    );
}
