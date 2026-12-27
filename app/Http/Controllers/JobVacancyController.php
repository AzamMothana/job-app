<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplyJobRequest;
use App\Models\JopApplication;
use OpenAI\Laravel\Facades\OpenAI;
use App\Models\JopVacancy;
use App\Models\Resume;
use App\Services\ResumeAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobVacancyController extends Controller
{
    protected $resumeAnalysisService;

    public function __construct(ResumeAnalysisService $resumeAnalysisService)
    {
        $this->resumeAnalysisService = $resumeAnalysisService;
    }

    public function show(String $id)
    {
        $jobVacancy = JopVacancy::findOrFail($id);
        return view('job-vacancies.show', compact('jobVacancy'));
    }

    public function apply(String $id)
    {
        $jobVacancy = JopVacancy::findOrFail($id);
        $resumes = Auth::user()->resumes()->get();
        return view('job-vacancies.apply', compact('jobVacancy', 'resumes'));
    }

    public function processApplication(ApplyJobRequest $request, String $id)
    {
        $jobVacancy = JopVacancy::findOrFail($id);
        $resumeId = null;
        $extractedInfo = null;

        if($request->input('resume_option') === 'new_resume'){

            $file = $request->file('resume_file');
            $extension = $file->getClientOriginalExtension();
            $originalFileName = $file->getClientOriginalName();
            $fileName ='resume_' . time() . '.' .$extension;
    
            // store in laravel cloud
            $path = $file->storeAs('resumes', $fileName, 'cloud');
    
            $fileUrl = config('filesystems.disks.cloud.url') . '/' . $path;

            // Extract information from the resume using AI (OpenAI API)
            $extractedInfo = $this->resumeAnalysisService->extractResumeInformation($fileUrl);
    

            $resume =Resume::create([
                'filename' => $originalFileName,
                'fileUrl' => $path,
                'userId' => Auth::id(),
                'contactDetails' => json_encode([
                    'name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ]),
                'summary' => $extractedInfo['summary'],
                'skills' => $extractedInfo['skills'],
                'experience' => $extractedInfo['experience'],
                'education' => $extractedInfo['education'],
            ]);

            $resumeId = $resume->id;
    
        } 
        else{
            $resumeId = $request->input('resume_option');
            $resume = Resume::findOrFail($resumeId);

            $extractedInfo = [
                'summary' => $resume->summary,
                'skills' => $resume->skills,
                'experience' => $resume->experience,
                'education' => $resume->education
            ];
        }

        // Evalate Job Application 
        $evaluation = $this->resumeAnalysisService->analyzeResume($jobVacancy, $extractedInfo);

        // use the $extractedInfo to evaluate the job application 
        JopApplication::create([
            'status' => 'pending',
            'jopVacancyId' => $id,
            'resumeId' => $resumeId,
            'userId' => Auth::id(),
            'aiGenratedScore' => $evaluation['aiGenratedScore'] ,
            'aiGeneratedFeedback' => $evaluation['aiGenratedFeedback'],

        ]);
        return redirect()->route('job-applications.index', $id)->with('success', 'Your application has been submitted successfully.');
        
    }
}
