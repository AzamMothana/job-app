<?php

namespace App\Http\Controllers;

use App\Models\JopApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobApplicationsCotroller extends Controller
{
    public function index()
    {
        $jobApplications = JopApplication::where('userId' , Auth::id())->latest()->paginate(10);
        return view('job-applications.index', compact('jobApplications'));
    }
}
