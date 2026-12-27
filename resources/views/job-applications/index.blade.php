<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ 'My Applications' }} 
        </h2>
    </x-slot>
    <!-- Validate session -->
    @if (session('success'))
        <div class="w-full bg-indigo-600 text-white p-4 rounded-md">
            {{ session('success') }}
        </div>
    @endif
    
     <div class="py-12">
        <div class="bg-black shadow-lg rounded-lg p-6 max-w-7xl mx-auto">
            @forelse ($jobApplications as $jobApplication)
                <div class="mb-4 bg-gray-800 p-4 rounded-lg">
                    <h3 class="text-lg font-bold text-white">{{ $jobApplication->jopVacancy->title }}</h3>
                    <p class="text-gray-300 text-sm">{{ $jobApplication->jopVacancy->company->name }}</p>
                    <p class="text-xs">{{ $jobApplication->jopVacancy->location }}</p>

                    <div class="flex items-center justify-between">
                        <p class="text-sm">{{ $jobApplication->created_at->format('d M Y') }}</p>
                        <p class="px-3 py-1 bg-blue-600 text-white rounded-md">{{ $jobApplication->jopVacancy->type }}</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <span>Applied With: {{ $jobApplication->resume->filename }}</span>
                        <a href="{{ Storage::disk('cloud')->url($jobApplication->resume->fileUrl) }}" target="_blank" class="text-indigo-500 hover:text-indigo-600 ">View Resume</a>
                    </div>

                    <div class="flex flex-start flex-col gap-2 mt-4">
                        <div class="flex items-center gap-2">
                            @php
                            $status = $jobApplication->status;
                            $statusClass = match($status){
                                'pending' => 'bg-yellow-500 text-white',
                                'Accepted' => 'bg-green-500 text-white',
                                'rejected' => 'bg-red-500 text-white',
                            };
                            @endphp
                            <p class="text-sm w-fit rounded-md p-2 {{ $statusClass }}">{{ $jobApplication->status }}</p>
                            <p class="text-sm bg-indigo-600 text-white w-fit p-2 rounded-md">Score: {{ $jobApplication->aiGenratedScore }}</p>
                        </div>
                        <p class="text-md font-bold">AI Feedback:</p>
                        <p class="text-sm">{{ $jobApplication->aiGeneratedFeedback }}</p>
                    </div>
                </div>
            @empty
                    <div class="p-4 bg-gray-800 rounded-lg">
                        <p class="text-white">No job Application Found</p>
                    </div>

            @endforelse
        </div>
        <div class="mt-6">
            {{ $jobApplications->links() }}
        </div>
    </div>

</x-app-layout>