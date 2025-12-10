<?php
if (session_status() == PHP_SESSION_NONE) session_start();

$required_role = 'admin';
$home_link = 'index.php';
$logout_link = 'logout.php';
$admin_email = $_SESSION['user_email'] ?? 'admin@example.com';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $required_role) {
    http_response_code(403);
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head><meta charset='UTF-8'><title>Access Denied</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'></head>
    <body>
        <div class='container py-5'>
            <div class='alert alert-danger text-center'>
                <h4 class='alert-heading'>Access Denied (403)</h4>
                <p>You must be logged in as <strong>admin</strong> to access this page.</p>
                <hr>
                <a href='login.php' class='btn btn-primary'>Go to Login Page</a>
            </div>
        </div>
    </body></html>";
    exit;
}

$db_config = [
    'host' => getenv('DB_SERVER'),
    'db_name' => getenv('DB_NAME'),
    'user' => getenv('DB_USERNAME'),
    'pass' => getenv('DB_PASSWORD'),
    'charset' => 'utf8mb4'
];

function connect_db($config) {
    $dsn = "mysql:host={$config['host']};dbname={$config['db_name']};charset={$config['charset']}";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
        return new PDO($dsn, $config['user'], $config['pass'], $options);
    } catch (\PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}

function get_unique_column_values(PDO $pdo, $column) {
    try {
        $stmt = $pdo->query("SELECT DISTINCT `{$column}` FROM subjects_and_files WHERE file_name IS NOT NULL ORDER BY `{$column}`");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (\PDOException $e) {
        error_log("SQL query failed for filters: " . $e->getMessage());
        return [];
    }
}

function fetch_all_gradesheets(PDO $pdo) {
    try {
        $sql = "SELECT academic_year, academic_term, subject_code, subject_section, professor_name, file_name, file_path, file_uploaded_at 
                FROM subjects_and_files 
                WHERE file_name IS NOT NULL
                ORDER BY file_uploaded_at DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    } catch (\PDOException $e) {
        error_log("SQL query failed for initial load: " . $e->getMessage());
        return [];
    }
}

function generate_options($data_array, $selected_value) {
    foreach ($data_array as $value) {
        $is_selected = ($value === $selected_value) ? 'selected' : '';
        echo "<option value=\"" . htmlspecialchars($value) . "\" $is_selected>" . htmlspecialchars($value) . "</option>";
    }
}

$pdo = connect_db($db_config);
$db_error = ($pdo === null);

if (!$db_error) {
    $years = get_unique_column_values($pdo, 'academic_year');
    $terms = get_unique_column_values($pdo, 'academic_term');
    $subjects = get_unique_column_values($pdo, 'subject_code');
    $sections = get_unique_column_values($pdo, 'subject_section');
    $professors = get_unique_column_values($pdo, 'professor_name');
    $filtered_gradesheets = fetch_all_gradesheets($pdo);
} else {
    $years = $terms = $subjects = $sections = $professors = [];
    $filtered_gradesheets = [];
}

$selected_year = $_GET['year'] ?? 'All';
$selected_term = $_GET['term'] ?? 'All';
$selected_subject = $_GET['subject_code'] ?? 'All';
$selected_section = $_GET['section'] ?? 'All';
$selected_professor = $_GET['professor'] ?? 'All';

if (isset($_GET['ajax']) && $_GET['ajax'] === 'filter') {
    require 'gradesheet_filter.php';
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gradesheet Archive (Admin)</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
body { background-color: #f8f9fa; }
.card { margin-top: 20px; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow-sm">
    <div class="container-fluid px-5">
        <a class="navbar-brand d-flex align-items-center" href="<?= htmlspecialchars($home_link) ?>" style="font-weight: 700; color: #0d6efd;">
            <i class="bi bi-box-archive me-2"></i> Redemptio Academy Archive
        </a>
        <div class="d-flex align-items-center">
            <a class="nav-link me-4" href="<?= htmlspecialchars($home_link) ?>" style="font-weight: 500; color: #0d6efd;">Home</a>
            <span class="navbar-text me-3 text-muted" style="font-size: 0.9rem;">
                <strong><i class="bi bi-person-fill"></i> <?= htmlspecialchars($admin_email) ?></strong>
            </span>
            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#logoutConfirmModal">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </div>
    </div>
</nav>

<div class="container py-4">
    <header class="mb-4">
        <h1 class="text-primary">Gradesheet Archive (Admin)</h1>
        <p class="lead">Search, retrieve, and manage uploaded Excel gradesheets.</p>
        <div class="alert alert-warning p-2 small">
            <strong>Current User Role:</strong> <?= htmlspecialchars($_SESSION['user_role']) ?>
        </div>
    </header>

    <?php if ($db_error): ?>
        <div class="alert alert-danger">**Error:** Could not connect to the database.</div>
    <?php endif; ?>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <h5 class="card-title text-secondary mb-3">Search Filters</h5>
            <form id="filterForm" method="GET" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Year</label>
                    <select class="form-select" name="year" <?= $db_error ? 'disabled' : '' ?>>
                        <option value="All" <?= $selected_year === 'All' ? 'selected' : '' ?>>All</option>
                        <?php generate_options($years, $selected_year); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Term</label>
                    <select class="form-select" name="term" <?= $db_error ? 'disabled' : '' ?>>
                        <option value="All" <?= $selected_term === 'All' ? 'selected' : '' ?>>All</option>
                        <?php generate_options($terms, $selected_term); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Subject Code</label>
                    <select class="form-select" name="subject_code" <?= $db_error ? 'disabled' : '' ?>>
                        <option value="All" <?= $selected_subject === 'All' ? 'selected' : '' ?>>All</option>
                        <?php generate_options($subjects, $selected_subject); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Section</label>
                    <select class="form-select" name="section" <?= $db_error ? 'disabled' : '' ?>>
                        <option value="All" <?= $selected_section === 'All' ? 'selected' : '' ?>>All</option>
                        <?php generate_options($sections, $selected_section); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Professor</label>
                    <select class="form-select" name="professor" <?= $db_error ? 'disabled' : '' ?>>
                        <option value="All" <?= $selected_professor === 'All' ? 'selected' : '' ?>>All</option>
                        <?php generate_options($professors, $selected_professor); ?>
                    </select>
                </div>
                <div class="col-12 d-flex justify-content-start pt-3">
                    <button type="submit" class="btn btn-primary me-2" <?= $db_error ? 'disabled' : '' ?>>Search</button>
                    <button type="button" class="btn btn-outline-secondary" id="resetButton" <?= $db_error ? 'disabled' : '' ?>>Reset</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div id="resultsContainer">
                <h5 class="card-title text-secondary mb-3">Gradesheets Found (<?= count($filtered_gradesheets); ?>)</h5>
                <?php if (empty($filtered_gradesheets) && !$db_error): ?>
                    <div class="alert alert-info">No gradesheets found.</div>
                <?php elseif (!$db_error): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Year</th>
                                    <th>Term</th>
                                    <th>Subject Code</th>
                                    <th>Section</th>
                                    <th>Instructor</th>
                                    <th>File Name</th>
                                    <th>Date Uploaded</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($filtered_gradesheets as $sheet): ?>
                                <tr>
                                    <td><?= htmlspecialchars($sheet['academic_year']); ?></td>
                                    <td><?= htmlspecialchars($sheet['academic_term']); ?></td>
                                    <td><?= htmlspecialchars($sheet['subject_code']); ?></td>
                                    <td><?= htmlspecialchars($sheet['subject_section']); ?></td>
                                    <td><?= htmlspecialchars($sheet['professor_name']); ?></td>
                                    <td><?= htmlspecialchars($sheet['file_name']); ?></td>
                                    <td><?= date('m/d/Y', strtotime($sheet['file_uploaded_at'])); ?></td>
                                    <td>
                                        <a href="download.php?file_name=<?= urlencode($sheet['file_name']); ?>" class="btn btn-sm btn-success me-1" title="Download">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger remove-row" data-file-name="<?= htmlspecialchars($sheet['file_name']); ?>" data-file-path="<?= htmlspecialchars($sheet['file_path']); ?>">
                                            <i class="bi bi-x-circle-fill"></i> Remove
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Logout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to log out?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="<?= htmlspecialchars($logout_link); ?>" class="btn btn-danger">Logout Now</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('resetButton').addEventListener('click', () => {
    document.querySelectorAll('select').forEach(s => s.value = 'All');
    document.getElementById('filterForm').submit();
});
</script>
</body>
</html>
