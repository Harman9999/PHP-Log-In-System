<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="stylesheet" href="chatbot.css">
    <title>TenseAI</title>
</head>
<body>
    <div class="sideBar">
        <div class="topNav">
            <a href="../mainWeb/mainChatWeb.php">
                <img src="../images/logo.png" id="logoImg">
            </a>
            <img src="../images/arrowLeft.webp"   id ="closeTab">
        </div>
        <ul class="cleanList" id="topList">
            <li>
                <a href="#">New Chat</a><br>
            </li>
            <li>
                <a href="#">Chat Search</a>
            </li>
            <li>
                <a href="#">Personalize</a>
            </li>
        </ul>
        <nav>
            <div class="container">
                <p style="padding: 10px; color: rgba(199, 199, 199, 1);">Chats</p>
                <ul class="cleanList" id="bottomList">
                    <li>
                        <a href="#">Testing Programs</a><br>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="account">
            <img src="../images/user.png">
            <p>UserName</p>
        </div>
    </div>
    <div class="chatbot-conversation">
        <div id= "conversation-AI" class="chatbot-input">
            <div class="textChatBot">
                <p>Hello how can I help you?</p>
            </div>
            <img src="../images/robotChat.png" class="chatbotImages" id="robotImg">
        </div>
        <div class="userInputChat-conversation">
            <img src="../images/chatBotUserC.jpg" class="chatbotImages" id="personImg">
            <div class="textUserInput">
                <p>What is TenseAI?</p>
            </div>
        </div>
    </div>
    <div class="entry">
        <form>
            <input type="text"  id="userInputChatBot" name="userInputChatBot" placeholder="Have a question?" required>
            <img src="../images/arrowUpload.webp" id="chatbot-sendBtn">
        </form>
    </div> 
</body>
</html>
