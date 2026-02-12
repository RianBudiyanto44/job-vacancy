<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SavedJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavedJobController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'job_seeker') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $savedJobs = SavedJob::with('vacancy')
            ->where('user_id', $user->id)
            ->get();

        return response()->json(['data' => $savedJobs]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'vacancy_id' => 'required|exists:vacancies,id',
        ]);

        $user = Auth::user();

        if ($user->role !== 'job_seeker') {
            return response()->json(['message' => 'Only job seekers can save jobs.'], 403);
        }

        $existing = SavedJob::where('user_id', $user->id)
            ->where('vacancy_id', $request->vacancy_id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Job already saved.'], 409);
        }

        $savedJob = SavedJob::create([
            'user_id' => $user->id,
            'vacancy_id' => $request->vacancy_id,
        ]);

        return response()->json([
            'message' => 'Job saved successfully.',
            'data' => $savedJob,
        ], 201);
    }

    public function destroy($id)
    {
        $user = Auth::user();

        $savedJob = SavedJob::where('user_id', $user->id)
            ->where('id', $id)
            ->first();

        if (!$savedJob) {
            return response()->json(['message' => 'Saved job not found.'], 404);
        }

        $savedJob->delete();

        return response()->json(['message' => 'Job removed from saved list.']);
    }
}
