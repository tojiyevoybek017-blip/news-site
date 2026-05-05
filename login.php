<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Parol: nishon2026 (baza uchun hash qilingan bo'lishi kerak)
        if (password_verify($pass, $row['password'])) {
            $_SESSION['admin_user'] = $row['username'];
            header("Location: dashboard.php");
        } else { $error = "Parol xato!"; }
    } else { $error = "Login topilmadi!"; }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nishon | Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="glass-card">
            <h2>ADMIN KIRISH</h2>
            <form method="POST">
                <input type="text" name="user" placeholder="Login" required>
                <input type="password" name="pass" placeholder="Parol" required>
                <button type="submit">KIRISH</button>
                <?php if(isset($error)) echo "<p style='color:#ef4444'>$error</p>"; ?>
            </form>
        </div>
    </div>
</body>
</html>