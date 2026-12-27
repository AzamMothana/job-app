<?php
namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use OpenAI\Laravel\Facades\OpenAI;
use Spatie\PdfToText\Pdf;

class ResumeAnalysisService{
    public function extractResumeInformation(string $filUrl)
    {
        try{
        // Extract row text from the resume file (read pdf file and extract text)
        $rawText = $this->extractTextFromPdf($filUrl);

        Log::debug('Successfully extracted text from pdf file' . strlen($rawText) . ' Characters' );

        // Use OpenAI API to organize the text into structured information 
        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a precise resume parser. Extract information exactly as it appears in the resume. whitout adding any interpretation or additional information. the output should be a JSON format'
                ],
                [
                    'role' => 'user',
                    'content' => 'Parse the following resume content and extract the information as JSON object with the exact keys: summary, skills, experience, education. the resume content is : (' . $rawText . ') If any of these sections are not present in the resume, return an empty string for that key' 
                ]
                ],
                    'response_format' => [
                        'type' => 'json_object',
                         ],
                    'temperature' => 0.1,

                
        ]);
        // output : (summary, skills, experience, education) -> JSON 
        $result = $response->choices[0]->message->content;
        log::debug('OpenAI API response: ' . $result);

        $parasedResult = json_decode( $result , true);

        if(json_last_error() !== JSON_ERROR_NONE){
            Log::error('Failed to parse OpenAI API response as JSON: ' . json_last_error_msg());
            throw new \Exception('Failed to parse OpenAI response');
        }
        //validate the parsed result
        $requieredKeys = ['summary', 'skills', 'experience', 'education'];
        $missingKeys = array_diff($requieredKeys, array_keys($parasedResult));

        if(count($missingKeys) > 0){
            Log::error('Missing keys in OpenAI API response: ' . implode(', ', $missingKeys));
            throw new \Exception('Missing required keys in OpenAI response');
        }
        // return the JSON object 
        return [
            'summary' => $parasedResult['summary'] ?? '', 
            'skills' => $parasedResult['skills'] ?? '',
            'experience' => $parasedResult['experience'] ?? '',
            'education' => $parasedResult['education'] ?? ''
        ];
        }catch(\Exception $e){
            Log::error('Error in extracting resume information: ' . $e->getMessage());
            return [
                'summary' => '',
                'skills' => '',
                'experience' => '',
                'education' => ''
            ];
        }
    }

    public function analyzeResume($jobVacancy , $resumeData)
    {
        // Implement logic to analyze the resume against the job vacancy requirements
        // For example, you can compare skills, experience, and education
        // Return a score or evaluation result 

        try{
            $jobDetails = json_encode([
                'job_title' => $jobVacancy->title,
                'job_description' => $jobVacancy->description,
                'job_location' => $jobVacancy->location,
                'job_type' => $jobVacancy->type,
                'job_salary' => $jobVacancy->salary,
            ]);
            $resumeDetails = json_encode($resumeData);

            $response = OpenAI::chat()->create([
                'model' => 'gpt-4o',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are an expert HR professional and job recruiter. You are given a job vacancy and resume .
                         your task is to analyze the resume and determine if the candidate is a good fit for the job. 
                         the output should be a JSON format.
                         provide a score from 0 to 100, for the candidate\'s suitability for the job, and a detailed feedback.
                         response sould only be JSON object with the following keys: aiGenratedScore, aiGenratedFeedback.
                         AIgenrated feedback sould be detailed and specific to the job and the candidate\'s resume.'
                    ],
                    [
                        'role' => 'user',
                        'content' => "Evaluate this job application. Job Details: {$jobDetails} Resume Details: {$resumeDetails}"
                    ]
                ],
                'response_format' => [
                    'type' => 'json_object',
                ],
                'temperature' => 0.1,
            ]);
            
            $result = $response->choices[0]->message->content;
            log::debug('OpenAI evaluation response: ' . $result);

            $parsedResult = json_decode($result, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Failed to parse OpenAI evaluation response as JSON: ' . json_last_error_msg());
                throw new \Exception('Failed to parse OpenAI evaluation response');
            }
            if (!isset($parsedResult['aiGenratedScore']) || !isset($parsedResult['aiGenratedFeedback'])) {
                Log::error('Missing required keys in the parased result');
                throw new \Exception('Missing required keys in the parased result');
            }
             return $parsedResult;

        } catch(\Exception $e) {
            Log::error('Error in analyzing resume: ' . $e->getMessage());
            return [
                'aiGenratedScore' => 0,
                'aiGenratedFeedback' => 'Unable to analyze the resume at this time.'
            ];  


        };
    }

    private function extractTextFromPdf(string $fileUrl) {
        // Implement logic to read the PDF file and extract text
        // Spatie PDF Extract Text
        // Reading the file from the cloud to local storage in temp file         
        $tempFile = tempnam(sys_get_temp_dir(), 'resume');

        $filePath = parse_url($fileUrl, PHP_URL_PATH);
        if(!$filePath){
            throw new \Exception('Invalid file URL');
        }
        $filename = basename($filePath);
        
        $sotragePath = "resumes/{$filename}";

        if(!Storage::disk('cloud')->exists($sotragePath)){
            throw new \Exception('File not found');
        }

        $pdfContent = Storage::disk('cloud')->get($sotragePath);
        if(!$pdfContent){
            throw new \Exception('Failed to read file');
        }

        file_put_contents($tempFile , $pdfContent );

        //Check if pdf-to-text is installed 

        // $pdfToTextPath = ['/opt/homebrew/bin/pdftotext', '/user/bin/pdftotext' , '/user/local/bin/pdftotext', 'mingw64/bin/pdftotext.exe' ];
        // $pdfToTextAvailable = false ;

        // foreach($pdfToTextPath as $path) {
        //     if(file_exists($path)) {
        //         $pdfToTextAvailable = true;
        //         break;
        //     }
        // }

        // if(!$pdfToTextAvailable) {
        //     throw new \Exception('pdf-to-text is not installed');
        // }


        // Extract text from the pdf file 
        // $instance = new Pdf();
        // $instance = new Pdf(config('services.pdftotext.path'));
        // $instance->setPdf($tempFile);
        // $text = $instance->text();
        $instance = new Pdf(config('services.pdftotext.path'));
        $instance->setPdf($tempFile);
        $instance->setOptions(['enc UTF-8']);
        $text = $instance->text();
        // Clean up the temp file 
        unlink($tempFile);

        return $text;
    }

}
