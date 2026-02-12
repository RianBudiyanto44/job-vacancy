<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'vacancy_id' => 'required|exists:vacancies,id',
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $user = Auth::user();

        if ($user->role !== 'job_seeker') {
            return response()->json(['message' => 'Only job seekers can apply.'], 403);
        }

        $existingApplication = Application::where('user_id', $user->id)
            ->where('vacancy_id', $request->vacancy_id)
            ->first();

        if ($existingApplication) {
            return response()->json(['message' => 'You have already applied for this vacancy.'], 409);
        }

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes');
        }

        $application = Application::create([
            'user_id' => $user->id,
            'vacancy_id' => $request->vacancy_id,
            'cover_letter' => $request->cover_letter,
            'resume_path' => $resumePath,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Application submitted successfully.',
            'data' => $application,
        ], 201);
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'job_seeker') {
            $applications = Application::with('vacancy')
                ->where('user_id', $user->id)
                ->get();
            return response()->json(['data' => $applications]);
        }

        if ($user->role === 'recruiter') {
            // Get applications for vacancies posted by this recruiter
            $applications = Application::whereHas('vacancy', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->with(['user', 'vacancy'])->get();

            return response()->json(['data' => $applications]);
        }

        return response()->json(['message' => 'Unauthorized'], 403);
    }
}
