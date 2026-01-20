<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
</head>
<body>

    <h2>Login</h2>

    <form action="" method="post">
        Name: <input type="text" name="username"><br><br>
        Email: <input type="text" name="email"><br><br>
        <button type="submit">Submit</button>
    </form>

    <hr>

    <?php
    // Check if the form was submitted using POST method
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // 1. Collect the data using the name="" attributes
        // The $_POST array holds all the form data
        // We use the null coalescing operator (??) to provide a default empty string if the keys are missing.
        $user = $_POST['username'] ?? '';
        $mail = $_POST['email'] ?? '';

        // 2. Check if empty
        if (empty($user)) {
            echo "Name is empty";
        } else {
            // 3. Display the result
            echo "<h3>Welcome, " . htmlspecialchars((string)$user) . "!</h3>";
            echo "Your email is: " . htmlspecialchars((string)$mail);
        }
    }
    ?>

</body>
</html>