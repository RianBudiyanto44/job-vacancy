<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Vacancy;

class VacancyApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_vacancy()
    {
        $recruiter = \App\Models\User::factory()->create(['role' => 'recruiter']);

        $data = [
            'title' => 'Backend Developer',
            'company_name' => 'Dicoding',
            'location' => 'Bandung',
            'employment_type' => 'Full-time',
            'salary_range' => '10-15 Juta',
            'description' => 'Job description here',
            'position' => 'Senior Backend',
            'candidates_needed' => 2,
            'active_until' => now()->addMonth()->format('Y-m-d'),
            'min_experience' => 3,
        ];

        $response = $this->actingAs($recruiter)->postJson('/api/v1/vacancies', $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'title' => 'Backend Developer',
                    'company_name' => 'Dicoding',
                    'position' => 'Senior Backend',
                ]
            ]);

        $this->assertDatabaseHas('vacancies', $data);
    }

    /** @test */
    public function it_can_list_vacancies()
    {
        $recruiter = \App\Models\User::factory()->create(['role' => 'recruiter']);
        Vacancy::factory()->count(3)->create(['user_id' => $recruiter->id]);

        $response = $this->getJson('/api/v1/vacancies');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    /** @test */
    public function it_can_search_vacancy_by_title()
    {
        $recruiter = \App\Models\User::factory()->create(['role' => 'recruiter']);
        Vacancy::factory()->create(['title' => 'Frontend Developer', 'user_id' => $recruiter->id]);
        Vacancy::factory()->create(['title' => 'Backend Developer', 'user_id' => $recruiter->id]);

        $response = $this->getJson('/api/v1/vacancies?search=Frontend');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Frontend Developer');
    }

    /** @test */
    public function it_can_show_vacancy()
    {
        $recruiter = \App\Models\User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        $response = $this->getJson("/api/v1/vacancies/{$vacancy->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $vacancy->id);
    }

    /** @test */
    public function it_can_update_vacancy()
    {
        $recruiter = \App\Models\User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        $updatedData = [
            'title' => 'Updated Title',
            'company_name' => 'Updated Company',
            'location' => 'Updated Location',
            'employment_type' => 'Contract',
            'salary_range' => '15-20 Juta',
            'description' => 'Updated Description',
            'position' => 'Updated Position',
            'candidates_needed' => 5,
            'active_until' => now()->addMonths(2)->format('Y-m-d'),
            'min_experience' => 5,
        ];

        $response = $this->actingAs($recruiter)->putJson("/api/v1/vacancies/{$vacancy->id}", $updatedData);

        $response->assertStatus(200)
            ->assertJsonPath('data.title', 'Updated Title')
            ->assertJsonPath('data.position', 'Updated Position');

        $this->assertDatabaseHas('vacancies', $updatedData);
    }

    /** @test */
    public function it_can_delete_vacancy()
    {
        $recruiter = \App\Models\User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        $response = $this->actingAs($recruiter)->deleteJson("/api/v1/vacancies/{$vacancy->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('vacancies', ['id' => $vacancy->id]);
    }

    /** @test */
    public function it_validates_required_fields_when_creating_vacancy()
    {
        $recruiter = \App\Models\User::factory()->create(['role' => 'recruiter']);

        $response = $this->actingAs($recruiter)->postJson('/api/v1/vacancies', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'title',
                'company_name',
                'location',
                'employment_type',
                'description',
                'position',
                'candidates_needed',
                'min_experience'
            ]);
    }

    /** @test */
    public function job_seeker_cannot_create_vacancy()
    {
        $seeker = \App\Models\User::factory()->create(['role' => 'job_seeker']);

        $response = $this->actingAs($seeker)->postJson('/api/v1/vacancies', []);

        $response->assertStatus(403);
    }

    /** @test */
    public function recruiter_cannot_update_others_vacancy()
    {
        $recruiter1 = \App\Models\User::factory()->create(['role' => 'recruiter']);
        $recruiter2 = \App\Models\User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter1->id]);

        $response = $this->actingAs($recruiter2)->putJson("/api/v1/vacancies/{$vacancy->id}", []);

        $response->assertStatus(403);
    }

    /** @test */
    public function recruiter_cannot_delete_others_vacancy()
    {
        $recruiter1 = \App\Models\User::factory()->create(['role' => 'recruiter']);
        $recruiter2 = \App\Models\User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter1->id]);

        $response = $this->actingAs($recruiter2)->deleteJson("/api/v1/vacancies/{$vacancy->id}");

        $response->assertStatus(403);
    }
}
