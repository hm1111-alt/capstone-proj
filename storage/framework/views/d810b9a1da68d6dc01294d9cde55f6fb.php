<!-- View Trip Ticket Modal -->
<div class="modal fade" id="viewTripTicketModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content rounded-3 shadow-sm border-0">
      
      <!-- Header -->
         <div class="modal-header d-flex align-items-center" style="background-color:#006400; color:white;">
        <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="CLSU Logo" style="height:25px; margin-right:10px;">
        <h5 class="modal-title fw-bold mb-0 flex-grow-1">Trip Ticket Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      
      <!-- Body -->
      <div class="modal-body py-3">
        <table class="table table-borderless mb-0" style="font-size: 14px;">
          <tbody>
            <tr><th class="text-start text-muted" style="width:35%;">Trip Ticket No.:</th><td id="viewTTId">-</td></tr>
            <tr><th class="text-start text-muted">Driver:</th><td id="viewTTDriver">-</td></tr>
            <tr><th class="text-start text-muted">Passengers:</th><td id="viewTTPassengers">-</td></tr>
            <tr><th class="text-start text-muted">Vehicle:</th><td id="viewTTVehicle">-</td></tr>
            <tr><th class="text-start text-muted">Purpose:</th><td id="viewTTPurpose">-</td></tr>
            <tr><th class="text-start text-muted">Destination:</th><td id="viewTTDestination">-</td></tr>
            <tr><th class="text-start text-muted">Date:</th><td id="viewTTDate">-</td></tr>
            <tr><th class="text-start text-muted">Status:</th><td id="viewTTStatus">-</td></tr>
          </tbody>
        </table>
      </div>
      
      <!-- Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
      
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const viewButtons = document.querySelectorAll('.view-btn');
    const modalEl = document.getElementById('viewTripTicketModal');
    const modal = new bootstrap.Modal(modalEl);

    viewButtons.forEach(button => {
        button.addEventListener('click', function(e){
            e.preventDefault();

            fetch(this.href)
                .then(res => res.json())
                .then(data => {
                    // Populate modal fields
                    document.getElementById('viewTTId').textContent = data.id;
                    document.getElementById('viewTTDriver').textContent = data.driver_name ?? '-';
                    document.getElementById('viewTTPassengers').textContent = data.passengers ?? '-';
                    document.getElementById('viewTTVehicle').textContent = (data.vehicle_brand && data.vehicle_model && data.vehicle_plate) ? `${data.vehicle_brand} ${data.vehicle_model} - ${data.vehicle_plate}` : '-';
                    document.getElementById('viewTTPurpose').textContent = data.purpose ?? '-';
                    document.getElementById('viewTTDestination').textContent = data.destination ?? '-';

                    // Date formatting
                    let fromDate = data.date_from ? new Date(data.date_from).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '-';
                    let toDate = data.date_to ? new Date(data.date_to).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '-';
                    document.getElementById('viewTTDate').textContent = (fromDate === toDate) ? fromDate : `${fromDate} - ${toDate}`;

                    document.getElementById('viewTTStatus').textContent = data.status ?? '-';

                    modal.show();
                })
                .catch(err => console.error('Error fetching trip ticket:', err));
        });
    });
});
</script>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/trip_ticket/view_modal.blade.php ENDPATH**/ ?>