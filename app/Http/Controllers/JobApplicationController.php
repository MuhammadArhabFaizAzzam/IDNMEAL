<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Throwable;

class JobApplicationController extends Controller
{
    public function create()
    {
        return view('job-application');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'nisn' => ['nullable', 'string', 'max:20'],
            'position' => ['required', 'string', 'max:120'],
            'education' => ['nullable', 'string', 'max:120'],
            'experience' => ['nullable', 'string', 'max:120'],
            'work_experience' => ['nullable', 'string', 'max:2000'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'portfolio_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'cover_letter' => ['nullable', 'string', 'max:2000'],
            'expected_salary' => ['nullable', 'string', 'max:50'],
            'available_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $portfolioUrl = null;
        $portfolioFile = $request->file('portfolio_file');

        if ($portfolioFile) {
            $portfolioUrl = $portfolioFile->store('portfolio_files', 'public');
        }

        $application = JobApplication::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'nisn' => $validated['nisn'] ?? null,
            'position' => $validated['position'],
            'education' => $validated['education'] ?? null,
            'experience' => $validated['experience'] ?? null,
            'work_experience' => $validated['work_experience'] ?? null,
            'skills' => $validated['skills'] ?? null,
            'portfolio_url' => $portfolioUrl,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'expected_salary' => $validated['expected_salary'] ?? null,
            'available_date' => $validated['available_date'] ?? null,
            'n8n_status' => config('services.n8n.webhook_url') ? 'pending' : 'not_configured',
        ]);

        $webhookSent = $this->sendToN8n($application, $portfolioFile);

        return back()->with('success', $webhookSent ? 'Lamaran berhasil dikirim.' : 'Lamaran dicatat, tetapi pengiriman webhook N8N gagal.');
    }

    private function sendToN8n(JobApplication $application, $portfolioFile = null): bool
    {
        $webhookUrl = config('services.n8n.webhook_url');

        if (! $webhookUrl) {
            return false;
        }

        try {
            $request = Http::timeout(20)
                ->acceptJson();

            if ($portfolioFile && $portfolioFile->isValid()) {
                $request = $request->attach(
                    'portfolio_file',
                    $portfolioFile->getRealPath(),
                    $portfolioFile->getClientOriginalName()
                );
            }

            $response = $request->post($webhookUrl, [
                'event' => 'job_application.submitted',
                'submitted_at' => now()->toISOString(),
                'application' => json_encode([
                    'id' => $application->id,
                    'full_name' => $application->full_name,
                    'email' => $application->email,
                    'phone' => $application->phone,
                    'address' => $application->address,
                    'nisn' => $application->nisn,
                    'position' => $application->position,
                    'education' => $application->education,
                    'experience' => $application->experience,
                    'work_experience' => $application->work_experience,
                    'skills' => $application->skills,
                    'portfolio_url' => $application->portfolio_url,
                    'cover_letter' => $application->cover_letter,
                    'expected_salary' => $application->expected_salary,
                    'available_date' => $application->available_date,
                ]),
            ]);

            $application->update([
                'n8n_status' => $response->successful() ? 'sent' : 'failed',
                'n8n_response' => mb_substr($response->body(), 0, 1000),
                'n8n_sent_at' => now(),
            ]);

            return $response->successful();
        } catch (Throwable $exception) {
            $application->update([
                'n8n_status' => 'failed',
                'n8n_response' => mb_substr($exception->getMessage(), 0, 1000),
                'n8n_sent_at' => now(),
            ]);

            return false;
        }
    }
}
