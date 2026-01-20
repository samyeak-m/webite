<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'database.php';
require_once '../controller/adminController.php';

class DBDelete
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->getConnection();
    }

    public function deleteCompany($id)
    {
        try {
            $sql = "UPDATE company SET display = 0 WHERE company_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return "success: Company ID {$id} marked as deleted.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error marking company as deleted: {$msg}";
        }
    }

    public function deleteAbout($id)
    {
        try {
            $sql = "UPDATE About SET display = 0 WHERE about_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return "success: About ID {$id} marked as deleted.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error marking About as deleted: {$msg}";
        }
    }

    public function deleteImageSlider($id)
    {
        try {
            $sql = "UPDATE ImageSlider SET display = 0 WHERE slider_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return "success: ImageSlider ID {$id} marked as deleted.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error marking ImageSlider as deleted: {$msg}";
        }
    }

    public function deleteProduct($id)
    {
        try {
            $sql = "UPDATE product SET display = 0 WHERE product_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return "success: Product ID {$id} marked as deleted.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error marking product as deleted: {$msg}";
        }
    }

    public function deleteClient($id)
    {
        try {
            $sql = "UPDATE client SET display = 0 WHERE client_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return "success: Client ID {$id} marked as deleted.";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error marking client as deleted: {$msg}";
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

    if (method_exists('DBDelete', $functionName)) {
        $DBDelete = new DBDelete();

        $reflection = new ReflectionMethod('DBDelete', $functionName);
        $parameters = $reflection->getParameters();
        $args = [];

        foreach ($parameters as $param) {
            $paramName = $param->getName();
            $args[] = $_POST[$paramName] ?? ($param->isDefaultValueAvailable() ? $param->getDefaultValue() : null);
        }

        try {
            $result = $reflection->invokeArgs($DBDelete, $args);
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
