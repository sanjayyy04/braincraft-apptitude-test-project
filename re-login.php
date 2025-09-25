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
    body {
    margin: 0;
    padding: 0;
    font-family: "Nunito", sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.mainContainer {
    display: flex;
    width: 95%;
    max-width: 1100px;
    height: 90vh;
    align-items: center;
    justify-content: center;
    margin: auto;
    gap: 20px;
}

.container1 {
    color: black;
    background: rgba(255, 255, 255, 0.15);
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 20px;
    width: 40%;
    padding: 30px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 80vh;
    text-align: center;
}

.container1 h1 {
    font-size: 36px;
    margin-bottom: 10px;
}

.container2 {
    background: rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 20px;
    width: 60%;
    padding: 30px;
    height: 80vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

form {
    display: flex;
    flex-direction: column;
    width: 85%;
    margin: auto;
    color: white;
}

form h1 {
    text-align: center;
    margin-bottom: 20px;
    color: #fff;
}

label {
    margin-bottom: 5px;
    font-weight: 600;
    color: #fff;
}

input {
    margin-bottom: 15px;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.3);
    color: #fff;
    outline: none;
    width: 94%;
}

input::placeholder {
    color: #f0f0f0;
}

button {
    padding: 12px;
    background: #00d084;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 17px;
    margin-top: 10px;
    transition: 0.3s;
        margin: 20px 0% 0px 42%;
}

button:hover {
    background: #00a86b;
}

.switch {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
}

.switch a {
    color: #ffeb3b;
    text-decoration: none;
    font-weight: bold;
}

.switch a:hover {
    text-decoration: underline;
}

.message {
    color: #ff8a80;
    text-align: center;
    margin-bottom: 10px;
    font-weight: bold;
}

#s1 {
    font-size: 30px;
    font-weight: 800;
    margin: 10px 0;
}

#p1 {
    font-size: 18px;
    margin: 20px 0;
}

hr {
    border: 1px solid rgba(255, 255, 255, 0.3);
    width: 100%;
    margin: 15px 0;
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
                    <br>
                    Admin <a href="admin_login.php">Login here</a>   
                </div>
                </form>
        </div>
    </div>
    

    <script>
        function toggleForm(formType) {
            const registerForm = document.getElementById('registerForm');
            const loginForm = document.getElementById('loginForm');
            const formTitle = document.getElementById('formTitle');
        
            const introp1 = document.getElementById('p1');
            const intros1 = document.getElementById('s1');
            if (formType === 'register') {
                registerForm.style.display = 'block';
                loginForm.style.display = 'none';
                
                intros1.textContent = 'Hello, Friends!';
                introp1.textContent = 'Enter your details and start jurney with us';
            } else {
                registerForm.style.display = 'none';
                loginForm.style.display = 'block';
                intros1.textContent = 'Welcome Back!';
                introp1.textContent = 'To keep connected with us please login with your info';
                 
            }
        }

        // Show alert after successful registration
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('form') === 'login') {
                alert("Registration successful! Please login.");
            }
        }
    </script>

    
</body>
</html>