<table class="w-full border border-gray-300">
    <thead class="bg-gray-200">
        <tr>
            <th>No.</th>
            <th>Employee Name</th>
            <th>Date</th>
            <th>Destination</th>
            <th>Purpose</th>
            <th>Vehicle</th>
            <th>Driver</th>
        </tr>
    </thead>
    <tbody>
        @forelse($approvedOrders as $index => $order)
            <tr class="hover:bg-gray-100">
                <td>{{ $index + 1 + ($approvedOrders->currentPage()-1)*$approvedOrders->perPage() }}</td>
                <td>{{ $order->employee_name }}</td>
                <td>
                    @if($order->date_from === $order->date_to)
                        {{ \Carbon\Carbon::parse($order->date_from)->format('M d, Y') }}
                    @else
                        {{ \Carbon\Carbon::parse($order->date_from)->format('M d, Y') }} -
                        {{ \Carbon\Carbon::parse($order->date_to)->format('M d, Y') }}
                    @endif
                </td>
                <td>{{ $order->destination }}</td>
                <td>{{ $order->purpose }}</td>
                <td>{{ $order->vehicle_plate_no }} <br>
                    <small>{{ $order->means_of_transportation }}</small>
                </td>
                <td>
                    {{-- Do you have a driver column in itineraries? --}}
                    N/A
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">No records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
