
    <?php 
        $cssFile = 'chat.css';
        require_once('../headers/header.php'); 
    ?>
    <img id="accountIcon" src="https://static.thenounproject.com/png/4038155-200.png" alt="Account Icon">
    <div class="part1">
        <div class="frontText">
            <p id="frontText1">Find the best places to go to.</p>
            <p id="frontText2">Discover more opporunites.</p>
            <p id="frontText3">Grow your circle!</p>
        </div>
        <p id="subText">Create your own personalized AI model to help you find out the best spot next to you at your university! Make new friends and meet other people with similar interests!</p>
        <button id="getStartedBtn">
            <a href="../RegisterPage/register.php">Get Started</a>
        </button>
        
    </div>
    <div id="accountMenu" class="account-menu"> 
        <a href="../SignInPage/signin.php">Sign In</a> 
        <a href="../RegisterPage/register.php">Register</a> 
    </div>
    <footer></footer>
    <script src="chat.api.php"></script>

</body>
</html>
