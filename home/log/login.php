<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="/static/css/log/login.css">

<section class="login-container">
    <div class="form-wrapper" id="login">
        <h1>LOGIN PAGE</h1>
        <form id="loginForm">
            <input required type="tel" pattern="[0-9]*" inputmode="numeric" name="phone" placeholder="PHONE NUMBER" />
            <input required type="password" name="password" placeholder="PASSWORD" />
            <button>Login</button>
        </form>
    </div>
</section>
<?php
$AdminController = new AdminController();
$fetchMember = $AdminController->encrypt('fetchMember');
?>
<script>
    const fetchMemLogin = '<?php echo $fetchMember; ?>';
</script>
<script src="/static/js/login/login.js"></script>