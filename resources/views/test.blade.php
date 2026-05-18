<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Halaman Test
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1>Selamat Datang di Halaman Test</h1>
                    <p>Halo, {{ Auth::user()->name }} ({{ Auth::user()->role }})</p>

                    <div class="mt-6">
                        <!-- Menu Reset Password -->
                        <a href="{{ route('profile.update') }}" 
                           class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-sm font-medium">
                            🔑 Reset Password
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>