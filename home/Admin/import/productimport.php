<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/controller/adminController.php';

$uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/static/img/csvimg/';
$debugMessage = "";

function extractZip($zipPath, $extractTo)
{
    $zip = new ZipArchive();
    if ($zip->open($zipPath) === TRUE) {
        $zip->extractTo($extractTo);
        $zip->close();
        return true;
    }
    return false;
}

function findFileInDirectory($directory, $fileName)
{
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
    foreach ($iterator as $file) {
        if ($file->getFilename() === $fileName) {
            return $file->getPathname();
        }
    }
    return false;
}

function deleteDirectory($directory)
{
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );

    foreach ($iterator as $file) {
        if ($file->isDir()) {
            rmdir($file->getPathname());
        } else {
            unlink($file->getPathname());
        }
    }

    return rmdir($directory);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file']) && isset($_FILES['images_zip']) && isset($_POST['function'])) {
    $function = $_POST['function'];
    $imageDir = $_SERVER['DOCUMENT_ROOT'] . '/static/img/' . $function . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $zipTmpPath = $_FILES['images_zip']['tmp_name'];
    if (!extractZip($zipTmpPath, $uploadDir)) {
        $debugMessage .= "Failed to extract ZIP file: $zipTmpPath to $uploadDir\n";
    } else {
        error_log("ZIP file extracted successfully to $uploadDir\n");
    }

    if (!is_dir($imageDir)) {
        mkdir($imageDir, 0777, true);
        error_log("Created premium directory: $imageDir\n");
    }

    $file = $_FILES['csv_file']['tmp_name'];
    $handle = fopen($file, 'r');
    if ($handle === false) {
        $debugMessage .= "Cannot open uploaded CSV file.\n";
    } else {
        error_log("CSV file opened successfully.\n");
    }

    $import = [];
    $rowIndex = 0;

    while (($data = fgetcsv($handle, 1000, ',')) !== false) {
        $rowIndex++;
        if ($rowIndex == 1) {
            continue;
        }

        $name = trim($data[0]);
        $description = trim($data[1]);
        $category_id = trim($data[2]);
        $imageNames = trim($data[3]);

        $time = date('Ymd_His');
        $productSafe = preg_replace('/[^a-zA-Z0-9_-]/', '', $name);

        $isPremium = ($function === 'PremiumProduct');
        $imageNameArr = $isPremium ? preg_split('/[,;]/', $imageNames) : [$imageNames];
        $imageUrls = [];

        foreach ($imageNameArr as $imgIndex => $imageName) {
            $imageName = trim($imageName);
            if (!$imageName)
                continue;

            $imageBase = pathinfo($imageName, PATHINFO_FILENAME);
            $imageExt = pathinfo($imageName, PATHINFO_EXTENSION);
            $newImageName = $isPremium
                ? "{$productSafe}_{$imageBase}_{$time}_{$imgIndex}." . $imageExt
                : "{$productSafe}_{$imageBase}_{$time}." . $imageExt;

            $srcImagePath = findFileInDirectory($uploadDir, $imageName);
            $destImagePath = $imageDir . $newImageName;
            $imageUrl = "/static/img/" . $function . "/" . $newImageName;

            if ($srcImagePath) {
                if (copy($srcImagePath, $destImagePath)) {
                    error_log("Image copied successfully: $srcImagePath to $destImagePath\n");
                    $imageUrls[] = $imageUrl;
                } else {
                    $debugMessage .= "Failed to copy image: $srcImagePath to $destImagePath\n";
                }
            } else {
                $debugMessage .= "Source image does not exist: $imageName in $uploadDir\n";
            }

            if (!$isPremium)
                break;
        }

        $AdminController = new AdminController();
        $functionurl = $AdminController->encrypt('insert' . $function);

        $import[] = [
            'name' => $name,
            'description' => $description,
            'category_id' => $category_id,
            'image_url' => $isPremium ? json_encode($imageUrls) : ($imageUrls[0] ?? null),
            'function' => $functionurl,
            'debug' => $debugMessage,
        ];
    }
    fclose($handle);

    if (deleteDirectory($uploadDir)) {
        error_log("Extracted folder deleted successfully: $uploadDir\n");
    } else {
        $debugMessage .= "Failed to delete extracted folder: $uploadDir\n";
    }

    header('Content-Type: application/json');
    echo json_encode($import);
    exit;
}
