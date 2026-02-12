<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;

class VacancyTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_vacancy()
    {
        $data = [
            'title' => 'Backend Developer',
            'company_name' => 'Dicoding',
            'location' => 'Bandung',
            'employment_type' => 'Full-time',
            'salary_range' => '10-15 Juta',
            'description' => 'Job description here',
        ];

        $vacancy = Vacancy::create($data);

        $this->assertDatabaseHas('vacancies', $data);
        $this->assertEquals('Backend Developer', $vacancy->title);
    }
}
