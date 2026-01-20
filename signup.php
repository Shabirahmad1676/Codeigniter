<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
</head>
<body>

    <h2>Register New User</h2>

    <form method="post" action="">
        Username: <input type="text" name="username" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <button type="submit">Register</button>
    </form>

    <hr>

    <?php
    // Only run this code if the user clicked "Submit"
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // 1. Capture the data from the form
        $user = $_POST['username'];
        $email = $_POST['email'];

        // 2. Connect to Database (Standard MySQLi connection)
        $conn = new mysqli("localhost", "root", "", "portfolio");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // 3. The SQL Query (The Template)
        // We use (?) as placeholders for safety (Prepared Statements)
        $sql = "INSERT INTO users (username, email) VALUES (?, ?)";

        // 4. Prepare and Bind
        // This tells the database: "I'm sending 2 Strings (ss)"
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $user, $email);

        // 5. Execute and Check
        if ($stmt->execute()) {
            echo "<h3 style='color:green'>New record created successfully!</h3>";
        } else {
            echo "Error: " . $stmt->error;
        }

        // 6. Close everything
        $stmt->close();
        $conn->close();
    }
    ?>

</body>
</html>