<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ $jobVacancy->title }} - Apply 
        </h2>
    </x-slot>

    <div class="py-12">
                <div class="bg-black shadow-lg rounded-lg p-6 max-w-7xl mx-auto">
                    <a href="{{ route('job-vacancies.show', $jobVacancy->id) }}" class="text-blue-500 hover:underline inline-block">← Back to job details</a>
                    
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
                           
                        </div>
                    </div>
                    
                    <form action="{{ route('job-vacancies.process-application', $jobVacancy->id) }}" method="POST"
                        enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        @if ($errors->any())
                            <div class="bg-red-500 text-white p-4 rounded-lg mb-4">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        
                        @endif
                        {{-- Resume Selection --}}
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-4">Shoose Your Resume</h3>
                            <div class="mb-6">
                                <x-input-label for="resume" value="Select from existing resumes:" />
                                {{-- list of resumes --}}
                                <div class="space-y-4">
                                    @forelse ($resumes as $resume)
                                        <div class="flex items-center gap-2">

                                            <input type="radio" name="resume_option" id={{ $resume->id }} value={{ $resume->id }}
                                                @error('resume_option') class="border-red-500"  class="border-gray-600" @enderror />
                                            <x-input-label for="existing_{{ $resume->id }}" class="text-white cursor-pointer">
                                                {{ $resume->filename }}
                                                <span class="text-gray-400 text-sm">(last updated: {{ $resume->updated_at->format('M d, Y') }})</span>
                                            </x-input-label>
                                        </div> 
                                    @empty
                                            <span class="text-gray-400">No existing resumes found. Please upload a new resume.</span>
                                    @endforelse
                                </div>

                            </div>
                        </div>
                        {{-- Upload Your Resume  --}}
                        <div x-data="{ FileName: '' ,  haserror: {{ $errors->has('resume_file') ? 'true' : 'false' }} }">
                            <div class="flex items-center gap-2">
                                <input x-ref="newResumeRadio" type="radio" name="resume_option" id="new_resume" value="new_resume"
                                    @error('resume_option') class="border-red-500"  class="border-gray-600" @enderror >
                                <x-input-label class="text-white cursor-pointer" for="new_resume" value="Upload New Resume:" />
                            </div>
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <label for="new_resume_file" class="block text-white cursor-pointer">
                                        <div class="border-2 border-dashed border-gray-600 rounded-lg p-4 hover:border-blue-500 transition "
                                        :class="{ 'border-blue-500': FileName , 'border-red-500': haserror }">
                                            <input @change="FileName = $event.target.files[0].name; $refs.newResumeRadio.checked = true" type="file" name="resume_file" id="new_resume_file" class="hidden" accept=".pdf" />
                                            <div class="text-center">
                                                <template x-if\="!FileName">
                                                    <p class="text-gray-400"> Click to upload PDF (Max 5MB)</p>
                                                </template>
                                                
                                                <template x-if="FileName">
                                                    <div>
                                                        <p x-text="FileName" class="mt-2 text-blue-400"></p>
                                                        <p class="text-gray-400 text-sm mt-1">Click to change file</p>
                                                    </div>
                                                </template>


                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- submit button --}}
                        <div>
                            <x-primary-button class="w-full">
                                Apply Now
                            </x-primary-button>
                        </div>

                    </form>
                </div>
            </div>

</x-app-layout>