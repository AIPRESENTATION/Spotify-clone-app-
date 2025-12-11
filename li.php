<?php
// Initialize variables
$name = $email = $password = "";
$nameErr = $emailErr = $passwordErr = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Name validation
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = test_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $nameErr = "Only letters and spaces allowed";
        }
    }

    // Email validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    // Password validation
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = test_input($_POST["password"]);
        if (strlen($password) < 6) {
            $passwordErr = "Password must be at least 6 characters";
        }
    }
}

// Function to sanitize input
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html>
<head>
    <title>Simple Form Validation</title>
</head>
<body>
    <h2>User Registration Form</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Name: <input type="text" name="name" value="<?php echo $name; ?>"><br>
        <span style="color:red;"><?php echo $nameErr; ?></span><br><br>

        Email: <input type="text" name="email" value="<?php echo $email; ?>"><br>
        <span style="color:red;"><?php echo $emailErr; ?></span><br><br>

        Password: <input type="password" name="password"><br>
        <span style="color:red;"><?php echo $passwordErr; ?></span><br><br>

        <input type="submit" value="Submit">
    </form>

    <!-- Output if all inputs are valid -->
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && $nameErr == "" && $emailErr == "" && $passwordErr == "") {
        echo "<h3>Form Submitted Successfully!</h3>";
        echo "<p><strong>Name:</strong> $name</p>";
        echo "<p><strong>Email:</strong> $email</p>";
    }
    ?>
</body>
</html>