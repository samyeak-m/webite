<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'database.php';
require_once '../controller/adminController.php';

class DBInsert
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->getConnection();
    }

    public function insertAdmin($username, $password)
    {
        try {
            $hashedPassword = AdminController::encrypt($password);
            $sql = "INSERT INTO admin (username, password) VALUES (:username, :password)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->execute();
            return "success: Admin {$username} inserted successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error inserting admin: {$msg}";
        }
    }

    public function insertCompany($name, $number, $phone, $address, $email, $map = null, $logo = null)
    {
        try {
            $sql = "INSERT INTO company (company_name, company_number, company_phone, company_address, company_email, company_map, company_logo)
                    VALUES (:name, :number, :phone, :address, :email, :map, :logo)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':number', $number, PDO::PARAM_STR);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':address', $address, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':map', $map, PDO::PARAM_STR);
            $stmt->bindParam(':logo', $logo, PDO::PARAM_STR);
            $stmt->execute();
            return "success: Company {$name} inserted successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error inserting company: {$msg}";
        }
    }

    public function insertAbout($aboutus = null, $about_image = null, $proprieter_name = null, $proprieter_message = null, $proprieter_image = null)
    {
        try {
            $sql = "INSERT INTO About (Aboutus, about_image, Proprieter_name, Proprieter_message, Proprieter_image)
                    VALUES (:aboutus, :about_image, :proprieter_name, :proprieter_message, :proprieter_image)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':aboutus', $aboutus, PDO::PARAM_STR);
            $stmt->bindParam(':about_image', $about_image, PDO::PARAM_STR);
            $stmt->bindParam(':proprieter_name', $proprieter_name, PDO::PARAM_STR);
            $stmt->bindParam(':proprieter_message', $proprieter_message, PDO::PARAM_STR);
            $stmt->bindParam(':proprieter_image', $proprieter_image, PDO::PARAM_STR);
            $stmt->execute();
            return "success: About inserted successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error inserting about: {$msg}";
        }
    }

    public function insertImageSlider($image_url, $type, $display = 1)
    {
        try {
            $sql = "INSERT INTO ImageSlider (image_url, type, display) VALUES (:image_url, :type, :display)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':image_url', $image_url, PDO::PARAM_STR);
            $stmt->bindParam(':type', $type, PDO::PARAM_STR);
            $stmt->bindParam(':display', $display, PDO::PARAM_BOOL);
            $stmt->execute();
            return "success: ImageSlider inserted successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error inserting image slider: {$msg}";
        }
    }

    public function insertProduct($name, $description, $image = null, $display = 1)
    {
        try {
            $sql = "INSERT INTO product (product_name, product_description, product_image, display)
                    VALUES (:name, :description, :image, :display)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':image', $image, PDO::PARAM_STR);
            $stmt->bindParam(':display', $display, PDO::PARAM_BOOL);
            $stmt->execute();
            return "success: Product {$name} inserted successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error inserting product: {$msg}";
        }
    }

   public function insertClient($name, $image = null, $display = 1)
{
    try {
        $sql = "INSERT INTO client (client_name, image, display)
                VALUES (:name, :image, :display)";
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':image', $image, PDO::PARAM_STR);
        $stmt->bindParam(':display', $display, PDO::PARAM_INT);

        $stmt->execute();
        return "success: Client {$name} inserted successfully.";
    } catch (PDOException $e) {
        return "detail : ".$name.$image." error: Error inserting client: " . $e->getMessage();
    }
}

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $funcenc = $_POST['function'] ?? '';
    $AdminController = new AdminController();
    try {
        $functionName = $AdminController->decrypt($funcenc);
    } catch (Exception $e) {
        // If decryption fails, assume it's plain text
        $functionName = $funcenc;
    }

    if (method_exists('DBInsert', $functionName)) {
        $dbInsert = new DBInsert();

        $reflection = new ReflectionMethod('DBInsert', $functionName);
        $parameters = $reflection->getParameters();
        $args = [];

        foreach ($parameters as $param) {
            $paramName = $param->getName();
            $args[] = $_POST[$paramName] ?? ($param->isDefaultValueAvailable() ? $param->getDefaultValue() : null);
        }

        try {
            $result = $reflection->invokeArgs($dbInsert, $args);
            echo $result;
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Invalid function name.";
    }
}

