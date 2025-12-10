<?php

// 1. PREVENT CACHING
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// 2. CONFIG
$SUPABASE_URL = "https://pauthbxhwrrpaqrzsiji.supabase.co";
$SUPABASE_BUCKET = "WebProg";

// 3. GET file_name (fix: trim & urldecode to avoid empty value)
$file_name = isset($_GET['file_name']) ? urldecode(trim($_GET['file_name'])) : '';

if ($file_name === '') {
    http_response_code(400);
    die("Error: file_name is required.");
}

// 4. DB CONNECTION
$conn = new mysqli("localhost", "root", "", "redemptio_academy_db");
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed.");
}

// 5. GET file_path from DB
$stmt = $conn->prepare("
    SELECT file_path 
    FROM subjects_and_files 
    WHERE file_name = ?
    LIMIT 1
");
$stmt->bind_param("s", $file_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    die("File not found in database.");
}

$row = $result->fetch_assoc();
$stmt->close();
$conn->close();

// 6. CLEAN file_path
$file_path = trim($row['file_path'] ?? '', "/ \t\n\r\0\x0B");
$file_path = str_replace("\\", "/", $file_path);

// remove leading WebProg/ if it exists
$file_path = preg_replace("#^WebProg/#i", "", $file_path);

// 7. FINAL PUBLIC URL format
$public_url = "{$SUPABASE_URL}/storage/v1/object/public/{$SUPABASE_BUCKET}/{$file_path}";

// 8. REDIRECT browser to real file
header("Location: {$public_url}");
exit;
