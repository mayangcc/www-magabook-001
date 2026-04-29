<?php 
    session_start();
    require_once '../BL/user-management.php';
    $userManagement = new userManagement();
    $users = $userManagement->getUserFunc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magabook - Log-In</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="../scripts/service.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="registration.css">
    <link href="https://fonts.googleapis.com/css2?family=Concert+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="sakura" style="left:10%; animation-duration: 8s;">🌸</div>
    <div class="sakura" style="left:30%; animation-duration: 10s;">🌸</div>
    <div class="sakura" style="left:50%; animation-duration: 7s;">🌸</div>
    <div class="sakura" style="left:70%; animation-duration: 12s;">🌸</div>
    <div class="sakura" style="left:85%; animation-duration: 9s;">🌸</div>
    <div class="row">
    
    <div class="header">
        <img src="../assets/chopper.png" alt="chopper-logo" class="chopper-logo" onclick="redirectfunc(1)">
        <h1 class="website-title" onclick="redirectfunc(1)">Ma(n)gabook</h1>
    </div>

    <div class="row">

        <div class="col middle">
            <h1 class="register-title">LOG IN</h1>

            <form id="loginForm" onsubmit="loginFunc(event)">
            <div class="input-field">
                <label for="txtUsername">Username</label><br>
                <input type="text" id="txtUsername" name="username" placeholder="Username" maxlength="15" required>
            </div>

            <div class="input-field">
                <label for="txtPassword">Password</label><br>
                <div class="password-wrapper">
                    <input type="password" id="txtPassword" name="password" placeholder="Password" required>
                    <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
                </div>                                        <!-- wala pa pong forgot password page-->
                <label for="txtPassword" class="forgot-link" onclick="redirectfunc(0)">Forgot Password?</label>
            </div>

            <button type="submit">LOG IN</button><br>

            <div style="text-align: center;">
                <label>Don't have an account? <a class="login-link"  style="text-decoration: underline;" onclick="redirectfunc(3)">Register Here</a></label>
            </div>
        </div>
    </div>


</div>

 </body>
</html>