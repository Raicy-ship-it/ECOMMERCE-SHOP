<?php
// Start secure session management
session_start();

// Mock database validation for our e-commerce store demo
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        // Simple demo credentials
        if ($email === "mwendejosphine25@gmail.com" && $password === "9217@Raicy") {
            $_SESSION['user'] = $email;
            $message = "<p style='color: #155724; background: #d4edda; padding: 10px; border-radius: 5px; margin: 0 auto 15px; max-width: 60%;'>Login Successful!</p>";
        } else {
            $message = "<p style='color: #721c24; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 0 auto 15px; max-width: 60%;'>Invalid email or password.</p>";
        }
    } else {
        $message = "<p style='color: #856404; background: #fff3cd; padding: 10px; border-radius: 5px; margin: 0 auto 15px; max-width: 60%;'>Please fill in all fields.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Store - Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #1e88bc;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
            min-height: 100vh;
            position: relative;
        }

        /* Top Left Logo Box Positioning */
        .logo-container {
            position: absolute;
            top: 25px;
            left: 25px;
        }

        .logo-box {
            background-color: #ff8a75;
            color: #212529;
            width: 140px;
            padding: 18px 0;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            letter-spacing: 1px;
            border-radius: 10px;
        }

        /* Centered Login Flow Container */
        .login-wrapper {
            width: 100%;
            max-width: 460px;
            margin: 0 auto;
            padding-top: 140px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 22px;
        }

        /* Input Styling to match design mockup */
        .input-field {
            width: 100%;
            background-color: #ff8a75;
            border: none;
            color: #212529;
            padding: 16px 20px;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1px;
            text-align: center;
            border-radius: 12px;
            outline: none;
            box-sizing: border-box;
        }

        .input-field::placeholder {
            color: #212529;
            opacity: 0.8;
        }

        /* Button Styling Hierarchy matching layout dimensions */
        .btn-login {
            width: 60%;
            background-color: #ff8a75;
            border: none;
            color: #212529;
            padding: 14px 0;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1px;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 5px;
            margin-bottom: 14px;
            display: inline-block;
        }

        .btn-signup {
            width: 60%;
            background-color: #ff8a75;
            border: none;
            color: #212529;
            padding: 14px 0;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-login:hover, .btn-signup:hover, .input-field:focus {
            opacity: 0.9;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .status-message-box {
            width: 100%;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="logo-container">
        <div class="logo-box">mystore</div>
    </div>

    <div class="login-wrapper">
        
        <div class="status-message-box">
            <?php echo $message; ?>
        </div>

        <form action="login.php" method="POST">
            
            <div class="form-group">
                <input type="email" name="email" class="input-field" placeholder="EMAIL" required autocomplete="off">
            </div>

            <div class="form-group">
                <input type="password" name="password" class="input-field" placeholder="PASSWORD" required>
            </div>

            <button type="submit" class="btn-login">LOG IN</button>
            
            <br>

            <a href="#" class="btn-signup">SIGN UP</a>

        </form>
    </div>

</body>
</html>