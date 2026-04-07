<?
    require "{$_SERVER['DOCUMENT_ROOT']}/app/functions/core.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOLHUB - РЕГИСТРАЦИЯ</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/media.css">
</head>
<body>
<header>
    <div class="container">
        <div class="header">
            <a href="../../index.php"><h1>LOL<span>HUB</span></h1></a>
        </div>
    </div>
</header>
<section data-aos="fade-up">
    <div class="container">
        <form action="../functions/reg.php" method="post" class="regForm" data-aos="fade-up">
            <h2>РЕГИСТРАЦИЯ</h2>
            <div class="input-container">
                <label for="">логин*</label>
                <input type="text" name="login" required placeholder="Придумайте логин">
            </div>
            <div class="input-container">
                <label for="">пароль*</label>
                <input type="password" required name="pass" placeholder="Придумайте пароль">
            </div>
            <div class="input-container">
                <label for="">почта</label>
                <input type="email" name="email" placeholder="Введите почту">
            </div>
            <button name="regUser" type="submit">ЗАРЕГИСТРИРОВАТЬСЯ</button>
            <h5 class="error"><?=$_SESSION['error']['reg']?></h5>
        </form>
    </div>
</section>    
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
      </script>
</body>
</html>
