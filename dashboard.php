<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tea Factory Dashboard</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; }
        .sidebar { height: 100vh; width: 250px; background: #2c3e50; color: white; position: fixed; }
        .sidebar a { padding: 10px; display: block; color: white; text-decoration: none; }
        .sidebar a:hover { background: #1abc9c; }
        .content { margin-left: 260px; padding: 20px; }
    </style>
</head>
<body>
    
    <div class="sidebar w3-sidebar w3-bar-block">
    <h3 class="w3-center w3-padding w3-teal">Tea Factory</h3>
    <a href="#" class="w3-bar-item w3-button"><i class="fas fa-home"></i> Dashboard</a>
    <a href="tealeave.php" class="w3-bar-item w3-button"><i class="fas fa-leaf"></i> Tea Leaves</a>
    <a href="ingredient.php" class="w3-bar-item w3-button"><i class="fas fa-mortar-pestle"></i> Tea Ingredient</a>
    <a href="teasupplier.php" class="w3-bar-item w3-button"><i class="fas fa-users"></i> Tea Supplier</a>
    <a href="ingredientsupplier.php" class="w3-bar-item w3-button"><i class="fas fa-users"></i> Ingredient Supplier</a>
    <a href="employee.php" class="w3-bar-item w3-button"><i class="fas fa-users"></i> Employees</a>

    <button class="w3-button w3-block w3-left-align" onclick="toggleInventory()">
        <i class="fas fa-box"></i> Production <i class="fas fa-caret-down"></i>
    </button>
    <div id="inventoryMenu" class="w3-hide w3-bar-block">
        <a href="withering.php" class="w3-bar-item w3-button"> Withering</a>
        <a href="rolling.php" class="w3-bar-item w3-button"> Rolling</a>
        <a href="fermentation.php" class="w3-bar-item w3-button">Fermentation</a>
        <a href="sorting.php" class="w3-bar-item w3-button"> Grading</a>
    </div>

    <a href="customer.php" class="w3-bar-item w3-button"><i class="fas fa-users"></i> Customers</a>
    <a href="order.php" class="w3-bar-item w3-button"><i class="fas fa-shopping-cart"></i> Orders</a>
    <a href="report.php" class="w3-bar-item w3-button"><i class="fas fa-chart-line"></i> Reports</a>
    <a href="logout.php" class="w3-bar-item w3-button"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<script>
    function toggleInventory() {
        var menu = document.getElementById("inventoryMenu");
        if (menu.classList.contains("w3-show")) {
            menu.classList.remove("w3-show");
        } else {
            menu.classList.add("w3-show");
        }
    }
</script>

    
    <div class="content">
        <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
        
    </div>
    
</body>
</html>
