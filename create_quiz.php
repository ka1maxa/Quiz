<?php
session_start();
require_once "connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST["submit"])) {
    $textTitle = trim($_POST["textTitle"]);
    $textDescription = trim($_POST["textDescription"]);
    $created_by = $_SESSION['user_id'];

    if (empty($textTitle)) {
        echo "title is empty";
    } else {
        $stmt = $conn->prepare("INSERT INTO quizzes (title, description, created_by) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $textTitle, $textDescription, $created_by);

        if ($stmt->execute()) {
            $quiz_id = $conn->insert_id;
            header("Location: add_questions.php?quiz_id=" . $quiz_id);
            exit();
        } else {
            echo "error: " . $conn->error;
        }
    }
}
?>

<form method="POST">
    <label>Title</label><br>
    <input type="text" name="textTitle" required><br><br>

    <label>Description</label><br>
    <textarea name="textDescription" rows="4" cols="50"></textarea><br><br>

    <input type="submit" name="submit" value="SUBMIT">
</form>