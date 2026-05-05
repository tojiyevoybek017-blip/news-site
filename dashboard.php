<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nishon | Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div style="display: flex;">
        <!-- Sidebar -->
        <div style="width: 250px; background: rgba(0,0,0,0.3); height: 100vh; padding: 20px; border-right: 1px solid var(--glass-border);">
            <h3>NISHON ADMIN</h3>
            <hr style="opacity: 0.1;">
            <p><i class="fas fa-home"></i> Bosh sahifa</p>
            <p><i class="fas fa-database"></i> SQL Baza</p>
            <p><i class="fas fa-users"></i> iVMS Davomat</p>
            <a href="logout.php" style="color: #ef4444; text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Chiqish</a>
        </div>

        <!-- Main Content -->
        <div style="flex: 1; padding: 40px;">
            <h1>Xush kelibsiz, Admin!</h1>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                <div class="glass-card">
                    <h4>Server</h4>
                    <p style="color: #22c55e;">On-line</p>
                </div>
                <div class="glass-card">
                    <h4>Sorovlar</h4>
                    <p>1,243 ta</p>
                </div>
                <div class="glass-card">
                    <h4>Tizim vaqti</h4>
                    <p><?php echo date("H:i"); ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>