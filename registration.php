<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    /* ---------------- VALIDATION ---------------- */

    if ($name === '') {
        $errors[] = "Name is required.";
    }

    if ($email === '') {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if ($password === '') {
        $errors[] = "Password is required.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    /* ---------------- SAVE USER ---------------- */

    if (empty($errors)) {

        $file = __DIR__ . '/users.json';

        // Ensure file exists and is valid JSON array
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
        }

        $users = json_decode(file_get_contents($file), true);

        if (!is_array($users)) {
            $users = [];
        }

        // Defensive duplicate email check
        foreach ($users as $user) {
            if (is_array($user) && isset($user['email']) && $user['email'] === $email) {
                $errors[] = "Email already registered.";
                break;
            }
        }

        // Store user
        if (empty($errors)) {
            $users[] = [
                'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s')
            ];

            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))) {
                $success = "Registration successful!";
            } else {
                $errors[] = "Failed to save user data.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<h2>Register</h2>

<?php
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}

if ($success !== '') {
    echo "<p style='color:green;'>$success</p>";
}
?>

<form method="post">
    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Password:</label>
    <input type="password" name="password" required><br><br>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password" required><br><br>

    <button type="submit">Register</button>
</form>

</body>
</html>
