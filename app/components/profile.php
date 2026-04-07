<?
    require "{$_SERVER['DOCUMENT_ROOT']}/app/functions/core.php";
    
    if(isset($_POST['delete'])){
        $idPost = $_POST['id-news'];
        $conn -> query("DELETE FROM `news` WHERE `id` = '$idPost'");
    }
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
                <a href="../../app/functions/logout.php">ВЫХОД</a>
            </div>
        </div>
    </div>
</header>
    

<section>
    <div class="container">
        <h2>ПРОФИЛЬ</h2>
        <div class="news" data-aos="fade-up">
            <p>Логин: @<?=$_SESSION['user']['login']?></p>
        </div>
    </div>
</section>
<section>
    <div class="container">
        <h2>МОИ ПОСТЫ</h2>
        <div class="wrap-for-news">
            <?
                $allNews = $conn -> query("SELECT * FROM `news` WHERE `user` = '{$_SESSION['user']['id']}'");
                $fetched = $allNews ->fetch_all(MYSQLI_ASSOC);
                foreach (array_reverse($fetched) as $key => $value) {
            ?>
            <a href="../../app/components/news.php?id=<?=$value['id']?>"><div class="news" data-aos="fade-up">
                <h3><?=$value['title']?></h3>
                <p><?=$value['text']?></p>
                <p class="date-upload"><?=$value['dateUpload']?></p>
                <form class="links" method="post">
                    <input type="hidden" value="<?=$value['id']?>" name="id-news">
                    <button type="submit" name="delete" class="links-in-profile">УДАЛИТЬ</button>
                </form>
            </div>
            </a>
            <?}?>
        </div>
    </div>
</section>

<?
    include "{$_SERVER['DOCUMENT_ROOT']}/app/components/footer.php";
?>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
      AOS.init();
</script>
</body>
</html>