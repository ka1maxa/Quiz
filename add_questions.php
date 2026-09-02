<?php
session_start();
require_once "connect.php";

if(!isset($_SERVER['user_id']))
    {
        header("Location: login.php");
        exit();
    }

if(!isset($_GET['quiz_id']) || empty($_GET['quiz_id']))
    {
        header("Location: dashboard.php");
        exit();
    }

$quiz_id = (int)$_GET['quiz_id'];
?>

<h2>daamate kitxva <?php echo $quiz_id?></h2>

<form method="POST">
    <label>kitxva : </label><br>
    <textarea name="question_text" required></textarea><br><br>

    <h3>savaraudo pasuxebi</h3>
    <?php for($i = 0; $i < 4; $i++)
        {
    ?>
    <div>
        <input type="text" name="correctAnswer" value="<?php echo $i ?>" <?php echo $i === 0 ? 'checked' : ''; ?>>
        <input type="text" name="answers[]" placeholder="pasuxi <?php echo $i + 1; ?>" required>
    </div>
    <?php
        }
    ?>
    <input type="submit" name="submit" value="damateba">
</form>
<br><br>
<a href="dashboard.php">ukan dabruneba</a>

<?php
if(isset($_POST['submit']))
    {
        $questionText = trim($_POST['question_text']);
        $answers = $_POST['answers'];
        $correctIndex = $_POST["coorectAnswer"];

        if(!empty($questionText) && count($answers) === 4)
            {
                $stmt = $conn->prepare("INSERT INTO questions (quiz_id, question_text) VALUES (?, ?)");
                $stmt->bind_param("is", $quiz_id, $question_text);

                if ($stmt->execute()) 
                    {
            $question_id = $conn->insert_id;

            $answer_stmt = $conn->prepare("INSERT INTO answers (question_id, answer_text, is_correct) VALUES (?, ?, ?)");

            foreach ($answers as $index => $answer_text)
            {
                $is_correct = ($index == $correct_index) ? 1 : 0;
                $answer_stmt->bind_param("isi", $question_id, $answer_text, $is_correct);
                $answer_stmt->execute();
            }

            echo "კითხვა წარმატებით დაემატა!";
                    }
            }
    }
?>