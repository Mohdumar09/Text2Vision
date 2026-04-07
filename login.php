<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_database";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        $select_query = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($select_query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['email'] = $email;
                header("Location: home.php");
                exit();
            } else {
                $message = "Incorrect password!";
            }
        } else {
            $message = "No user found with that email!";
        }
        
        $stmt->close();
    } elseif (isset($_POST['signup'])) {
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $check_query = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            $insert_query = "INSERT INTO users (email, password) VALUES (?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ss", $email, $password);
            if ($stmt->execute()) {
                $message = "Account created successfully! You can now log in.";
            } else {
                $message = "Error creating account!";
            }
            $stmt->close();
        } else {
            $message = "Email already registered!";
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Text2Vision - Login / Signup</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: url('no2.avif') no-repeat center center fixed;
            background-size: cover;
        }
    </style>
</head>
<body class="h-screen flex items-center justify-center">
    <div class="w-full max-w-4xl bg-gray-900 bg-opacity-80 rounded-xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
        <div class="w-full md:w-1/2 bg-gradient-to-b from-blue-700 via-indigo-700 to-purple-700 flex flex-col justify-center items-center p-10 text-white">
            <h1 class="text-5xl font-extrabold mb-4">Text2Vision</h1>
            <p class="text-lg text-gray-300 text-center">Explore AI-powered visual intelligence with us.</p>
        </div>
        <div class="w-full md:w-1/2 bg-gray-800 p-10 text-gray-300 flex flex-col">
            <h2 class="text-3xl font-bold text-center mb-6">Login / Signup</h2>
            <?php if ($message != ''): ?>
                <div class="text-red-500 text-center mb-4"> <?php echo $message; ?> </div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="relative mb-4">
                    <input type="email" class="w-full p-4 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 text-white" placeholder="Email" name="email" required>
                </div>
                <div class="relative mb-4">
                    <input type="password" class="w-full p-4 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 text-white" placeholder="Password" name="password" required>
                </div>
                <div class="flex justify-between text-sm text-gray-400 mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" class="mr-2"> Remember me
                    </label>
                    <a href="#" class="text-blue-400 hover:underline">Forgot Password?</a>
                </div>
                <button type="submit" name="login" class="w-full py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all shadow-md">LOGIN</button>
                <button type="submit" name="signup" class="w-full mt-3 py-3 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition-all shadow-md">SIGN UP</button>
            </form>
        </div>
    </div>
</body>
</html>
