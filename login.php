<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login | Dashboard Monitoring Lingkungan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    background:linear-gradient(135deg,#005BAC,#00AEEF);

}

.container-login{

    width:1100px;

    height:620px;

    display:flex;

    background:#fff;

    border-radius:25px;

    overflow:hidden;

    box-shadow:0 20px 45px rgba(0,0,0,.25);

}

.left{

    width:55%;

    background:linear-gradient(rgba(0,91,172,.85),rgba(0,91,172,.85)),
    url('assets/img/bg-pln.jpg');

    background-size:cover;

    background-position:center;

    color:white;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:60px;

}

.left h1{

    font-size:40px;

    font-weight:700;

}

.left p{

    font-size:18px;

    margin-top:20px;

    line-height:32px;

}

.right{

    width:45%;

    display:flex;

    justify-content:center;

    align-items:center;

}

.login-box{

    width:360px;

}

.logo{

    width:130px;

    margin:auto;

    display:block;

    margin-bottom:20px;

}

.login-box h3{

    text-align:center;

    color:#005BAC;

    font-weight:700;

}

.login-box p{

    text-align:center;

    color:#666;

    margin-bottom:35px;

}

.form-control{

    height:52px;

    border-radius:12px;

}

.btn-login{

    width:100%;

    height:50px;

    border-radius:12px;

    background:#005BAC;

    color:white;

    font-weight:bold;

    border:none;

    transition:.3s;

}

.btn-login:hover{

    background:#004080;

}

.footer{

    text-align:center;

    margin-top:20px;

    color:#888;

    font-size:13px;

}

</style>

</head>

<body>

<div class="container-login">

    <div class="left">

        <div>

            <h1>Dashboard Monitoring Lingkungan</h1>

            <p>
                Dashboard Pendataan Sampah 
                <br><br>
                PLN Indonesia Power
                <br>
                UBP Keramasan
            </p>

        </div>

    </div>

    <div class="right">

        <div class="login-box">

            <img src="assets/img/logo-pln.png" class="logo">

            <h3>LOGIN</h3>

            <p>Silakan masuk ke sistem</p>

            <form action="proses_login.php" method="POST">

                <div class="mb-3">
                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Username"
                           required>
                </div>

                <div class="mb-4">
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Password"
                           required>
                </div>

                <button class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    LOGIN
                </button>

            </form>

            <div class="footer">
                © <?= date('Y'); ?> PLN Indonesia Power
            </div>

        </div>

    </div>

</div>

</body>
</html>