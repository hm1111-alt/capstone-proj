@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Itineraries</h1>

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-green-600 text-white">
                <tr>
                    <th class="px-4 py-2">#</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Position</th>
                    <th class="px-4 py-2">Official Station</th>
                    <th class="px-4 py-2">Purpose of Travel</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Destination</th>
                    <th class="px-4 py-2">Departure Time</th>
                    <th class="px-4 py-2">Means of Transportation</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($itineraries as $index => $itinerary)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2">{{ $itinerary->name }}</td>
                        <td class="px-4 py-2">{{ $itinerary->position }}</td>
                        <td class="px-4 py-2">{{ $itinerary->official_station }}</td>
                        <td class="px-4 py-2">{{ $itinerary->purpose_of_travel }}</td>
                        <td class="px-4 py-2">{{ $itinerary->date }}</td>
                        <td class="px-4 py-2">{{ $itinerary->destination }}</td>
                        <td class="px-4 py-2">{{ $itinerary->departure_time }}</td>
                        <td class="px-4 py-2">{{ $itinerary->means_of_transportation }}</td>
                        <td class="px-4 py-2">
                            <div class="flex space-x-2">
                               <a href="{{ route('admin.itineraries.excelTemplate', $itinerary->id ) }}"
                                    class="bg-yellow-600 text-white px-3 py-1 rounded">
                                    Download Excel Template
                                </a>
                                <a href="{{ route('admin.itineraries.downloadPdf', $itinerary->id) }}"
                                   class="bg-blue-600 text-white px-3 py-1 rounded">
                                   Download
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
