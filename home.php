<?php
// Start the session
session_start();

// Handle logout request
if (isset($_GET['logout'])) {
    session_destroy(); // Destroy session
    header("Location: login.php"); // Redirect to login page
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('now1.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .content {
            background: rgba(255, 255, 255, 0.9);
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
            width: 400px;
        }
        h2 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .input-field {
            width: 100%;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 16px;
        }
        .generate-btn, .logout-btn, .regenerate-btn, .download-btn {
            width: 100%;
            padding: 15px;
            font-size: 18px;
            cursor: pointer;
            border-radius: 8px;
            border: none;
            transition: 0.3s;
            margin-top: 10px;
        }
        .generate-btn {
            background-color: #3498db;
            color: white;
        }
        .generate-btn:hover {
            background-color: #2980b9;
        }
        .logout-btn {
            background-color: #e74c3c;
            color: white;
        }
        .logout-btn:hover {
            background-color: #c0392b;
        }
        .regenerate-btn {
            background-color: #f39c12;
            color: white;
        }
        .regenerate-btn:hover {
            background-color: #e67e22;
        }
        .download-btn {
            background-color: #2ecc71;
            color: white;
        }
        .download-btn:hover {
            background-color: #27ae60;
        }
        .loading {
            display: none;
            font-size: 16px;
            color: #2c3e50;
            margin-top: 10px;
        }
        .generated-image {
            max-width: 100%;
            border-radius: 8px;
            margin-top: 15px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="content">
        <h2>Welcome Back, <?php echo htmlspecialchars($_SESSION['email']); ?>!</h2>
        
        <textarea id="prompt" class="input-field" placeholder="Enter text to generate image..." rows="4"></textarea>
        <button class="generate-btn" onclick="generateImage()">Generate</button>
        <p class="loading" id="loading">Generating image, please wait...</p>

        <img id="generatedImage" class="generated-image" alt="Generated Image">

        <button class="regenerate-btn" id="regenerateBtn" onclick="resetForm()" style="display: none;">Regenerate</button>
        <a id="downloadLink" download="generated_image.png" style="display: none;">
            <button class="download-btn">Download</button>
        </a>

        <a href="home.php?logout=true">
            <button class="logout-btn">Logout</button>
        </a>
    </div>

    <script>
    function generateImage() {
        let prompt = document.getElementById("prompt").value;
        let loadingText = document.getElementById("loading");
        let generatedImage = document.getElementById("generatedImage");
        let regenerateBtn = document.getElementById("regenerateBtn");
        let downloadLink = document.getElementById("downloadLink");

        if (prompt.trim() === "") {
            alert("Please enter a prompt!");
            return;
        }

        loadingText.style.display = "block";
        generatedImage.style.display = "none";
        regenerateBtn.style.display = "none";
        downloadLink.style.display = "none";

        fetch("generate.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "prompt=" + encodeURIComponent(prompt)
        })
        .then(response => response.json())
        .then(data => {
            if (data.image_data) {
                let imageSrc = "data:image/png;base64," + data.image_data;
                generatedImage.src = imageSrc;
                generatedImage.style.display = "block";

                regenerateBtn.style.display = "block";
                downloadLink.style.display = "inline-block";
                downloadLink.href = imageSrc;
            } else {
                alert("Error generating image!");
                console.log("Error:", data);
            }
            loadingText.style.display = "none";
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Failed to generate image!");
            loadingText.style.display = "none";
        });
    }

    function resetForm() {
        document.getElementById("prompt").value = "";
        document.getElementById("generatedImage").style.display = "none";
        document.getElementById("regenerateBtn").style.display = "none";
        document.getElementById("downloadLink").style.display = "none";
    }
    </script>
</body>
</html>
