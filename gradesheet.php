<?php
session_start();

// Allow only PROFESSOR role
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'professor') {
    header("Location: index.php");
    exit;
}

// Get logged-in user email
$admin_email = $_SESSION['user_email'] ?? 'User Email Not Found';

// Set home button link
$home_link = "gradesheet.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redemptio Academy</title>
    
    <meta name="application-name" content="Redemptio Academy Management System">
    <meta name="description" content="A dynamic frontend interface for academic subject and gradesheet management, featuring real-time updates and Bootstrap modals for user actions.">
    <meta name="keywords" content="Gradesheet, Subject Management, Dynamic Table, JavaScript, Bootstrap 5, CRUD, Grade Calculation">
    <meta name="author" content="Fabricante, Marvin Russel Y. - BSCS501">

    <meta name="feature-1" content="Dynamic Gradesheet: Allows adjustment of Quiz/Activity columns.">
    <meta name="feature-2" content="Weighted Grade Calculation: Quiz (20%), Activity (30%), Exam (50%) with 50/50 period split.">
    <meta name="feature-3" content="Subject Table Management: Includes real-time row deletion.">
    <meta name="feature-4" content="Subject Edit Logic: Populates and updates table rows via modal.">
    <meta name="feature-5" content="Confirmation Modals: Custom Bootstrap modals used for Delete and Update actions.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/index.css">
    
    <style>
        .navbar {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Subtle shadow for definition */
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container-fluid px-5">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo htmlspecialchars($home_link); ?>" style="font-weight: 700; color: #0d6efd;">
                Redemptio Academy
            </a>

            <div class="d-flex align-items-center">
                
                <a class="nav-link me-4" href="<?php echo htmlspecialchars($home_link); ?>" style="font-weight: 500; color: #0d6efd;">
                    Home
                </a>
                <span class="navbar-text me-3 text-muted" style="font-size: 0.9rem;">
                    <strong><?php echo htmlspecialchars($admin_email); ?></strong>
                </span>
                
                <button 
                    type="button" 
                    class="btn btn-outline-danger" 
                    data-bs-toggle="modal" 
                    data-bs-target="#logoutConfirmModal"
                >
                    Logout
                </button>
            </div>
        </div>
    </nav>
    <div class="container-fluid px-5 py-5 flex-grow-1">
        <?php include_once 'partials/tables/subjectTable.php';?>
    </div>

    <div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="logoutConfirmModalLabel">Confirm Logout</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Are you sure you want to log out of Redemptio Academy Management System?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            
            <a href="logout.php" class="btn btn-danger">Yes, Logout</a>
          </div>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
</body>
</html>
