<!-- View Itinerary Modal -->
<div class="modal fade" id="viewItineraryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content rounded-3 shadow-sm border-0">
      
      <!-- Header -->
   <div class="modal-header d-flex align-items-center" style="background-color:#006400; color:white;">
        <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="CLSU Logo" style="height:25px; margin-right:10px;">
        <h5 class="modal-title fw-bold mb-0 flex-grow-1">Itinerary Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      
      <!-- Body -->
      <div class="modal-body py-3">
        <table class="table table-borderless mb-0" style="font-size: 14px;">
          <tbody>
            <tr><th class="text-start text-muted" style="width:35%;">Itinerary No.:</th><td id="viewId">-</td></tr>
            <tr><th class="text-start text-muted">Driver:</th><td id="viewDriver">-</td></tr>
            <tr><th class="text-start text-muted">Vehicle:</th><td id="viewVehicle">-</td></tr>
            <tr><th class="text-start text-muted">Purpose:</th><td id="viewPurpose">-</td></tr>
            <tr><th class="text-start text-muted">Destination:</th><td id="viewDestination">-</td></tr>
            <tr><th class="text-start text-muted">Date From:</th><td id="viewDateFrom">-</td></tr>
            <tr><th class="text-start text-muted">Date To:</th><td id="viewDateTo">-</td></tr>
            <tr><th class="text-start text-muted">Status:</th><td id="viewStatus">-</td></tr>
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
    const modalEl = document.getElementById('viewItineraryModal');
    const modal = new bootstrap.Modal(modalEl);

    viewButtons.forEach(button => {
        button.addEventListener('click', function(e){
            e.preventDefault();

            fetch(this.href)
                .then(res => res.json())
                .then(data => {
                    // Populate modal fields
                    document.getElementById('viewId').textContent = data.id;
                    document.getElementById('viewDriver').textContent = data.driver_name ?? '-';
                    document.getElementById('viewVehicle').textContent = (data.vehicle_model && data.vehicle_plate) ? data.vehicle_model + ' - ' + data.vehicle_plate : '-';
                    document.getElementById('viewPurpose').textContent = data.purpose;
                    document.getElementById('viewDestination').textContent = data.destination;
                    document.getElementById('viewDateFrom').textContent = new Date(data.date_from).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    document.getElementById('viewDateTo').textContent = new Date(data.date_to).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    document.getElementById('viewStatus').textContent = data.status;

                    modal.show();
                });
        });
    });
});
</script>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/admin/itineraries/view_modal.blade.php ENDPATH**/ ?>