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
    <title>Magabook - Registration</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="../scripts/service.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="registration.css">
    <link href="https://fonts.googleapis.com/css2?family=Concert+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    
    <!-- I added a sakura effect as I want to make a Valentine's Day themed registration form.  -->
    <div class="sakura" style="left:10%; animation-duration: 8s;">🌸</div>
    <div class="sakura" style="left:30%; animation-duration: 10s;">🌸</div>
    <div class="sakura" style="left:50%; animation-duration: 7s;">🌸</div>
    <div class="sakura" style="left:70%; animation-duration: 12s;">🌸</div>
    <div class="sakura" style="left:85%; animation-duration: 9s;">🌸</div>


    <div class="header">
        <img src="../assets/chopper.png" alt="chopper-logo" class="chopper-logo" onclick="redirectfunc(1)">
        <h1 class="website-title" onclick="redirectfunc(1)">Ma(n)gabook</h1>
    </div>

    <div class="row">

        <div class="col middle">
            <h1 class="register-title">REGISTER</h1>
            <form id="registrationForm" onsubmit="createAccFunc(event)">
                <div class="input-group two">
                    <div class="input-field">
                        <label for="txtUsername">Username</label><br>
                        <input type="text" id="txtUsername" name="username" placeholder="Username" maxlength="15" required>
                    </div>

                    <div class="input-field">
                        <label for="txtPassword">Password</label><br>
                        <div class="password-wrapper">
                            <input type="password" id="txtPassword" name="password" placeholder="Password" required>
                            <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
                        </div>
                    </div>
                </div>
                
                <div class="input-group two">
                    <div class="input-field">
                        <label for="txtFirstName">First Name</label><br>
                        <input type="text" id="txtFirstName" name="firstName" placeholder="First Name" required>
                    </div>

                    <div class="input-field">
                        <label for="txtLastName">Last Name</label><br>
                        <input type="text" id="txtLastName" name="lastName" placeholder="Last Name" required>
                    </div>  
                </div>
               
                <div class="input-field">
                    <label for="txtEmail">Email</label><br>
                    <input type="email" id="txtEmail" name="email" placeholder="Email" required>
                </div>

                <div class="input-field">
                    <label for="txtFullAddress">Full Address</label><br>
                    <input type="text" id="txtFullAddress" name="fullAddress" placeholder="House No./Unit No., Building, Street" required>
                </div>

                <div class="input-group">
                    <div class="input-field">
                        <label>Province</label><br>
                        <select id="txtProvince" required></select>
                    </div>

                    <div class="input-field">
                        <label>City / Municipality</label><br>
                        <select id="txtCity" required></select>
                    </div>

                    <div class="input-field">
                        <label>Barangay</label><br>
                        <select id="txtBarangay" required></select>
                    </div>
                </div>

                <div class="input-group two">
                    <div class="input-field">
                        <label for="txtDateOfBirth">Date of Birth</label><br>
                        <div class="date-wrapper">
                            <input type="text" name="birthdate" id="txtDateOfBirth" placeholder="YYYY-MM-DD" required>
                            <i class="fa-solid fa-calendar calendar-icon"></i>
                        </div>
                    </div>

                    <div class="input-field">
                        <label for="txtGender">Gender</label><br>
                        <select name="gender" id="txtGender" required>
                            <option value="" disabled selected>Select your gender</option>      
                            <option value="Male">Male</option>  
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>


                <button type="submit">CREATE ACCOUNT</button><br>

                <div style="text-align: center;">
                    <label>Already have an account? <a class="login-link"  style="text-decoration: underline;" onclick="redirectfunc(2)">Log In Here</a></label>
                </div>
            </form>
        </div>

        <div class="col right">   
        </div>
    </div>

</body>
</html>