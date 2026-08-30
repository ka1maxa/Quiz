<?php
require_once "connect.php";
?>
<link rel="stylesheet" href="./css/register.css">
<form method="POST">
    <label>name</label><br>
    <input type="text" name="userName" required><br><br>

    <label>email</label><br>
    <input type="email" name="userEmail" required><br><br>

    <label>password</label><br>
    <input type="password" name="userPassword" required><br><br>

    <input type="submit" name="submit" class="submit-btn" value="SUBMIT">
</form>

<?php
if(isset($_POST["submit"]))
    {
        $userName = trim($_POST["userName"]);
        $userEmail = trim($_POST["userEmail"]);
        $userPassword = trim($_POST["userPassword"]);


        if(empty($userName) || empty($userEmail) || empty($userPassword))
            {
                echo "sheiyvane yvela monacemi!!!!";
            }
        else if(!filter_var($userEmail,FILTER_VALIDATE_EMAIL))
            {
                echo "araswori formatia";
            }
        else if(mb_strlen($userPassword) < 8)
            {
                echo "password minimum 8 mnishvnelobis";
            }
        else
            {
                $checkEmail = $conn->prepare("SELECT id from users where email = ?");
                $checkEmail->bind_param("s", $userEmail);
                $checkEmail->execute();
                $result = $checkEmail->get_result();

                if ($result->num_rows > 0) 
                {
                    echo "es mail gamoyenebulia ukve !";
                }
                else
                {
                    $hashed_pass = password_hash($userPassword, PASSWORD_DEFAULT);
                    $role_id = 2;

                    $stmt = $conn->prepare("INSERT INTO users(role_id,name,email,password_hash)
                                                   VALUES(?,?,?,?)");
                    $stmt->bind_param("isss", $role_id, $userName, $userEmail, $hashed_pass);  
                    

                    if ($stmt->execute()) 
                    {
                        echo "GG!";
                        header("Location: login.php");
                    }
                    else
                    {
                        echo "shecdoma registraciisas: " . $conn->error;
                    }
                }
                
            }
            
    }
?>