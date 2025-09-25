<?php
// Start session
session_start();
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your DB password if needed
$dbname = "braincraft2";
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Registration Form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $name = filter_var(trim($_POST['name']), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = filter_var(trim($_POST['phone']), FILTER_SANITIZE_STRING);
    $password = $_POST['password'];
    $pass2 = $password;

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into the database
    $sql = "INSERT INTO tbluser (name, email, phone, password, password2) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("sssss", $name, $email, $phone, $hashed_password, $pass2);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Registration successful! Please login.";
        header("Location: " . $_SERVER['PHP_SELF'] . "?form=login"); // Redirect to login form
        exit;
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Login Form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // Fetch user by email
    $sql = "SELECT * FROM tbluser WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['email'] = $user['email'];
            $_SESSION['name'] = $user['name'];
            header("Location: index.php"); // Redirect to index.html after successful login
            exit;
        } else {
            $_SESSION['message'] = "Invalid password. Please try again.";
        }
    } else {
        $_SESSION['message'] = "User not found.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration and Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <style>
        body{
            font-family: "Nunito", sans-serif;
            font-optical-sizing: auto;
            font-weight: <weight>;
            font-style: normal;
        }
        .mainContainer{
            display: flex;
            width: 95%;
            height: 100vh;
            align-items: center;
            justify-content: center;
            margin: auto;
        }
        .container1{
            
            color:rgb(0, 0, 0);
            background-color: #8a8989;
            border-top-left-radius: 20px;
            border-bottom-left-radius: 20px;
            width: 350px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 80vh;
            font-size: 21px;
        }
        .container2{
               border-top: 2px solid black;
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
            width: 541px;
            background: #ffffff;
            height: 80vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-bottom: 2px solid black;
            border-right: 2px solid black;
        }
       
      
        form {
            display: flex;
            width: 78%;
        }

        label {
            margin-bottom: 5px;
            font-weight: bold;
        }

        input {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 95%;
        }

        button {
            /* margin-left: 84px; */
            padding: 10px;
            background: rgb(67, 224, 35);
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        button:hover {
            background: #0056b3;
        }

        .switch {
            text-align: center;
            margin-top: 10px;
        }

        .switch a {
            color: #007bff;
            text-decoration: none;
        }
        .switch a:hover {
            text-decoration: underline;
        }
        .message {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
        #s1{
                font-size: 33px;
            font-weight: 900;
        }
        #p1{
            font-size: 23px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .title{
            align-items: center;
            justify-content: center;
            display: flex;
        }
        .demo{
            width: 50%;
            height: 40%;
            background : red;
        }
    </style>
    
</head>
<body>
    <div class="mainContainer">
        <div class="container1">
            <h1> Braincraft </h1>
            <span id = "s1">Welcome Back!</span>
            <p id = "p1">To keep connected with us please login with your info</p> 
        </div>
        <div class="container2">
        
            <?php
            // Display any messages
            if (isset($_SESSION['message'])) {
                echo "<div class='message'>". $_SESSION['message'] ."</div>";
                unset($_SESSION['message']); // Clear the message after displaying
            }
            ?>

                <form id="registerForm" method="POST" style = " display: none;">
                    <h1 class = "title">Register Here</h1>
                    <hr>

                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required placeholder="Enter your full name">
                    <br>
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                    <br>
                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" required placeholder="Enter your phone number">
                    <br>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required placeholder="Create a password">
                    <br>
                    <button type="submit" name="register">Sign Up</button>
                    <div class="switch">
                        Already have an account? <a href="javascript:void(0);" onclick="toggleForm('login')">Login here</a>
                    </div>
                </form>
            


            <!-- ---------------------------login form---------------------------------------------------- -->
        
                <form id="loginForm" method="POST" style = " display: inline" >
                    
                    <h1 class= "title">Log in</h1>
                    <hr>

                    <label for="email">Email:</label>
                    <br>
                    <input type="email" id="loginEmail" name="email" required placeholder="Enter your email">
                    <br>
                    <br>

                    <label for="password">Password:</label>
                    <br>
                    <input type="password" id="loginPassword" name="password" required placeholder="Enter your password">
                    <br>
                    <br>

                    <button type="submit" name="login">Sign In</button>
                    <div class="switch">
                    New user? <a href="javascript:void(0);" onclick="toggleForm('register')">Register here</a>
                    </div>
                </form>
        </div>
    </div>
    
   
    <script src="script2.js"></script>
    
</body>
</html>