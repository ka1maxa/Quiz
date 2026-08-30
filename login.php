<?php
session_start();
require_once "connect.php";
?>
<link rel="stylesheet" href="./css/login.css">
<div class="login-card">
    <h2>შესვლა</h2>
    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="userEmail" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="userPassword" required>
        </div>

        <input type="submit" name="submit" class="login-btn" value="LOG IN">
    </form>
</div>
<?php
if(isset($_POST["submit"]))
    {
        $userEmail = trim($_POST["userEmail"]);
        $userPassword = trim($_POST["userPassword"]);

        if(empty($userEmail) || empty($userPassword))
            {
                echo "something is empty!!!";
            }
        else
            {
                $prepStat = $conn->prepare("SELECT id, role_id, name, email, password_hash FROM users WHERE email = ?");
                $prepStat-> bind_param("s",$userEmail);
                $prepStat-> execute();

                $res = $prepStat->get_result();

                if($res -> num_rows===1)
                    {
                        $user = $res->fetch_assoc();

                        if(password_verify($userPassword,$user['password_hash']))
                            {
                                $_SESSION['user_id'] = $user['id'];
                                $_SESSION['role_id'] = $user['role_id'];
                                $_SESSION['user_name'] = $user['name'];

                                header("Location: dashboard.php");
                                exit();
                            }
                        else
                            {
                                echo "wrong pass";
                            }
                    }
                else
                    {
                        echo "ararsebobs";
                    }
            }
    }
?>