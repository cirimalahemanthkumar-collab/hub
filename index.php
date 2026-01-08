<?php
// 1. Establish connection
$conn = new mysqli("localhost", "root", "", "club");

if ($conn->connect_error) {
    die("Database connection failed");
}

// 2. ONLY run this logic if the form has been submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Grab data from the form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 3. Prepare and execute query
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // 4. Verify password (Using plain text as per your current setup)
        if ($password == $user['password']) {
            header("Location: clubs.html");
            exit();
        } else {
            $error_message = "Wrong password";
        }
    } else {
        $error_message = "User not found";
    }
}
?>