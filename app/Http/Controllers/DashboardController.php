<?php

namespace App\Http\Controllers;

use App\Models\JopVacancy;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = JopVacancy::query();

        if ($request->has('search') && $request->has('filter')) {
            $query->where(function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('location', 'like', '%' . $request->search . '%')
                    ->orWhereHas('company', function ($query) use ($request) {
                        $query->where('name', 'like', '%' . $request->search . '%');
                    });
            })->where('type', $request->filter);
        }

        if ($request->has('search') && $request->filter === null ) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orwhere('location', 'like', '%' . $request->search . '%')
                ->orWhereHas('company', function ($query) use ($request) {
                    $query->where('name', 'like', '%' . $request->search . '%');
                });
        }
        if ($request->has('filter') && $request->search === null) {
            $query->where('type', $request->filter);
        }

        $jobs = $query->latest()->paginate(10)->withQueryString();
        

        return view('dashboard', compact('jobs'));
    }
}

