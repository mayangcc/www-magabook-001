<?php

session_start();
require_once '../BL/user-management.php';
require_once '../helper/sendEmail.php';

$userManagement = new UserManagement();

// User Registration
if (isset($_POST['username'], $_POST['password'], $_POST['firstName'], $_POST['lastName'], $_POST['email'], $_POST['fullAddress'],
    $_POST['birthdate'], $_POST['gender'])) {
    
    $result = $userManagement->registerUser($_POST);

    $name = htmlspecialchars($_POST['firstName'] . ' ' . $_POST['lastName']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $subject = "Welcome to Magabook!";

    if (!$email) {
        die("Invalid email address.");
    }

    $body = "<h1>Welcome to Magabook, $name!</h1>
             <p>Thank you for registering with us. We're excited to have you on board!</p>
             <p>Explore our vast collection of manga and enjoy your reading experience.</p>
             <p>If you have any questions, feel free to contact our support team.</p>
             <p>Happy reading!<br> The Magabook Team</p>";
             
    $result = sendEmail($email, $name, $subject, $body);

if ($result === true) {
    echo "Welcome email sent successfully.";
} else {
    echo "Failed: $result";
}
    exit;
}

// User Update
else if (isset($_POST['upID'], $_POST['upUsername'], $_POST['upPassword'])) {
    $userManagement->updateUserFunc($_POST['upUsername'], $_POST['upPassword'], $_POST['upID']);
    exit;
}
// User Delete
else if (isset($_POST['delID'])) {
    $userManagement->deleteDataFunc($_POST['delID']);
    exit;
}
// User Login
else if (isset($_POST['logUsername'], $_POST['logPassword'])) {
    echo $userManagement->loginUserFunc($_POST['logUsername'], $_POST['logPassword']);
    exit;
}
// User Logout
else if (isset($_POST['logout'])) {
    session_destroy();
    echo "logout";
    exit;
} 
// Search Manga
else if (isset($_POST['searchTerm'])) { 
    $results = $userManagement->searchMangaFunc($_POST['searchTerm']);

    if (empty($results)) {
        echo "<p style='padding:20px;'>No results found.</p>";
        exit;
    }

    foreach ($results as $manga) {
        echo '<div class="card-container">
            <div class="card">
                <img src="../uploads/'.$manga['manga_cover_image'].'">
                <div class="card-overlay">
                    <div class="overlay-stats">
                        <span>'.$manga['chapters_count'].' Chapters</span>
                        <span>'.$manga['views_count'].' Views</span>
                    </div>
                </div>
            </div>
            <div class="card-info">
                <h3>'.$manga['manga_titles'].'</h3>
                <p>'.$manga['manga_authors'].'</p>
            </div>
        </div>';
    }
    exit;
} 
else if (isset($_POST['markNotificationsRead'])) {
    require_once '../model/database.php';
    require_once '../model/magabookModel.php';

    $database = new Database();
    $db = $database->connect();
    $mangaModel = new Manga($db);

    if (isset($_SESSION['user_id'])) {
        $mangaModel->markAllNotificationsAsRead($_SESSION['user_id']);
        echo "success";
    }
    exit;
}
// Invalid Request
else {
    http_response_code(400);
    echo "Bad Request";
    exit;
}

?>
