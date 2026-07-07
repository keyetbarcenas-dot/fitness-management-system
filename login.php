<?php
session_start();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $conn = connect_db();

    // Prepare query
    $stmt = $conn->prepare("SELECT user_id, password_hash, salt FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $hashed_password, $salt);
        $stmt->fetch();

        // ✅ Reapply pepper + salt
        $peppered = hash_hmac("sha256", $password, $pepper);
        $pwd_salted_peppered = $peppered . $salt;

        // ✅ Verify hash
        if (password_verify($pwd_salted_peppered, $hashed_password)) {
            $update_stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
            $update_stmt->bind_param("i", $user_id);
            $update_stmt->execute();
            $update_stmt->close();

            $_SESSION['user_id'] = $user_id;
            $_SESSION['email'] = $email;
            session_regenerate_id(true);

            $_SESSION['flash'] = [
                'icon' => 'success',
                'title' => 'Login Successful!',
                'text' => 'Welcome back to Halo Fitness!',
            ];

            header("Location: dashboard.php");
            exit;
        } else {
            echo "<!DOCTYPE html>
            <html>
            <head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head>
            <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: 'Invalid email or password!',
                    confirmButtonColor: '#6a1b9a'
                }).then(() => {
                    window.location.href = 'index.html';
                });
            </script>
            </body></html>";
            exit;
        }
    } else {
        // User not registered
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            console.error('Login error source: login.php - no matching user record found.');
            Swal.fire({
                icon: 'warning',
                title: 'Account Not Found',
                text: 'Error source: login.php. It looks like you haven’t registered yet, so please sign up first.',
                confirmButtonColor: '#6a1b9a'
            }).then(() => {
                window.location.href = 'index.html';
            });
        </script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: index.html");
    exit;
}
?>
