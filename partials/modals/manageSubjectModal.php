<div class="modal fade" id="manageSubjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header pt-4 border-bottom-0">
                <h5 class="modal-title fw-bold text-center w-100" id="manage-modal-title">Manage Subject Records</h5>
            </div>
            <div class="modal-body px-4 pb-4">
                <p class="text-muted text-center mb-4">Update the gradesheet data for <span class="fw-semibold text-dark" id="current-managed-subject">[Subject Title]</span>.</p>

                <div class="p-4 border-2 border-dashed border-gray-300 rounded-lg text-center bg-gray-50 mb-4">
                    <i class="fas fa-file-excel fa-3x text-success mb-3"></i>
                    <h6 class="fw-bold mb-2">Upload Gradesheet Excel File</h6>
                    <p class="text-sm text-muted mb-3">Drag and drop your Excel file here, or click to browse. (.xlsx, .xls)</p>
                    
                    <!-- Hidden file input linked to the button below -->
                    <input type="file" id="excel-upload-input" accept=".xlsx, .xls" class="d-none">
                    <button id="trigger-upload" class="btn btn-outline-success btn-sm fw-semibold">Browse Files</button>
                </div>

                <ul class="list-group mb-4">
                    <li class="list-group-item d-flex justify-content-between align-items-center text-sm">
                        Total Students
                        <span class="badge bg-primary rounded-pill" id="managed-student-count">0</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center text-sm">
                        Last Updated
                        <span class="text-muted" id="managed-last-updated">N/A</span>
                    </li>
                </ul>

                <button type="button" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm"
                    id="simulate-upload-button"
                    data-bs-dismiss="modal">
                    Simulate Update & Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
    const triggerButton = document.getElementById('trigger-upload');
    const fileInput = document.getElementById('excel-upload-input');

    // 1. Link the visible button to the hidden input
    triggerButton.addEventListener('click', function() {
        // Programmatically "clicks" the hidden file input,
        // which opens the file manager dialog.
        fileInput.click();
    });

    // 2. Handle the file selection once the user chooses a file
    fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            // This is where you would process the file, e.g., display its name,
            // or initiate the upload to the server (as detailed in the previous response).
            console.log(`File selected: ${file.name} (${(file.size / 1024).toFixed(2)} KB)`);
            
            // Example of showing the selected file's name/status:
            triggerButton.textContent = `Selected: ${file.name}`;
            
            // Initiate the server upload here...
            // uploadFileToServer(file); 
        }
    });
});
</script>