<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'database.php';
require_once '../controller/adminController.php';

class DBUpdate
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->getConnection();
    }

    public function updateAdmin($id, $username, $password = null)
    {
        try {
            if ($password && !empty(trim($password))) {
                $hashedPassword = AdminController::encrypt($password);
                $sql = "UPDATE admin SET username = :username, password = :password WHERE admin_id = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            } else {
                $sql = "UPDATE admin SET username = :username WHERE admin_id = :id";
                $stmt = $this->conn->prepare($sql);
            }

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->execute();
            return "success: Admin updated successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error updating admin: {$msg}";
        }
    }

    public function updateCompany($id, $name, $number, $phone, $address, $email, $map = null, $logo = null)
    {
        try {
            $sql = "UPDATE company SET company_name = :name, company_number = :number, company_phone = :phone,
                    company_address = :address, company_email = :email, company_map = :map, company_logo = :logo
                    WHERE company_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':number', $number, PDO::PARAM_STR);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':address', $address, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':map', $map, PDO::PARAM_STR);
            $stmt->bindParam(':logo', $logo, PDO::PARAM_STR);
            $stmt->execute();
            return "success: Company updated successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error updating company: {$msg}";
        }
    }

    public function updateAbout($id, $aboutus = null, $about_image = null, $proprieter_name = null, $proprieter_message = null, $proprieter_image = null)
    {
        try {
            $sql = "UPDATE About SET Aboutus = :aboutus, about_image = :about_image, Proprieter_name = :proprieter_name,
                    Proprieter_message = :proprieter_message, Proprieter_image = :proprieter_image WHERE about_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':aboutus', $aboutus, PDO::PARAM_STR);
            $stmt->bindParam(':about_image', $about_image, PDO::PARAM_STR);
            $stmt->bindParam(':proprieter_name', $proprieter_name, PDO::PARAM_STR);
            $stmt->bindParam(':proprieter_message', $proprieter_message, PDO::PARAM_STR);
            $stmt->bindParam(':proprieter_image', $proprieter_image, PDO::PARAM_STR);
            $stmt->execute();
            return "success: About updated successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error updating about: {$msg}";
        }
    }

    public function updateImageSlider($id, $image_url, $display = 1)
    {
        try {
            $sql = "UPDATE ImageSlider SET image_url = :image_url, display = :display WHERE slider_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':image_url', $image_url, PDO::PARAM_STR);
            $stmt->bindParam(':display', $display, PDO::PARAM_BOOL);
            $stmt->execute();
            return "success: ImageSlider updated successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error updating image slider: {$msg}";
        }
    }

    public function updateProduct($id, $name, $description, $image = null, $display = 1)
    {
        try {
            $sql = "UPDATE product SET product_name = :name, product_description = :description,
                    product_image = :image, display = :display WHERE product_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':image', $image, PDO::PARAM_STR);
            $stmt->bindParam(':display', $display, PDO::PARAM_BOOL);
            $stmt->execute();
            return "success: Product updated successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error updating product: {$msg}";
        }
    }

    public function updateClient($id, $name, $image, $display = 1)
    {
        try {
            $sql = "UPDATE client SET client_name = :name, image = :image, display = :display WHERE client_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':image', $image, PDO::PARAM_STR);
            $stmt->bindParam(':display', $display, PDO::PARAM_BOOL);
            $stmt->execute();
            return "success: Client updated successfully.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error updating client: {$msg}";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $function = $_POST['function'] ?? '';
    $AdminController = new AdminController();
    try {
        $functionName = $AdminController->decrypt($function);
    } catch (Exception $e) {
        // If decryption fails, assume it's plain text
        $functionName = $function;
    }

    if (method_exists('DBUpdate', $functionName)) {
        $DBUpdate = new DBUpdate();

        $reflection = new ReflectionMethod('DBUpdate', $functionName);
        $parameters = $reflection->getParameters();
        $args = [];

        foreach ($parameters as $param) {
            $paramName = $param->getName();
            $args[] = $_POST[$paramName] ?? ($param->isDefaultValueAvailable() ? $param->getDefaultValue() : null);
        }

        try {
            $result = $reflection->invokeArgs($DBUpdate, $args);
            echo $result;
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Invalid function name.";
    }
} else {
    echo "Invalid request method.";
}
