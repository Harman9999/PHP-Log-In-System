<?php 
    $title = "Forgot Password";
    $cssFile = 'forgotPassword.css';
    require_once('../headers/signInUpHeader.php'); 
?>
    <body>
        <div class="containerReset">
            <div class="backgroundForm">
                <h1 style="font-size: 45px; padding: 50px 0px 30px;">Reset Password</h1>
                <div class="form">
                    <form action="submit">
                        <p class="logLab" id="emailTitle">Email</p>
                        <input type="text" id="userEmail" name="userEmail" placeholder="example@email.com" required>
                        <br><br>
                        
                        <button id="loginBtn">Send</button>
                    </form>
                </div>
            </div>
        </div>
        <footer></footer>
        <script src="chat.js"></script>
    </body>
</html>