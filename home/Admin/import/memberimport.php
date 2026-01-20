<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/controller/adminController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    $handle = fopen($file, 'r');
    if ($handle === false) {
        echo json_encode(['success' => false, 'message' => 'Cannot open uploaded CSV file.']);
        exit;
    }

    $rowIndex = 0;
    $import = [];
    $debugMessage = "";

    while (($data = fgetcsv($handle, 1000, ',')) !== false) {
        $rowIndex++;
        if ($rowIndex == 1) {
            continue;
        }

        $name = trim($data[0]);
        $phone = trim($data[1]);
        $email = trim($data[2]);
        $password = trim($data[3]);

        if (empty($name) || empty($phone) || empty($email) || empty($password)) {
            $debugMessage .= "Row $rowIndex: Missing required fields.\n";
            continue;
        }

        $AdminController = new AdminController();
        $functionurl = $AdminController->encrypt('insertMember');

        $import[] = [
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'password' => $password,
            'function' => $functionurl,
            'debug' => $debugMessage,
        ];
    }
    fclose($handle);

    if (empty($import)) {
        echo json_encode(['success' => false, 'message' => 'No valid members found in the CSV file.', 'debug' => $debugMessage]);
        exit;
    }

    echo json_encode(['success' => true, 'members' => $import, 'debug' => $debugMessage]);
    exit;
}