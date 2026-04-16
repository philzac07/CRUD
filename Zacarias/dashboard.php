<?php
session_start();
 
if(!isset($_SESSION['user'])){
    header("location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome <?php echo $_SESSION['user']; ?>!</h2>
    <a href="logout.php">Logout</a>

    <a href="index.php">Add Student</a>
</body>
</html>