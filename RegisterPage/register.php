<?php
session_start();
require_once "config.php";

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get form values
    $email      = trim($_POST["userEmail"] ?? "");
    $fullName   = trim($_POST["userName"] ?? "");
    $password   = $_POST["userPass"] ?? "";
    $confirm    = $_POST["userPassCon"] ?? "";
    $phone      = trim($_POST["phone"] ?? "");
    $subscribe  = isset($_POST["rememberUser"]) ? 1 : 0;

    // Basic validation
    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($fullName === "") {
        $errors[] = "Name is required.";
    }

    if ($password === "") {
        $errors[] = "Password is required.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // Check if email already exists
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "This email is already registered.";
        }
        $stmt->close();
    }

    // Insert into database
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (full_name, email, password, phone, subscribed)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssi", $fullName, $email, $hashedPassword, $phone, $subscribe);

        if ($stmt->execute()) {
            $success = "Account created! You can now sign in.";
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}
?>

<?php 
    $title = "Register";
    $cssFile = 'register.css';
    require_once('../headers/signInUpHeader.php'); 
?>
    <body>
        <div class="containerSignUp">
            <div class="backgroundForm">
                <h1 style="font-size: 40px; padding: 50px 0px 30px;">Create account</h1>

                <!-- Error / success messages -->
                <?php if (!empty($errors)): ?>
                    <div style="color: red; margin-bottom: 15px;">
                        <?php foreach ($errors as $e): ?>
                            <p><?php echo htmlspecialchars($e); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div style="color: green; margin-bottom: 15px;">
                        <p><?php echo htmlspecialchars($success); ?></p>
                        <p id="loadingRedirect">Being Redirected</p>
                    </div>
                    <script>
                        let dots = 0;
                        const textElement = document.getElementById("loadingRedirect");

                        // Animate dots every 500ms
                        const dotAnimation = setInterval(() => {
                            dots = (dots + 1) % 4; // 0 → 1 → 2 → 3 → 0
                            textElement.innerHTML = "Being Redirected" + ".".repeat(dots);
                        }, 500);

                        // Redirect after 3 seconds
                        setTimeout(() => {
                            clearInterval(dotAnimation); // stop animation
                            window.location.href = "../SignInPage/signin.php";
                        }, 3000);
                    </script>
                <?php endif; ?>

                <div class="form">
                    <form action="register.php" method="POST">
                        <p class="logLab" id="emailTitle">Email</p>
                        <input type="text" id="userEmail" name="userEmail" placeholder="example@email.com" required>
                        <br><br>

                        <p class="logLab" id="userNameTitle">Name</p>
                        <input type="text" id="userName" name="userName" placeholder="Full Name" required>
                        <br><br>

                        <p class="logLab" id="passTitle">Password</p>
                        <input type="password" id="userPass" name="userPass" placeholder="Type your Password" required>
                        <br><br>

                        <p class="logLab" id="passTitle">Confirm Password</p>
                        <!-- IMPORTANT: different name for confirm -->
                        <input type="password" id="userPassCon" name="userPassCon" placeholder="Type your Password" required>
                        <br><br>

                        <p class="logLab" id="passTitle">Phone Number</p>
                        <input type="tel" id="phoneNumber" name="phone" placeholder="(000) 000-000" pattern="^\+?[0-9\s\-\(\)]{7,20}$" maxlength="20" required>
                        <br><br>

                        <label id="remLabel">
                            <input type="checkbox" id="rememberUser" name="rememberUser">
                            Subscribe for updates about TenseAI!
                        </label>
                        <br><br>

                        <button id="createBtn" name="signUp" type="submit">Create</button>

                        <div class="signUp">
                            <p style="padding: 95px 0px 20px 0px;">
                                By creating this account, you agree to our <br>
                                <a href="#" style="color: rgb(112, 112, 112); text-decoration: none;">Terms &amp; Services</a> and
                                <a href="#" style="color: rgb(112, 112, 112); text-decoration: none;">Privacy Policy</a>
                            </p>
                        </div>
                    </form>

                    <button id="hideShowPass">
                        <!-- eye (show) -->
                        <img src="../images/showPass.png" class="hideIcon" id="showPass">
                        <!-- eye-off (hide) -->
                        <img src="../images/hidePass.png" class="hideIcon" id="hidePass">
                    </button>
                </div>
            </div>
        </div>
        <footer></footer>
        <script src="register.js"></script>
    </body>
</html>
