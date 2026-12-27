<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ $jobVacancy->title }} - Job Details
        </h2>
    </x-slot>

    <div class="py-12">
                <div class="bg-black shadow-lg rounded-lg p-6 max-w-7xl mx-auto">
                    <a href="{{ route('dashboard') }}" class="text-blue-500 hover:underline inline-block">← Back to jobs</a>
                    
                    <div class="border-b border-white/10 pb-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-white text-2xl font-bold mb-2">{{ $jobVacancy->title }}</h3>
                                <p class="text-md text-gray-400">{{ $jobVacancy->company->name }} </p>
                                <div class="flex items-center gap-2">
                                    <p class="text-sm text-gray-400">{{ $jobVacancy->location }}</p>
                                    <p class="text-gray-400">.</p>
                                    <p class="text-sm text-gray-400">{{ '$' . number_format($jobVacancy->salary) }} / Year</p>
                                    <p class="bg-blue-500 text-white p-1 rounded-lg">{{ $jobVacancy->type }}</p>
                                </div>
                            </div>
                            <div>
                                <a href="{{route('job-vacancies.apply', $jobVacancy->id)}}" target="_blank" class="justify-center bg-gradient-to-r from-indigo-800 to-rose-700 text-white py-2 px-4 rounded-lg hover:from-indigo-700 hover:to-rose-600 transition duration-300">Apply Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-4 mt-6">
                        <div class="col-span-2">
                            <h4 class="text-white text-lg font-semibold mb-2">Job Description</h4>
                            <p class="text-gray-400">{{ $jobVacancy->description }}</p>
                        </div>
                        <div class="row-span-1">
                            <h2 class="text-lg font-bold text-white">Job Overview</h2>
                            <div class="bg-gray-900 rounded-lg p-6 space-y-4">
                                <div>
                                    <p class="text-gray-400">Published Date:</p>
                                    <p class="text-white">{{ $jobVacancy->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Company:</p>
                                    <p class="text-white">{{ $jobVacancy->company->name }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Location:</p>
                                    <p class="text-white">{{ $jobVacancy->location }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Salary:</p>
                                    <p class="text-white">{{ '$' . number_format($jobVacancy->salary) }} / Year</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Type:</p>
                                    <p class="text-white">{{ $jobVacancy->type }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Category</p>
                                    <p class="text-white">{{ $jobVacancy->jopCategory->name }}</p>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>

</x-app-layout>