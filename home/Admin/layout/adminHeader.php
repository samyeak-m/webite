<?php
$AdminController = new AdminController();
$decryptedusername = $AdminController->decrypt($_SESSION['username']);
$decryptedType = $AdminController->decrypt($_SESSION['type']);
$companyDetails = $AdminController->encrypt('fetchCompany');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/static/img/logo.png" id="favicon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="/static/css/admin/layout/adminHeader.css">
    <title>Admin Site</title>
    <script>
        const fetchCompanydetails = "<?php echo $companyDetails ?>";
    </script>
</head>

<body>
    <div class="sidebar" id="sidebar">

        <div class="sidebar-menu">
            <div class="menu-item chevronButton">
                <a class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="25" height="25">
                        <path
                            d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z" />
                    </svg>
                </a>
            </div>
            <div class="menu-item">
                <a href="/admin/adminDashboard" class="menu-link 
                    <?php echo ($_SERVER['REQUEST_URI'] == '/admin') ? 'active' : ''; ?>">
                    <span class="menu-text">Dashboard</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="/admin/productDashboard" class="menu-link
                    <?php echo ($_SERVER['REQUEST_URI'] == '/admin/productDashboard') ? 'active' : ''; ?>">
                    <span class="menu-text">Product</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="/admin/clientDashboard" class="menu-link
                    <?php echo ($_SERVER['REQUEST_URI'] == '/admin/clientDashboard') ? 'active' : ''; ?>">
                    <span class="menu-text">Client</span>
                </a>
            </div>
            
            
            <div class="menu-item">
                <a href="/admin/adminCompanySettings" class="menu-link 
                    <?php echo ($_SERVER['REQUEST_URI'] == '/admin/adminCompanySettings') ? 'active' : ''; ?>">
                    <span class="menu-text">Company Settings</span>
                </a>
            </div>

        </div>
    </div>


    <div id="navbarMobile">
        <div id="hamburger-button"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="35" height="35">
                <path
                    d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z" />
            </svg>
        </div>
        <div id="navLogo"><img src="/" id="logo-img" alt="Logo"></div>
        <div id="navLogout-button">Logout</div>

    </div>

    <script src="/static/js/admin/nav.js"></script>
</body>

</html>