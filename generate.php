<?php
session_start();

if (!isset($_SESSION['email'])) {
    echo json_encode(["error" => "Unauthorized access"]);
    exit();
}

if (!isset($_POST['prompt']) || empty(trim($_POST['prompt']))) {
    echo json_encode(["error" => "Prompt is required"]);
    exit();
}

$api_key = "sk-KBMrqgAeb5G4q3vsCCEbMDAjk6sX2fLAc6NrSteNnjkk2r8N"; // Replace with your Stability AI API key
$prompt = trim($_POST["prompt"]);

$url = "https://api.stability.ai/v2beta/stable-image/generate/sd3";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $api_key",
    "Accept: application/json",
    "Content-Type: multipart/form-data"
]);

$data = [
    "prompt" => $prompt
];

curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

$response = curl_exec($ch);
$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

header("Content-Type: application/json");

if ($http_status !== 200) {
    echo json_encode(["error" => "Failed to generate image", "status" => $http_status, "response" => $response]);
    exit();
}

$data = json_decode($response, true);

if (isset($data["image"])) {
    $base64Image = $data["image"]; // Stability AI returns base64 image data
    echo json_encode(["image_data" => $base64Image]);
} else {
    echo json_encode(["error" => "No image found in response", "full_response" => $data]);
}
?>
