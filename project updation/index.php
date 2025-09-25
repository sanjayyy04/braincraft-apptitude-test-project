<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Braincraft - Aptitude</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
</head>

<body>
    <header>
        <div class="logo-container">
            <h1 id="page-logo">Braincraft</h1>
        </div>
        <nav>
            <a href="#main" class="nav-link">Home</a>
            <a href="#contact" class="nav-link">Contact</a>
            <a href="userguide.html" class="guide" id="guide">User Guide</a>
        </nav>
        <button id="loginBtn" onclick="window.location.href='re-login.php'; style.display = 'none';" >Sign In</button>

    </header>

    
    <h1 id = "name" ><?php
                 session_start();
                if(isset($_SESSION['name']))
                {
                    $user_email = $_SESSION['email'];
                    $user_name = $_SESSION['name'];
                  echo " Welcome, ".$user_name;
                }
    // session_destroy();
    ?></h1>

    
<!-- \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\ user profile \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\ -->
    <img src="user2.png" alt="user" id="user_img" title="Profile">
    <div class="pop-up" id="pop-up">
        <img src="close.png" alt="close" id="close" title="Close">
        <h1 class= "title">user Profile</h1>
<hr>
        <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $database = "braincraft2";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $database);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Email to search for
            $search_email = $user_email;

            // Prepare statement
            $stmt = $conn->prepare("SELECT name, email, phone FROM tbluser WHERE email = ?");
            $stmt->bind_param("s", $search_email); // "s" for string

            // Execute query
            $stmt->execute();
            $result = $stmt->get_result();

            // Check and fetch result
            if ($row = $result->fetch_assoc()) {
                // Output in HTML
                echo "<h1 id='userName' class='user_details'>Name: " . htmlspecialchars($row['name']) . "</h1>";
                echo "<h1 id='userEmail' class='user_details'>Email: " . htmlspecialchars($row['email']) . "</h1>";
                echo "<h1 id='userPhone' class='user_details'>Phone: " . htmlspecialchars($row['phone']) . "</h1>";
             } else {
                echo "<h1 id='noUser' class='user_details'>No user found with that email.</h1>";
            }

            // Close connections
            $stmt->close();
            $conn->close();
        ?>   

        <div class="user_details">
             <!-- We'll inject quiz analysis here -->
        </div>
        <form method="POST" action="logout.php">
             <button type="submit" name="logout" id = "logout" class = "loginbtn">Logout</button>
        </form>   

    </div>



    <main id="main">
        <div class="intro-area">
            <section class="intro">

                <h2><span id="slash"> | </span><span>Aptitude Test Preparation</span> Practice with Confidence</h2>
                <p>Prepare with a variety of aptitude questions and enhance your skills!</p>
                <button id="startPracticeBtn">Start Practicing Today!</button>
            </section>
        </div>

        <div id="question-div" >
            <h2>Quiz Started</h2>
            <div id="question"></div>
            <div id="optionsContainer" ></div>
            <div id="suggestion-element"></div>
            <button id="finishQuizBtn" style="display: none; margin-left: -147px;">Finish Quiz</button>
        </div>
    </main>
    <hr>

    <!-- introduction section -->

    <div class="introduction">
        <h1 id="intro-h">Introduction</h1>
        <p id="intro-p">Braincraft is a platform that provides you with various test series
            and practice papers to help you prepare for your apptitude test. Our platform is designed to
            help you improve your skills and knowledge in a fun and engaging way. We have a wide rang
            of test series and practice papers that cater to different levels of difficulty and topics.
        </p>

        <ul id="ul">
            <li class="li">About</li>
            <ul>
                <li>Students: Prepare for academic exams and standardized tests.</li>
                <li>Job Seekers: Ace aptitude rounds in interviews and assessments </li>
                <li>Professionals: Enhance problem-solving and decision-making skills.</li>
                <li>Lifelong Learners: Keep your brain sharp with regular challenges.</li>
            </ul>
            <li class="li"> Instruction</li>
            <ul>
                <li>You are able to skip a question and return to it later. Use the navigation bar to see what questions
                    have been left unanswered and to return to them at any time you want. You can click on a question
                    image to enlarge it..</li>
            </ul>
            <li class="li">Types of questions </li>
            <ul>
                <li>Multiple Choice, True/False, and Fill in the Blanks.</li>
            </ul>

    </ul>
    </div>

        <!--contact section -->
        <div id="contact" class="contact-section">
            <h2 id="contactName">Contact Us</h2>
            <form id="contactForm">
                <input type="text" placeholder="Name" required>
                <input type="email" placeholder="Email" required>
                <textarea placeholder="Message" cols="10" rows="10"></textarea>
                <button type="submit" id="loginBtn">Send Message</button>
            </form>
        </div>


        <footer class="footer">
            <p>&copy; 2024 Braincraft-apptitude. All rights reserved.
            <p>Apptitude test Preparation platform.</p>
            <p>Test your mine</p>
            </p>
        </footer>


        <script src="script2.js"></script>
</body>

</html>