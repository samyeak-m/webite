<?php
require_once 'database.php';

class DBCreate
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->getConnection();
    }

    public function createTables()
    {
        if (!($this->conn instanceof PDO)) {
            echo "<script>console.error('No database connection available.');</script>";
            return;
        }

        $tables = [
            "CREATE TABLE IF NOT EXISTS `admin` (
                `admin_id` INT AUTO_INCREMENT PRIMARY KEY,
                `username` VARCHAR(100) NOT NULL UNIQUE,
                `password` VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            "CREATE TABLE IF NOT EXISTS `company` (
                `company_id`      INT AUTO_INCREMENT PRIMARY KEY,
                `company_name`    VARCHAR(255)      NOT NULL,
                `company_number`  VARCHAR(50)       NOT NULL,
                `company_phone`   VARCHAR(20)       NOT NULL,
                `company_address` VARCHAR(255)      NOT NULL,
                `company_email`   VARCHAR(100)      NOT NULL,
                `company_map`     TEXT              DEFAULT NULL,
                `company_logo`    VARCHAR(255)      NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            "CREATE TABLE IF NOT EXISTS `About` (
                `about_id`            INT AUTO_INCREMENT PRIMARY KEY,
                `Aboutus`             TEXT              DEFAULT NULL,
                `about_image`         VARCHAR(255)      DEFAULT NULL,
                `Proprieter_name`     VARCHAR(100)      DEFAULT NULL,
                `Proprieter_message`  TEXT              DEFAULT NULL,
                `Proprieter_image`    VARCHAR(255)      DEFAULT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            "CREATE TABLE IF NOT EXISTS `ImageSlider` (
                `slider_id` INT AUTO_INCREMENT PRIMARY KEY,
                `image_url` VARCHAR(255)      NOT NULL,
                `display`   BOOLEAN           NOT NULL DEFAULT 1,
                `type` ENUM('mobile', 'desktop') NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            "CREATE TABLE IF NOT EXISTS `product` (
                `product_id`            INT AUTO_INCREMENT PRIMARY KEY,
                `product_name`          VARCHAR(150)      NOT NULL UNIQUE,
                `product_description`   TEXT              DEFAULT NULL,
                `product_image`         VARCHAR(500)      DEFAULT NULL,
                `display`               BOOLEAN           NOT NULL DEFAULT 1
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

            "CREATE TABLE IF NOT EXISTS `client` (
                `client_id`            INT AUTO_INCREMENT PRIMARY KEY,
                `client_name`           VARCHAR(150)      NOT NULL UNIQUE,
                `image`         VARCHAR(500)      DEFAULT NULL,
                `display`               TEXT           NOT NULL DEFAULT 'active'
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",
        ];

        try {
            foreach ($tables as $sql) {
                $this->conn->exec($sql);
            }
            echo "<script>console.log('✅ All tables created successfully or already exist.');</script>";
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            echo "<script>console.error('❌ Error creating tables: {$msg}');</script>";
        }
    }
}
