<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';
$bg = $theme === 'dark' ? '#000' : '#fff';
$color = $theme === 'dark' ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body style="background:<?php echo $bg; ?>; color:<?php echo $color; ?>">

<div class="card">
    <h2>Welcome <?php echo $_SESSION['student_name']; ?> 🎓</h2>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="preference.php">Theme</a>
        <a href="logout.php">Logout</a>
    </nav>

    <p style="text-align:center;">
        You are successfully logged in.
    </p>
</div>

</body>
</html>
