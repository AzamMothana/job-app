<button {{ $attributes->merge(['type' => 'submit', 'class' => 'justify-center bg-gradient-to-r from-indigo-800 to-rose-700 text-white py-2 px-4 rounded-lg hover:from-indigo-700 hover:to-rose-600 transition duration-300']) }}>
    {{ $slot }}
</button>
