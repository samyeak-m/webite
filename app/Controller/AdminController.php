<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$action = $_POST['action'] ?? null;

if ($action === 'uploadMedia') {
    $targetSubDir = $_POST['targetSubDir'] ?? 'misc';
    $isPremium = (strtolower($_POST['isPremium'] ?? 'no') === 'yes');

    if (empty($_FILES['file'])) {
        echo json_encode(['status' => 'error', 'message' => 'No file uploaded.']);
        exit;
    }

    $fileInput = $_FILES['file'];
    if (!is_array($fileInput['name'])) {
        $fileInput = [
            'name' => [$fileInput['name']],
            'type' => [$fileInput['type']],
            'tmp_name' => [$fileInput['tmp_name']],
            'error' => [$fileInput['error']],
            'size' => [$fileInput['size']],
        ];
    }

    $result = AdminController::uploadMediaFromUpload($fileInput, $targetSubDir, $isPremium);

    if ($result['status'] === 'success') {
        echo json_encode([
            'status' => 'success',
            'message' => 'Upload successful.',
            'path' => $result['path']
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $result['message']]);
    }
    exit;
}



class AdminController
{
    private static $encryptionKey = 'Z4o8v94h+qMZ7ct2iX3Rc+ENvTg1wPDb+qNUZde8j7c=';

    public function index()
    {
        include __DIR__ . '/../../home/admin/adminDashboard.php';
    }

    public function adminHeader()
    {
        include __DIR__ . '/../../home/admin/layout/adminHeader.php';
    }
    public function actionbar($product)
    {
        include __DIR__ . '/../../home/admin/layout/adminActionbar.php';
    }
    public function adminFooter()
    {
        include __DIR__ . '/../../home/admin/layout/adminFooter.php';
    }

    public function adminLogin()
    {
        include __DIR__ . '/../../home/admin/login/adminLogin.php';
    }
    public function adminLogout()
    {
        include __DIR__ . '/../../home/admin/login/adminLogout.php';
    }
    public function adminCompanySettings()
    {
        include __DIR__ . '/../../home/admin/dashboard/companySettings.php';
    }
    public function productDashboard()
    {
        include __DIR__ . '/../../home/admin/dashboard/productDashboard.php';
    }

   public function clientDashboard()
    {
        include __DIR__ . '/../../home/admin/dashboard/clientDashboard.php';
    }

    public function adminCategory()
    {
        include __DIR__ . '/../../home/admin/dashboard/category.php';
    }

    public function companyInfo()
    {
        include __DIR__ . '/../../home/admin/settings/companyInfo.php';

    }
    public function aboutUs()
    {
        include __DIR__ . '/../../home/admin/settings/aboutUs.php';
    }
    public function slider()
    {
        include __DIR__ . '/../../home/admin/settings/slider.php';
    }

    public function productupload($productupload)
    {
        include __DIR__ . '/../../home/admin/upload/productupload.php';
    }


    public static function encrypt($data)
    {
        $iv = substr(self::$encryptionKey, 0, 16);
        $encrypted = openssl_encrypt(
            $data,
            'aes-256-cbc',
            self::$encryptionKey,
            0,
            $iv
        );

        if ($encrypted === false) {
            throw new Exception("Failed to encrypt data.");
        }

        return base64_encode($encrypted);
    }

    public static function decrypt($encryptedData)
    {
        $iv = substr(self::$encryptionKey, 0, 16);
        $decrypted = openssl_decrypt(
            base64_decode($encryptedData),
            'aes-256-cbc',
            self::$encryptionKey,
            0,
            $iv
        );

        if ($decrypted === false) {
            throw new Exception("Failed to decrypt data.");
        }

        return $decrypted;
    }
    public static function uploadMediaFromUpload(array $files, string $targetSubDir, bool $isPremium = false)
    {
        $baseDir = $_SERVER['DOCUMENT_ROOT'] . '/static/img/';
        $targetDir = $baseDir . trim($targetSubDir, '/') . '/';

        if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true)) {
            return ['status' => 'error', 'message' => "Failed to create directory: $targetDir"];
        }

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'avi', 'mov'];
        $paths = [];

        foreach ($files['name'] as $i => $name) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                return ['status' => 'error', 'message' => 'Upload error code: ' . $files['error'][$i]];
            }

            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $baseName = pathinfo($name, PATHINFO_FILENAME);
            $timeStamp = date('Ymd_His');
            $cleanName = preg_replace('/[^a-zA-Z0-9_-]/', '', $baseName);
            $newName = "{$cleanName}_{$timeStamp}" . ($isPremium ? "_0" : "") . ".{$ext}";

            if (!in_array($ext, $allowed)) {
                return ['status' => 'error', 'message' => "Invalid type: $ext. Allowed: " . implode(', ', $allowed)];
            }

            $dest = $targetDir . $newName;
            if (!move_uploaded_file($files['tmp_name'][$i], $dest)) {
                return ['status' => 'error', 'message' => "Failed moving file: $name"];
            }

            $paths[] = "/static/img/" . trim($targetSubDir, '/') . "/{$newName}";
        }

        if ($isPremium) {
            return ['status' => 'success', 'path' => $paths];
        } else {
            return ['status' => 'success', 'path' => $paths[0]];
        }
    }

}
