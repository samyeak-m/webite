<?php
require_once 'database.php';
require_once '../controller/adminController.php';
$AdminController = new AdminController();

class DBFetch
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function fetchAdmin($id)
    {
        try {
            $sql = "SELECT * FROM admin WHERE admin_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error fetching admin: {$msg}";
        }
    }

    public function fetchCompany()
    {
        try {
            $sql = "SELECT * FROM company";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error fetching companies: {$msg}";
        }
    }

    public function fetchAbout()
    {
        try {
            $sql = "SELECT * FROM About";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error fetching About: {$msg}";
        }
    }

    public function fetchImageSliders()
    {
        try {
            $sql = "SELECT * FROM ImageSlider WHERE display = 1 ORDER BY slider_id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error fetching image sliders: {$msg}";
        }
    }

    public function fetchProducts()
    {
        try {
            $sql = "SELECT product_id, product_name, product_description, product_image
                    FROM product
                    WHERE display = 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error fetching products: {$msg}";
        }
    }

    public function fetchProductById($id)
    {
        try {
            $sql = "SELECT * FROM product WHERE product_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error fetching product: {$msg}";
        }
    }

    public function fetchClient()
    {
        try {
            $sql = "SELECT client_id, client_name, image, display FROM client WHERE display = 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error fetching clients: {$msg}";
        }
    }

    public function fetchClientById($id)
    {
        try {
            $sql = "SELECT * FROM client WHERE client_id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            return "error: Error fetching client: {$msg}";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Content-Type: application/json');
    $funcenc = $_GET['function'] ?? '';
    $func = $AdminController->decrypt($funcenc);
    $dbFetch = new DBFetch();

    if (method_exists($dbFetch, $func)) {
        $param = isset($_GET['id']) ? $_GET['id'] : null;
        $result = $param !== null
            ? call_user_func([$dbFetch, $func], $param)
            : call_user_func([$dbFetch, $func]);
        echo json_encode($result);
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid function']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
