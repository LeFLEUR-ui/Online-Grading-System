<?php
session_start();

$host = getenv('DB_SERVER');
$user = getenv('DB_USERNAME');
$pass = getenv('DB_PASSWORD');
$db   = getenv('DB_NAME');

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$action = $_POST['action'] ?? 'login';
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$role     = trim($_POST['role'] ?? '');

if (empty($email) || empty($password) || empty($role)) {
    if ($action === 'register') {
        $_SESSION['register_error'] = "All fields are required.";
    } else {
        $_SESSION['login_error'] = "All fields are required.";
    }
    header("Location: index.php");
    exit;
}

if ($action === 'register') {
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email_address = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['register_error'] = "Email is already registered.";
        header("Location: index.php");
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO admin (email_address, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $password, $role);

    if ($stmt->execute()) {
        $_SESSION['register_success'] = "Registration successful! You can now login.";
    } else {
        $_SESSION['register_error'] = "Failed to register. Please try again.";
    }
    header("Location: index.php");
    exit;

} else {
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email_address = ? AND role = ? LIMIT 1");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($password === $user['password']) {
            $_SESSION['user_id']    = $user['admin_id'];
            $_SESSION['user_email'] = $user['email_address'];
            $_SESSION['user_role']  = $user['role'];

            if ($role === "professor") {
                header("Location: gradesheet.php");
            } else if ($role === "admin") {
                header("Location: gradesheet_admin.php");
            }
            exit;
        } else {
            $_SESSION['login_error'] = "Invalid password.";
            header("Location: index.php");
            exit;
        }
    } else {
        $_SESSION['login_error'] = "Account not found or role mismatch.";
        header("Location: index.php");
        exit;
    }
}

$stmt->close();
$conn->close();
?>
