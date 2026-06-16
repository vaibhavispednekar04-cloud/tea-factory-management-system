<?php
include 'dal/dal_db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $con->query($query);
    
    if ($result->num_rows > 0) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tea Factory Login</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="w3-display-container w3-light-grey" style="height:100vh;">
    <div class="w3-display-middle w3-card w3-white w3-round-large" style="width: 350px; padding: 20px; text-align: center;">
        <h2 class="w3-text-green"><i class="fas fa-mug-hot"></i> Tea Factory Login</h2>
        <?php if (isset($error)) { echo "<p class='w3-text-red'>$error</p>"; } ?>
        <form method="POST" class="w3-container">
            <div class="w3-section">
                <input class="w3-input w3-border w3-round" type="text" name="username" placeholder="Username">
            </div>
            <div class="w3-section">
                <input class="w3-input w3-border w3-round" type="password" name="password" placeholder="Password">
            </div>
            <button type="submit" class="w3-button w3-green w3-round w3-block">Login</button>
        </form>
    </div>
</body>
</html>
