http://redemptioacademywebprog.great-site.net/redemptioacademy/index.php

Members:
BSCS 501
Basagre, John Paul
Blanca, Kelvin
Fabricante, Marvin Russel
Macapanas, Tyron James
Rosal, Mark Jason

Thank you sir!!t<?php
header('Content-Type: application/json');

$SUPABASE_URL = getenv('SUPABASE_URL');
$SUPABASE_KEY = getenv('SUPABASE_KEY'); 
$BUCKET_NAME = getenv('SUPABASE_BUCKET_NAME'); 

define('DB_SERVER', getenv('DB_SERVER'));
define('DB_USERNAME', getenv('DB_USERNAME')); 
define('DB_PASSWORD', getenv('DB_PASSWORD'));
define('DB_NAME', getenv('DB_NAME'));

function getDbConnection() {
    if (!DB_SERVER || !DB_USERNAME || !DB_PASSWORD || !DB_NAME) {
        error_log('Database configuration missing from environment variables.');
        echo json_encode(['success' => false, 'message' => 'Database configuration error.']);
        exit;
    }

    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    if ($conn->connect_error) {
        error_log('MySQL Connection Failed: ' . $conn->connect_error);
        echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
        exit;
    }
    return $conn;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (isset($data['code']) && isset($data['title'])) {
    $conn = getDbConnection();
    
    $subject_code = $data['code'] ?? '';
    $subject_title = $data['title'] ?? '';
    $academic_year = $data['year'] ?? '';
    $academic_term = $data['term'] ?? '';
    $subject_section = $data['section'] ?? '';
    $total_students = $data['students'] ?? 0;
    $professor_name = $data['professor'] ?? null; 

    $sql = "INSERT INTO subjects_and_files (
        subject_code, 
        subject_title, 
        academic_year, 
        academic_term, 
        subject_section, 
        total_students, 
        professor_name
    ) VALUES (?, ?, ?, ?, ?, ?, ?)";
            
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        $conn->close();
        error_log('MySQL Prepare Statement Failed: ' . $conn->error);
        echo json_encode(['success' => false, 'message' => 'SQL prepare error for subject insertion.']);
        exit;
    }
    
    $stmt->bind_param(
        "sssssis", 
        $subject_code, 
        $subject_title, 
        $academic_year, 
        $academic_term, 
        $subject_section, 
        $total_students, 
        $professor_name
    ); 

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Subject created and saved to database successfully.']);
    } else {
        error_log('MySQL Subject Execute Failed: ' . $stmt->error);
        echo json_encode(['success' => false, 'message' => 'Error saving subject: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

if (!isset($_FILES['excelFile']) || $_FILES['excelFile']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded or an upload error occurred.']);
    exit;
}

if (!$SUPABASE_URL || !$SUPABASE_KEY || !$BUCKET_NAME) {
    echo json_encode(['success' => false, 'message' => 'Supabase configuration missing. Cannot proceed with file upload.']);
    exit;
}

$file = $_FILES['excelFile'];
$fileName = basename($file['name']);
$subject_code_from_filename = strtoupper(pathinfo($fileName, PATHINFO_FILENAME)); 
$filePathInBucket = 'uploads/' . $fileName; 
$fileContent = file_get_contents($file['tmp_name']);

$url = $SUPABASE_URL . '/storage/v1/object/' . $BUCKET_NAME . '/' . $filePathInBucket;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_POSTFIELDS, $fileContent);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $SUPABASE_KEY,
    'Content-Type: ' . $file['type'],
    'X-Upsert: true',
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code >= 200 && $http_code < 300) {
    $conn = getDbConnection();

    $stmt = $conn->prepare("
        UPDATE subjects_and_files 
        SET 
            file_name = ?, 
            file_path = ?, 
            file_uploaded_at = CURRENT_TIMESTAMP 
        WHERE subject_code = ?
    ");
    
    if ($stmt === false) {
        $conn->close();
        error_log('MySQL Prepare Statement Failed for file update: ' . $conn->error);
        echo json_encode([
            'success' => true,
            'message' => 'File uploaded successfully to Supabase, but metadata save failed.',
            'storagePath' => $filePathInBucket
        ]);
        exit;
    }
    
    $stmt->bind_param("sss", $fileName, $filePathInBucket, $subject_code_from_filename);

    if ($stmt->execute()) {
        $message = 'File uploaded to Supabase and subject metadata updated successfully!';
        $finalSuccess = true;
    } else {
        error_log('MySQL Execute Failed for file update: ' . $stmt->error);
        $message = 'File uploaded successfully to Supabase, but failed to update subject metadata in MySQL database.';
        $finalSuccess = true; 
    }

    $stmt->close();
    $conn->close();

    echo json_encode([
        'success' => $finalSuccess,
        'message' => $message,
        'storagePath' => $filePathInBucket
    ]);

} else {
    $response_data = json_decode($response, true);
    $error_message = $response_data['message'] ?? 'Supabase Storage error (HTTP ' . $http_code . ').';
    echo json_encode(['success' => false, 'message' => 'Supabase upload failed: ' . $error_message]);
}
