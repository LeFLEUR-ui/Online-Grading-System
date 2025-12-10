<?php
header('Content-Type: application/json');

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (
    !isset($data['old_code'], $data['new_year'], $data['new_term'], $data['new_code'],
           $data['new_title'], $data['new_section'], $data['new_students'])
) {
    error_log("Update failed: Missing required data fields.");
    echo json_encode(['success' => false, 'message' => 'Missing required data fields from the request.']);
    exit;
}

$oldCode = $data['old_code'];
$newYear = $data['new_year'];
$newTerm = $data['new_term'];
$newCode = $data['new_code'];
$newTitle = $data['new_title'];
$newSection = $data['new_section'];
$newStudents = $data['new_students'];
$newProfessor = $data['new_professor'] ?? '';

$dbHost = getenv('DB_SERVER');
$dbUser = getenv('DB_USERNAME');
$dbPass = getenv('DB_PASSWORD');
$dbName = getenv('DB_NAME');
$tableName = getenv('DB_TABLE') ?: 'subjects';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

if ($conn->connect_error) {
    error_log("DB Connection Failed: " . $conn->connect_error);
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

$stmt = $conn->prepare("UPDATE $tableName SET
    year = ?,
    term = ?,
    code = ?,
    title = ?,
    students = ?,
    section = ?,
    professor = ?
    WHERE code = ?"
);

if ($stmt === false) {
    error_log("SQL Prepare Failed: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'SQL prepare failed.']);
    $conn->close();
    exit;
}

$stmt->bind_param("ssssssss", $newYear, $newTerm, $newCode, $newTitle, $newStudents, $newSection, $newProfessor, $oldCode);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Subject updated successfully.']);
    } else {
        error_log("Update Executed, but 0 rows affected for code: " . $oldCode);
        echo json_encode(['success' => false, 'message' => 'No subject found with code ' . htmlspecialchars($oldCode) . ' or data was not changed.']);
    }
} else {
    error_log("SQL Execute Failed: " . $stmt->error);
    echo json_encode(['success' => false, 'message' => 'Update failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
