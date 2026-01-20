<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'database.php';
require_once '../controller/adminController.php';
class DBCheck
{
    private $conn;
    public function __construct()
    {
        $this->conn = (new Database())->getConnection();
    }

    public function fetchAdmin($username, $password)
    {
        try {
            $sql = "SELECT * FROM admin WHERE username = :username";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin) {
                $decryptedPassword = AdminController::decrypt($admin['password']);

                if ($password === $decryptedPassword) {
                    session_start();
                    $_SESSION['admin_id'] = AdminController::encrypt($admin['admin_id']);
                    $_SESSION['username'] = AdminController::encrypt($admin['username']);
                    $_SESSION['type'] = AdminController::encrypt('admin');
                    return "success: login successfully.";
                } else {
                    return "error:Invalid username or password";
                }
            } else {
                return "error:Invalid username or password";
            }
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error : {$msg}";
        } catch (Exception $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error : {$msg}";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $functionName = $_POST['function'] ?? '';
    $decryptedFunctionName = AdminController::decrypt($functionName);

    if (method_exists('DBCheck', $decryptedFunctionName)) {
        $DBCheck = new DBCheck();

        $reflection = new ReflectionMethod('DBCheck', $decryptedFunctionName);
        $parameters = $reflection->getParameters();
        $args = [];

        foreach ($parameters as $param) {
            $paramName = $param->getName();
            $args[] = $_POST[$paramName] ?? ($param->isDefaultValueAvailable() ? $param->getDefaultValue() : null);
        }

        try {
            $result = $reflection->invokeArgs($DBCheck, $args);

            echo $result;
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Invalid function name.";
    }
}
