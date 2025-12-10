<?php
$db_config = [
    'host' => getenv('DB_SERVER'),
    'db_name' => getenv('DB_NAME'),
    'user' => getenv('DB_USERNAME'),
    'pass' => getenv('DB_PASSWORD'),
    'charset' => 'utf8mb4'
];

if (!function_exists('connect_db_filter')) {
    function connect_db_filter($config) {
        $dsn = "mysql:host={$config['host']};dbname={$config['db_name']};charset={$config['charset']}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        try {
            return new PDO($dsn, $config['user'], $config['pass'], $options);
        } catch (\PDOException $e) {
            error_log("Database connection failed in filter script: " . $e->getMessage());
            http_response_code(500);
            die('<div class="alert alert-danger" role="alert">Database connection error for filtering. Check server logs.</div>');
        }
    }
}

function fetch_filtered_gradesheets(PDO $pdo, array $filters) {
    $where_clauses = ["file_name IS NOT NULL"];
    $params = [];
    $sql = "SELECT subject_code, academic_year, academic_term, subject_section, professor_name, file_name, file_path, file_uploaded_at 
            FROM subjects_and_files";

    if ($filters['year'] !== 'All') { $where_clauses[] = "academic_year = :year"; $params[':year'] = $filters['year']; }
    if ($filters['term'] !== 'All') { $where_clauses[] = "academic_term = :term"; $params[':term'] = $filters['term']; }
    if ($filters['subject_code'] !== 'All') { $where_clauses[] = "subject_code = :subject_code"; $params[':subject_code'] = $filters['subject_code']; }
    if ($filters['section'] !== 'All') { $where_clauses[] = "subject_section = :section"; $params[':section'] = $filters['section']; }
    if ($filters['professor'] !== 'All') { $where_clauses[] = "professor_name = :professor"; $params[':professor'] = $filters['professor']; }

    if (!empty($where_clauses)) { $sql .= " WHERE " . implode(" AND ", $where_clauses); }
    $sql .= " ORDER BY file_uploaded_at DESC";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (\PDOException $e) {
        error_log("SQL query failed during filtering: " . $e->getMessage());
        return []; 
    }
}

$filters = [
    'year' => $_GET['year'] ?? 'All',
    'term' => $_GET['term'] ?? 'All',
    'subject_code' => $_GET['subject_code'] ?? 'All',
    'section' => $_GET['section'] ?? 'All',
    'professor' => $_GET['professor'] ?? 'All',
];

$pdo = connect_db_filter($db_config);
$filtered_gradesheets = fetch_filtered_gradesheets($pdo, $filters);

$is_all_default = 
    $filters['year'] === 'All' && 
    $filters['term'] === 'All' && 
    $filters['subject_code'] === 'All' && 
    $filters['section'] === 'All' && 
    $filters['professor'] === 'All';
?>
<h5 class="card-title text-secondary mb-3">Gradesheets Found (<?= count($filtered_gradesheets); ?>)</h5>

<?php if (empty($filtered_gradesheets)): ?>
    <div class="alert alert-info" role="alert">
        No gradesheets found matching the current criteria.
        <?php if (!$is_all_default): ?>
            Please refine your search or use the Reset button.
        <?php endif; ?>
    </div>
<?php else: ?>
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
                            <a href="download.php?file_name=<?= urlencode($sheet['file_name']); ?>" 
                               class="btn btn-sm btn-success me-1" 
                               title="Download">
                                <i class="bi bi-download"></i>
                            </a>
                            <button type="button" 
                                class="btn btn-sm btn-danger remove-row"
                                data-file-name="<?= htmlspecialchars($sheet['file_name']); ?>"
                                data-file-path="<?= htmlspecialchars($sheet['file_path']); ?>"
                                title="Remove/Delete Gradesheet">
                                <i class="bi bi-x-circle-fill"></i> Remove
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
