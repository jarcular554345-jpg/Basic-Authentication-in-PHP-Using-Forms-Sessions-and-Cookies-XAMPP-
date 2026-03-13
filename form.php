<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];

    if (empty($name) || empty($email)) {
        $error = "All fields are required!";
    } else {

        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        setcookie("username", $name, time() + 3600);

        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Form</title>
</head>

<body>

<h2>Login Form</h2>

<?php
if(isset($error)){
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST">

Name:<br>
<input type="text" name="name"><br><br>

Email:<br>
<input type="email" name="email"><br><br>

<button type="submit">Submit</button>

</form>

</body>
</html>