<?php
session_start();

if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>

<body>

<h2>Dashboard</h2>

<p>Welcome: <?php echo $_SESSION['name']; ?></p>
<p>Email: <?php echo $_SESSION['email']; ?></p>

<?php
if(isset($_COOKIE['username'])){
    echo "<p>Cookie Value: " . $_COOKIE['username'] . "</p>";
}
?>

<br>

<a href="logout.php">Logout</a>

</body>
</html>