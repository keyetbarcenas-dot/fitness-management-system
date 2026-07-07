<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!'); window.location='index.html';</script>";
        exit;
    }

    // Password complexity enforcement
    $errors = [];
    if (strlen($password) < 12) $errors[] = "Password must be at least 12 characters.";
    if (!preg_match('/[A-Z]/', $password)) $errors[] = "Password must contain at least one uppercase letter.";
    if (!preg_match('/[a-z]/', $password)) $errors[] = "Password must contain at least one lowercase letter.";
    if (!preg_match('/[0-9]/', $password)) $errors[] = "Password must contain at least one digit.";
    if (!preg_match('/[^a-zA-Z0-9]/', $password)) $errors[] = "Password must contain at least one special symbol.";
    if ($password !== $confirm) $errors[] = "Passwords do not match!";

    if (!empty($errors)) {
        $msg = implode(' ', $errors);
        echo "<script>alert('" . addslashes($msg) . "'); window.location='index.html';</script>";
        exit;
    }

    $conn = connect_db();

    // Check if email exists
    $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('⚠️ Email already registered! Please log in.'); window.location='index.html';</script>";
        $check->close();
        $conn->close();
        exit;
    }
    $check->close();

    // ✅ Generate a random salt
    $salt = bin2hex(random_bytes(16));

    // ✅ Apply pepper (from config.php)
    $peppered = hash_hmac("sha256", $password, $pepper);

    // ✅ Combine peppered password + salt
    $pwd_salted_peppered = $peppered . $salt;

    // ✅ Hash the final password
    $final_hash = password_hash($pwd_salted_peppered, PASSWORD_DEFAULT);

    // ✅ Insert into database
    $stmt = $conn->prepare("INSERT INTO users (email, password_hash, salt, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $email, $final_hash, $salt);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Registration successful! You can now log in.'); window.location='index.html';</script>";
    } else {
        echo "<script>alert('❌ Registration failed. Please try again.'); window.location='index.html';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: index.html");
    exit;
}
?>
