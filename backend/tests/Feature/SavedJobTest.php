<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vacancy;
use App\Models\SavedJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SavedJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_seeker_can_save_job()
    {
        $user = User::factory()->create(['role' => 'job_seeker']);
        $recruiter = User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        $response = $this->actingAs($user)->postJson('/api/v1/saved-jobs', [
            'vacancy_id' => $vacancy->id,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['data' => ['id', 'user_id', 'vacancy_id']]);

        $this->assertDatabaseHas('saved_jobs', [
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
        ]);
    }

    public function test_recruiter_cannot_save_job()
    {
        $recruiter = User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        $response = $this->actingAs($recruiter)->postJson('/api/v1/saved-jobs', [
            'vacancy_id' => $vacancy->id,
        ]);

        $response->assertStatus(403);
    }

    public function test_job_seeker_cannot_save_job_twice()
    {
        $user = User::factory()->create(['role' => 'job_seeker']);
        $recruiter = User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        SavedJob::create([
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
        ]);

        $response = $this->actingAs($user)->postJson('/api/v1/saved-jobs', [
            'vacancy_id' => $vacancy->id,
        ]);

        $response->assertStatus(409);
    }

    public function test_job_seeker_can_view_saved_jobs()
    {
        $user = User::factory()->create(['role' => 'job_seeker']);
        $recruiter = User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        SavedJob::create([
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
        ]);

        $response = $this->actingAs($user)->getJson('/api/v1/saved-jobs');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.vacancy.id', $vacancy->id);
    }

    public function test_job_seeker_can_unsave_job()
    {
        $user = User::factory()->create(['role' => 'job_seeker']);
        $recruiter = User::factory()->create(['role' => 'recruiter']);
        $vacancy = Vacancy::factory()->create(['user_id' => $recruiter->id]);

        $savedJob = SavedJob::create([
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
        ]);

        $response = $this->actingAs($user)->deleteJson('/api/v1/saved-jobs/' . $savedJob->id);

        $response->assertStatus(200);

        $this->assertDatabaseMissing('saved_jobs', [
            'id' => $savedJob->id,
        ]);
    }
}
