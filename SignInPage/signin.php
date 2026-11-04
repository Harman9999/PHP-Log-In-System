<?php
session_start();
require_once "../RegisterPage/config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST["userEmail"] ?? "");
    $password = $_POST["userPass"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Email and password are required.";
    } else {

        $stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {
                
                $_SESSION["logged_in"] = true;
                $_SESSION["user_id"]   = $user["id"];
                $_SESSION["email"]     = $user["email"];

                header("Location: ../chatBotPage/chatbot.php");
                exit();

            } else {
                $error = "Incorrect password.";
            }

        } else {
            $error = "Account not found.";
        }
    }
}
?>
<?php 
    $title = "Sign Up";
    $cssFile = 'signin.css';
    require_once('../headers/signInUpHeader.php'); 
?>
    <body>
        <div class="containerSignIn">
            <div class="backgroundForm">
                <h1 style="font-size: 45px; padding: 50px 0px 30px;">Welcome to tAI!</h1>

                <!-- error message -->
                <?php if ($error): ?>
                    <p style="color:red; text-align:center;"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <div class="form">
                    
                    <!-- FIXED FORM -->
                    <form action="signin.php" method="POST">

                        <p class="logLab" id="emailTitle">Email</p>
                        <input type="text" id="userEmail" name="userEmail" placeholder="example@email.com" required>
                        <br><br>

                        <p class="logLab" id="passTitle">Password</p>
                        <input type="password" id="userPass" name="userPass" placeholder="Type your Password" autocomplete="new-password" required>
                        <br><br>

                        <label id="remLabel">
                            <input type="checkbox" id="rememberUser" name="rememberUser">
                            Remember for 30 days
                        </label>

                        <a href="../ForgotPasswordPage/forgotPassword.php" id="forgotPass">Forgot Password?</a>
                        <br><br>

                        <!-- IMPORTANT FIX: type="submit" -->
                        <button id="loginBtn" type="submit">Login</button>
                    </form>

                    <button id="hideShowPass">
                        <!-- eye (show) -->
                        <img src="../images/showPass.png" class="hideIcon" id="showPass">
                        <!-- eye-off (hide) -->
                        <img src="../images/hidePass.png" class="hideIcon" id="hidePass">
                    </button>

                    <p style="padding: 30px 0px 20px 0px;">or Sign Up using</p>
                    <div class="login-options">
                        <button class="loginOpIcon" id="googleLogin">
                            <img src="../images/googleIcon.png" alt="Google Logo" width="35">
                        </button>
                        <button class="loginOpIcon" id="fbLogin" type="button">
                            <img src="../images/facebookIcon.png" width="35">
                        </button>
                        <button class="loginOpIcon" id="xLogin" type="button">
                            <img src="../images/xLogo.svg" width="35">
                        </button>
                    </div>

                    <div class="signUp">
                        <p style="padding: 95px 0px 20px 0px;">or Sign Up using</p>

                        <!-- Your link was wrong: register.html → register.php -->
                        <a href="../RegisterPage/register.php" style="text-decoration: none;">tAI</a>
                    </div>
                </div>
            </div>
        </div>

        <footer></footer>
        <script src="signIn.js"></script>
    </body>
</html>
