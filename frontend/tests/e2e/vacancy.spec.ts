import { test, expect } from '@playwright/test';

test.describe('Vacancy E2E', () => {
    test.beforeEach(async ({ page }) => {
        // Mock the vacanies list API
        await page.route('*/**/api/v1/vacancies*', async route => {
            const url = route.request().url();
            if (url.includes('search=frontend')) {
                await route.fulfill({
                    status: 200,
                    contentType: 'application/json',
                    body: JSON.stringify({
                        data: [
                            {
                                id: 1,
                                title: 'Frontend Developer',
                                company_name: 'Tech Corp',
                                location: 'Remote',
                                employment_type: 'Full-time',
                                salary_range: '10-20jt',
                                description: 'We are looking for a frontend developer.',
                            }
                        ],
                        current_page: 1,
                        last_page: 1,
                        per_page: 10,
                        total: 1
                    }),
                });
            } else if (!url.includes('search=')) {
                await route.fulfill({
                    status: 200,
                    contentType: 'application/json',
                    body: JSON.stringify({
                        data: [
                            {
                                id: 1,
                                title: 'Frontend Developer',
                                company_name: 'Tech Corp',
                                location: 'Remote',
                                employment_type: 'Full-time',
                                salary_range: '10-20jt',
                                description: 'We are looking for a frontend developer.',
                            },
                            {
                                id: 2,
                                title: 'Backend Developer',
                                company_name: 'Code House',
                                location: 'Jakarta',
                                employment_type: 'Contract',
                                description: 'Backend role.',
                            }
                        ],
                        current_page: 1,
                        last_page: 1,
                        per_page: 10,
                        total: 2
                    }),
                });
            } else {
                await route.fulfill({
                    status: 200,
                    contentType: 'application/json',
                    body: JSON.stringify({
                        data: [],
                        current_page: 1,
                        last_page: 1,
                        per_page: 10,
                        total: 0
                    }),
                });
            }
        });

        // Mock the vacancy detail API
        await page.route('*/**/api/v1/vacancies/1', async route => {
            await route.fulfill({
                status: 200,
                contentType: 'application/json',
                body: JSON.stringify({
                    id: 1,
                    title: 'Frontend Developer',
                    company_name: 'Tech Corp',
                    location: 'Remote',
                    employment_type: 'Full-time',
                    salary_range: '10-20jt',
                    description: 'We are looking for a frontend developer.\n\nRequirements:\n- React\n- Next.js',
                }),
            });
        });
    });

    test('User can view vacancies, search, and view details', async ({ page }) => {
        // 1. User opens vacancy list page
        await page.goto('/vacancies');

        // 2. User sees vacancy list
        await expect(page.getByText('Frontend Developer')).toBeVisible();
        await expect(page.getByText('Backend Developer')).toBeVisible();

        // 3. User types in search input
        const searchInput = page.getByPlaceholder('Search for jobs');
        await searchInput.fill('frontend');

        // 4. List updates (wait for debounce and API call)
        await expect(page.getByText('Backend Developer')).not.toBeVisible();
        await expect(page.getByText('Frontend Developer')).toBeVisible();

        // 5. User clicks vacancy
        await page.getByText('Frontend Developer').click();

        // 6. Detail page opens (url check)
        await expect(page).toHaveURL(/.*\/vacancies\/1/);

        // 7. User sees vacancy detail
        await expect(page.getByRole('heading', { name: 'Frontend Developer' })).toBeVisible();
        await expect(page.getByText('We are looking for a frontend developer.')).toBeVisible();
        await expect(page.getByText('10-20jt')).toBeVisible();
    });
});
