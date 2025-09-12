@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Itinerary Details</h1>

    <div class="bg-white p-4 rounded-lg shadow-md">
        <p><strong>Name:</strong> {{ $itinerary->name }}</p>
        <p><strong>Position:</strong> {{ $itinerary->position }}</p>
        <p><strong>Official Station:</strong> {{ $itinerary->official_station }}</p>
        <p><strong>Purpose of Travel:</strong> {{ $itinerary->purpose_of_travel }}</p>
        <p><strong>Date:</strong> {{ $itinerary->date }}</p>
        <p><strong>Destination:</strong> {{ $itinerary->destination }}</p>
        <p><strong>Departure Time:</strong> {{ $itinerary->departure_time }}</p>
        <p><strong>Means of Transportation:</strong> {{ $itinerary->means_of_transportation }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.itineraries.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Back to List
        </a>
    </div>
</div>
@endsection
