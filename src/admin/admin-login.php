<?php
// TEMPORARY FIX: Set session save path manually
//session_save_path('/tmp');
ob_start();
session_start();
require_once '../includes/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        // Basic password check (consider using password_hash in production)
        if ($password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Invalid username or password";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&display=swap" rel="stylesheet">
</head>
<body>
<div class="login_logo">
    <img src="../images/Logo.png" alt="Logo">
</div>

<section class="section-contact">
    <h1>Welcome Admin</h1>
    <?php if (isset($error)): ?>
        <div class="error-message" style="color: red; text-align: center; margin-bottom: 20px;">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="container" style="width: 600px; height: 400px; margin: 0 auto; padding: 20px;">
        <form method="POST" action="">
            <div class="form-group full">
                <label for="username">Username</label>
                <input
                        type="text"
                        name="username"
                        id="username"
                        required class="form-element"
                        placeholder="Enter your username"
                        value="<?= isset($_COOKIE['username']) ? $_COOKIE['username'] : ''; ?>"
                />
            </div>
            <div class="form-group full">
                <label for="password">Password</label>
                <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-element"
                        placeholder="*******" required
                        value="<?= isset($_COOKIE['password']) ? $_COOKIE['password'] : ''; ?>"
                />
            </div>
            <div class="submit-group">
                <button type="submit">Sign In</button>
            </div>
        </form>
    </div>
</section>

<footer class="footer">
    <div class="footer-item">
        <img src="../images/pin.png" alt="Location">
        <p><strong style="font-family: 'DynaPuff', serif;">Address:</strong> 198 West 21th Street,<br> Suite 721 New York NY 10016</p>
    </div>
    <div class="footer-item">
        <img src="../images/phone.png" alt="Phone">
        <p><strong style="font-family: 'DynaPuff', serif;">Phone:</strong> <a href="tel:+1235235598">+1235 2355 98</a></p>
    </div>
    <div class="footer-item">
        <img src="../images/mail.png" alt="Email">
        <p><strong style="font-family: 'DynaPuff', serif;">Email:</strong> <a href="mailto:BubblyBliss@gmail.com">BubblyBliss@gmail.com</a></p>
    </div>
    <div class="footer-item">
        <img src="../images/website.png" alt="Website">
        <p><strong style="font-family: 'DynaPuff', serif;">Website:</strong> <a href="http://BubblyBliss.com">BubblyBliss.com</a></p>
    </div>
</footer>
</body>
</html>

<?php ob_end_flush(); ?>
