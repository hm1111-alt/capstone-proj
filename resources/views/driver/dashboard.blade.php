<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-yellow-600 leading-tight">
            {{ __('Driver Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-yellow-600">Welcome, Driver!</h3>
                <p class="mt-2 text-gray-600">You are logged in as a driver in the CLSU Motorpool Information System.</p>
            </div>
        </div>
    </div>
</x-app-layout>
