<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
define('cssBase', '/static/css/');
define('imgBase', '/static/img/');
define('jsbase', '/static/js/');
define('headercss', 'layout/header.css');
$css = cssBase . headercss;
$img = imgBase;
echo '<script>';
echo 'var page = "' . $page . '";';
echo '</script>';

$AdminController = new AdminController();
$fetchCompanydetails = $AdminController->encrypt('fetchCompany');
$resetPassword = $AdminController->encrypt('resetMemberPassword'); 
$username = null;
if (isset($_SESSION['username'])) {
    $username = $AdminController->decrypt($_SESSION['username']);
    $username = explode(' ', $username)[0];
    if(isset($_SESSION['user_id'])) {
      $userID = $AdminController->decrypt($_SESSION['user_id']);
    }
    $type = $AdminController->decrypt($_SESSION['type']);
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo $page ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <link rel="stylesheet" href="/static/css/layout/header.css">
  <link rel="icon" type="image/png" href="/">

</head>

<body> 
<div id="resetPasswordModal" class="modal">
    <div class="modal-content resetModal-content">
        <div id="passwordreset-head">
        <h2>Reset Password</h2>
        <span class="close-button" id="closeResetPasswordModal">&times;</span>

        </div>
        <form id="resetPasswordForm">
            <div class="form-row">
                <input type="hidden" name="user_id" id="resetUserId" />
                <input type="password" name="current_password" id="currentPassword" placeholder="Current Password" required />
                <input type="password" name="new_password" id="newPassword" placeholder="New Password" required />
                <input type="password" name="confirm_new_password" id="confirmNewPassword" placeholder="Confirm New Password" required />
            </div>
            <button type="submit" class="reset-password-btn">Reset Password</button>
        </form>
    </div>
</div>

  <header id="header">
    <navbar id="navbar">
      <div class="logo">
        <a href="/"><img loading="lazy" id="logo-img" src="/static/img/logo.png" alt="Company-Logo"
            onerror="this.src='/static/img/errorimg.png'; this.alt='Error Logo image';"></a>
      </div>

      <div class="menunav">
        <a class="anav <?php if ($page === 'Home')
          echo 'active'; ?>" href="/">Home</a>
        <a class="anav <?php if ($page === 'Abouts')
          echo 'active'; ?>" href="/abouts">About Us</a>
       <a href="/allproducts" class="anav">Products</a>
        <a class="anav <?php if ($page === 'Contact')
          echo 'active'; ?>" href="/#contact">Contact Us</a>
          
        <?php 
        if(isset($_SESSION['username'])): 
            if($type === "admin"): 
        ?>
          <a class="anav" href="/logout">Logout</a>
        <?php 
            else: 
        ?>
          <div class="dropdown">
            <a class="anav dropbtn">
            <?php echo ucfirst($username) ?>
            </a>
            <div class="dropdown-content" id="dropdown-content">
              <a class="resetPasswordLink dropnav">Reset Password</a>
              <a href="/logout" class="dropnav">Logout</a>
            </div>
          </div>
        <?php 
            endif;
        endif; 
        ?>
      </div>

      <div class="menuToggle">

        <input type="checkbox" />

        <span></span>
        <span></span>
        <span></span>

        <ul class="menu">

          <a href="/">
            <li>Home</li>
          </a>
          <a href="/abouts">
            <li>About us</li>
          </a>
          <a href="/allproducts">
            <li>Our Products</li>
          </a>
          <a href="/#contact">
            <li>Contact Us</li>
          </a>
          <?php if (isset($_SESSION['username'])): ?>
            <?php if($type === "member"): ?>
            <a  class="resetPasswordLink dropnav"><li>Reset Password</li></a>
          <?php endif; ?>
            <a href="/logout">
              <li>Logout</li>
            </a>
          <?php endif; ?>
        </ul>
      </div>
    </navbar>
  </header>
  <script>
    const fetchCompanydetails = "<?php echo $fetchCompanydetails ?>";
    const resetPassword = "<?php echo $resetPassword ?>"; 
    const userID = <?php echo isset($userID) && $userID ? "'$userID'" : 'null' ?>;
  </script>
  <script src="/static/js/layout/header.js"></script>
