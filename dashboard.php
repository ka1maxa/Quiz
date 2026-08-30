<?php
session_start();

if(!isset($_SESSION['user_id']))
    {
        header("Location: login.php");
        exit();
    }
?>

<head>
    <title>DASHBOARD</title>
</head>
<body>
    <h1>HELLOOOOO, <?php echo htmlspecialchars($_SESSION['user_name']);?> !!!!</h1>
    <a href="logout.php">გამოსვლა</a>
</body>