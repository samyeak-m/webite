<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="/static/css/log/login.css">

<section class="login-container">
    <div class="form-wrapper" id="login">
        <h1> ADMIN LOGIN PAGE</h1>
        <form id="loginForm">
            <input type="text" name="phone" placeholder="USER-NAME" />
            <input type="password" name="password" placeholder="PASSWORD" />
            <button>Login</button>
        </form>
    </div>
</section>
<?php
$AdminController = new AdminController();
$fetchAdmin = $AdminController->encrypt('fetchAdmin');
?>
<script>
    const fetchAdminlog = '<?php echo $fetchAdmin; ?>';
</script>
<script src="/static/js/admin/login/adminLogin.js"></script>