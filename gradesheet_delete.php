<?php
header('Content-Type: application/json');

$SUPABASE_URL = getenv('SUPABASE_URL'); 
$SUPABASE_SERVICE_KEY = getenv('SUPABASE_SERVICE_KEY'); 
$SUPABASE_BUCKET = getenv('SUPABASE_BUCKET'); 

$db_config = [
    'host' => getenv('DB_SERVER'),
    'db_name' => getenv('DB_NAME'),
    'user' => getenv('DB_USERNAME'),
    'pass' => getenv('DB_PASSWORD'),
    'charset' => 'utf8mb4'
];

function connect_db_delete($config) {
    $dsn = "mysql:host={$config['host']};dbname={$config['db_name']};charset={$config['charset']}";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
        return new PDO($dsn, $config['user'], $config['pass'], $options);
    } catch (\PDOException $e) {
        error_log("Database connection failed for deletion: " . $e->getMessage());
        return null;
    }
}

$file_path = $_POST['file_path'] ?? '';

if (empty($file_path)) {
    echo json_encode(['success' => false, 'message' => 'File path not provided for deletion.']);
    exit;
}

$delete_url = "{$SUPABASE_URL}/storage/v1/object/{$SUPABASE_BUCKET}";
$delete_body = json_encode(['prefixes' => [$file_path]]);

$ch = curl_init($delete_url);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
curl_setopt($ch, CURLOPT_POSTFIELDS, $delete_body);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer {$SUPABASE_SERVICE_KEY}",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_status !== 200) {
    $response_data = json_decode($response, true);
    $error_message = $response_data['message'] ?? 'Unknown Supabase Storage error.';
    error_log("Supabase deletion failed for file '{$file_path}'. Status: {$http_status}");
    echo json_encode(['success' => false, 'message' => "Failed to delete file from Supabase Storage: {$error_message}"]);
    exit;
}

$pdo = connect_db_delete($db_config);

if ($pdo) {
    try {
        $sql = "UPDATE subjects_and_files SET file_name = NULL, file_path = NULL, file_uploaded_at = NULL WHERE file_path = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$file_path]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'File deleted from Supabase and metadata cleared successfully.']);
        } else {
            echo json_encode(['success' => true, 'message' => 'File deleted from Supabase, but no corresponding database record was found/updated.']);
        }
    } catch (\PDOException $e) {
        error_log("Database update failed after Supabase deletion: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'File deleted from Supabase, but database update failed: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Database connection failed for metadata update.']);
}
?>
