<?php 
class Registration {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function checkDuplicate($username, $email) {
        $query = "SELECT * FROM tbl_users 
                WHERE users_username = :users_username 
                OR users_email = :users_email";

        $response = $this->conn->prepare($query);
        $response->bindParam(":users_username", $username);
        $response->bindParam(":users_email", $email);
        $response->execute();

        return $response->fetch(PDO::FETCH_ASSOC);
    }

    public function createRegistration($username, $password, $firstName, $lastName, $email, $address, $birthdate, $gender) {

        $query = "INSERT INTO tbl_users 
        (users_username, users_password, users_firstName, users_lastName, users_email, users_fullAddress, users_birthdate, users_gender, users_createdAt, users_updatedAt) 
        VALUES 
        (:users_username, :users_password, :users_firstName, :users_lastName, :users_email, :users_fullAddress, :users_birthdate, :users_gender, :users_createdAt, :users_updatedAt)";

        $response = $this->conn->prepare($query);

        date_default_timezone_set('Asia/Manila');
        $currentDateTime = date('Y-m-d H:i:s');

        // HASH PASSWORD mas recommend ang argon and dapat ARGON gamitin sa future
        $hashedPassword = password_hash($password, PASSWORD_ARGON2ID);
        
        $response->bindParam(":users_username", $username);
        $response->bindParam(":users_password", $hashedPassword);
        $response->bindParam(":users_firstName", $firstName);
        $response->bindParam(":users_lastName", $lastName);
        $response->bindParam(":users_email", $email);
        $response->bindParam(":users_fullAddress", $address);
        $response->bindParam(":users_birthdate", $birthdate);
        $response->bindParam(":users_gender", $gender);
        $response->bindParam(":users_createdAt", $currentDateTime);
        $response->bindParam(":users_updatedAt", $currentDateTime);


        return $response->execute();
    }
    

    public function readRegistration() { //to show the data in the table
    $query = "SELECT * FROM tbl_users";
            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
    }

    
    public function verifyLogin($username, $password) {
        $user = $this->getUserByUsername($username);
        
        if($user) {
            $password_check = password_verify($password, $user['users_password']);
            if($password_check) {
                return $user; // Login successful
            } else {
                return false; // Invalid password
            }
        }
        return false; // User not found
    }

    public function getUserByUsername($username) {
    $query = "SELECT * FROM tbl_users WHERE users_username = :users_username";
        $response = $this->conn->prepare($query);
        $response->bindParam(":users_username", $username);
        $response->execute();
        return $response->fetch(PDO::FETCH_ASSOC);
    }

    public function updateRegistration($username, $password, $usersID) { // hindi ko pa po 'to ginagamit
            $query = "UPDATE tbl_users SET users_username = :users_username, users_password = :users_password, users_updatedAt = :users_updatedAt WHERE users_id = :users_id";
            $response = $this->conn->prepare($query);
            
            date_default_timezone_set('Asia/Manila');
            $currentDateTime = date("Y-m-d H:i:s");

            $response->bindParam(":users_username", $username);
            $response->bindParam(":users_password", $password);
            $response->bindParam(":users_id", $usersID);
            $response->bindParam(":users_updatedAt", $currentDateTime);

            $response->execute();
            return $response;
    }

    public function deleteRegistration($usersID) { // hindi ko pa rin po 'to ginagamit
            $query = "DELETE FROM tbl_users WHERE users_id = :users_id";
            $response = $this->conn->prepare($query);
            $response->bindParam(":users_id", $usersID);
            $response->execute();
            return $response;
    }
} 

class Manga {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // FEATURED (Latest Manga)
    public function getLatestManga() {
        $query = "SELECT 
                    manga_id,
                    manga_titles,
                    manga_cover_image,
                    manga_authors,
                    manga_views
                FROM TBL_MANGA
                ORDER BY manga_createdAt DESC
                LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getMangaList() {
        $query = "SELECT 
                    m.manga_id,
                    m.manga_titles,
                    m.manga_cover_image,
                    m.manga_authors,
                    m.manga_views AS views_count,
                    COUNT(c.manga_chapters_id) AS chapters_count
                
                FROM TBL_MANGA m
                
                LEFT JOIN TBL_MANGA_CHAPTERS c 
                ON m.manga_id = c.manga_id
                
                GROUP BY m.manga_id
                
                ORDER BY m.manga_createdAt DESC
                LIMIT 28";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHottestManga() {
    $query = "SELECT 
                m.manga_id,
                m.manga_titles,
                m.manga_cover_image,
                m.manga_authors

              FROM TBL_MANGA m
              ORDER BY m.manga_views DESC
              LIMIT 10";


    $stmt = $this->conn->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function hasUnreadNotifications($userId) {
        $query = "SELECT COUNT(*) FROM tbl_notifications 
                WHERE users_id = :users_id AND is_read = 'N'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":users_id", $userId);
        $stmt->execute();
        
        return $stmt->fetchColumn() > 0;
    }

    public function getUserNotifications($userId) {
        $query = "SELECT * FROM tbl_notifications
                WHERE users_id = :users_id
                ORDER BY notifications_createdAt DESC
                LIMIT 10";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":users_id", $userId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAllNotificationsAsRead($userId) {
        $query = "UPDATE tbl_notifications 
                SET is_read = 'Y' 
                WHERE users_id = :users_id AND is_read = 'N'";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":users_id", $userId);
        return $stmt->execute();
    }

    public function searchManga($keyword) {
    $query = "SELECT 
                m.manga_id,
                m.manga_titles,
                m.manga_cover_image,
                m.manga_authors,
                m.manga_views AS views_count,
                COUNT(c.manga_chapters_id) AS chapters_count

              FROM TBL_MANGA m

              LEFT JOIN TBL_MANGA_CHAPTERS c 
              ON m.manga_id = c.manga_id

              WHERE m.manga_titles LIKE :keyword
                 OR m.manga_authors LIKE :keyword

              GROUP BY m.manga_id

              ORDER BY m.manga_titles ASC";

    $stmt = $this->conn->prepare($query);

    $keyword = "%" . $keyword . "%";
    $stmt->bindParam(':keyword', $keyword);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}

?>