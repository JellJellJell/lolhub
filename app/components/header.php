<?
    require "{$_SERVER['DOCUMENT_ROOT']}/app/functions/core.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOLHUB</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/media.css">
</head>
<body>
<header>
    <div class="container">
        <div class="header">
            <a href="../../index.php"><h1>LOL<span>HUB</span></h1></a>
            <!-- <input type="text" placeholder="Найти статью, автора"> -->
            <?
                if(isset($_SESSION['user'])){
            ?>
                <a href="../app/components/createNews.php" class="createNews">ОПУБЛИКОВАТЬ СТАТЬЮ</a>
            <?}else{?>
                <a href="../app/components/login.php" class="createNews">ОПУБЛИКОВАТЬ СТАТЬЮ</a>
            <?}?>
            <div class="buttons">
                <?if(isset($_SESSION['user'])){?>
                    <?
                        if($_SESSION['user']['role'] == 1){
                    ?>
                        <a href="../app/admin/admin-panel.php" class="profile-link">АДМИН-ПАНЕЛЬ</a>
                    <?}else{?>
                        <a href="../app/components/profile.php" class="profile-link">ПРОФИЛЬ</a>
                    <?}?>
                <?}else{?>
                    <a href="../app/components/login.php">ВХОД</a>
                    <a href="../app/components/registation.php">РЕГИСТРАЦИЯ</a>
                <?}?>
            </div>
        </div>
    </div>
</header>
    