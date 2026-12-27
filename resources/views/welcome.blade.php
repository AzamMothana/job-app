<x-main-layout title="Shaghalni - find your dream job">
   
    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 1000)" >
        <div class="inline-flex items-center mb-2" x-cloak x-show="show" x-transition:enter="transition ease-out duration-1000"
             x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 scale-100">
            <h4 class="text-sm text-white/60 rounded-full bg-white/10 px-3 py-1 w-fit">shaghalni</h4>
        </div>
    </div>

    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 1000)" >
        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-1000"
             x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 scale-100">
            <h1 class="text-4xl sm:text-6xl md:text-8xl font-bold mb-6 tracking-tight">
             <span class="text-white">Find your</span> <br>
             <span class="text-white/60 font-serif italic">Dream job</span>
            </h1>
        </div>
    </div>

    <div class="mb-6" x-data="{ show: false }" x-init="setTimeout(() => show = true, 1000)" >
        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-1000"
             x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 scale-100">
                <p>connect with top employers, and find exciting career opportunities</p>            
        </div>
    </div>

    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 1000)" >
        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-1000"
             x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 scale-100">
                <a href="{{ route('register') }}" class="text-white bg-white/10 py-2 px-4 mr-3 rounded-lg">
                    Create An Account
                </a>
                <a href="{{ route('login') }}" class="inline-block bg-gradient-to-r from-indigo-800 to-rose-700 text-white font-bold py-2 px-4 rounded-lg hover:bg-white/10 transition duration-300">
                    Login
                </a>
            </div>
    </div>

</x-main-layout>