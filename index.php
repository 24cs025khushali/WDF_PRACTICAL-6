<?php
// Initialize variables
$name = $email = $password = "";
$message = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user input
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $password = htmlspecialchars(trim($_POST["password"]));

    // Basic validation
    if (!empty($name) && !empty($email) && !empty($password)) {
        // Store data in a file
        $data = "Name: $name | Email: $email | Password: $password\n";
        if (file_put_contents("data.txt", $data, FILE_APPEND)) {
            $message = "<p class='success'>✅ Registration Successful! Data stored.</p>";
        } else {
            $message = "<p class='error'>❌ Error saving data. Please try again.</p>";
        }
    } else {
        $message = "<p class='error'>⚠ All fields are required!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e6ffe6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 0px 15px rgba(0,128,0,0.3);
            width: 350px;
        }
        h2 {
            text-align: center;
            color: green;
        }
        label {
            display: block;
            margin: 10px 0 5px;
            color: #006600;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #009933;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        input[type="submit"] {
            width: 100%;
            background: green;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background: #006600;
        }
        .success {
            background: #dfffd6;
            border-left: 5px solid green;
            padding: 10px;
            margin-top: 10px;
            color: green;
            border-radius: 8px;
        }
        .error {
            background: #ffd6d6;
            border-left: 5px solid red;
            padding: 10px;
            margin-top: 10px;
            color: red;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>
        <?php echo $message; ?>
        <form method="POST" action="">
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <input type="submit" value="Register">
        </form>
    </div>
</body>
</html>