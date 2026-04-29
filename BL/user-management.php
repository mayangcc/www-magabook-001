<?php
require_once '../model/database.php';
require_once '../model/magabookModel.php';

    class UserManagement {
        private $regsModel;
        
        public function __construct() {
            $database = new Database(); //class Database is from database.php and we are creating an instance of it to connect to the database
            $db = $database->connect();

            $this->regsModel = new Registration($db);
        }
    
    public function checkDuplicateUser($username, $email) {
        return $this->regsModel->checkDuplicate($username, $email);
    }    

    public function addUserFunc($username, $password, $firstName, $lastName, $email, $fullAddress, $dateOfBirth, $gender) {
    try {
        if($this->regsModel->createRegistration($username, $password, $firstName, $lastName, $email, $fullAddress, $dateOfBirth, $gender)) {
            echo "User is added successfully.";
        } else {
            echo "Error encountered while adding user.";
        }
    } 
    catch (InvalidArgumentException $ex) {
        http_response_code(500); 
        echo $ex->getMessage();
        exit;
    }   
    }

    public function updateUserFunc($username, $password, $usersID) {
            if($this->regsModel->updateRegistration($username,$password, $usersID)) {
                echo "Updated the user successfully";
             } else {
                echo "Error is encountered while updating the user";
                
            }
    }


    public function deleteDataFunc($usersID) {
         if($this->regsModel->deleteRegistration($usersID)) {
                echo "User is deleted successfully";
             } else {
                echo "Error is encountered while deleting the user";
                
            }
    }

    public function getUserFunc(){ //to show the data in the table
        $response = $this->regsModel->readRegistration();
            return $response->fetchAll(PDO::FETCH_ASSOC);
        //  return $_SESSION["userArray"];
    } 

    public function loginUserFunc($username, $password) {
        $user = $this->regsModel->getUserByUsername($username);

        if ($user && password_verify($password, $user['users_password'])) {
            
            // ✅ Store session
            $_SESSION['user_id'] = $user['users_id'];
            $_SESSION['username'] = $user['users_username'];

            return "success";
        } else {
            return "invalid";
        }
    }

    public function registerUser($data) {
        // Password validation
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()-+_=.\/|< >]).{8,}$/', $data['password'])) {
            return ["status" => "error", "message" => "Weak password"];
        }
  
        // Age validation
        $today = new DateTime();
        $birth = new DateTime($data['birthdate']);
        $age = $today->diff($birth)->y;

        if ($age < 18) {
            return ["status" => "error", "message" => "You must be at least 18"];
        }

        // Duplicate check
        $existingUser = $this->checkDuplicateUser($data['username'], $data['email']);

        if ($existingUser) {
            return ["status" => "error", "message" => "User already exists"];
        }

        $this->addUserFunc(
            $data['username'],
            $data['password'],
            $data['firstName'],
            $data['lastName'],
            $data['email'],
            $data['fullAddress'],
            $data['birthdate'],
            $data['gender']
        );

        return ["status" => "success"];
    }

    public function searchMangaFunc($keyword) {
        require_once '../model/database.php';
        require_once '../model/magabookModel.php';

        $database = new Database();
        $db = $database->connect();

        $mangaModel = new Manga($db);

        return $mangaModel->searchManga($keyword);
    }
}