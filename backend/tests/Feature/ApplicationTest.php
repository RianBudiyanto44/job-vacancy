<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vacancy;
use App\Models\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_seeker_can_apply_for_vacancy()
    {
        $user = User::factory()->create(['role' => 'job_seeker']);
        $recruiter = User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        $response = $this->actingAs($user)->postJson('/api/v1/applications', [
            'vacancy_id' => $vacancy->id,
            'cover_letter' => 'I am very interested.',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['data' => ['id', 'status']]);

        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
            'status' => 'pending',
        ]);
    }

    public function test_recruiter_cannot_apply_for_vacancy()
    {
        $recruiter = User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        $response = $this->actingAs($recruiter)->postJson('/api/v1/applications', [
            'vacancy_id' => $vacancy->id,
        ]);

        $response->assertStatus(403);
    }

    public function test_job_seeker_cannot_apply_twice_for_same_vacancy()
    {
        $user = User::factory()->create(['role' => 'job_seeker']);
        $recruiter = User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        Application::create([
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->postJson('/api/v1/applications', [
            'vacancy_id' => $vacancy->id,
        ]);

        $response->assertStatus(409);
    }

    public function test_job_seeker_can_view_own_applications()
    {
        $user = User::factory()->create(['role' => 'job_seeker']);
        $recruiter = User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        Application::create([
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
        ]);

        $response = $this->actingAs($user)->getJson('/api/v1/applications');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.vacancy.id', $vacancy->id);
    }

    public function test_recruiter_can_view_applications_for_own_vacancies()
    {
        $recruiter = User::factory()->create(['role' => 'recruiter']);
        $seeker = User::factory()->create(['role' => 'job_seeker']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        Application::create([
            'user_id' => $seeker->id,
            'vacancy_id' => $vacancy->id,
        ]);

        $response = $this->actingAs($recruiter)->getJson('/api/v1/applications');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.user.id', $seeker->id);
    }
}
