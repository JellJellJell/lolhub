<?
    require "{$_SERVER['DOCUMENT_ROOT']}/app/functions/core.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOLHUB</title>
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
<section>
    <div class="container">
        <form action="../functions/addNews.php" method="post" class="createNewsForm" data-aos="fade-up">
            <h2>СОЗДАТЬ СТАТЬЮ</h2>
            <div class="input-container">
                <label for="">заголовок*</label>
                <input type="text" name="title" required placeholder="Придумайте заголовок">
            </div>
            <div class="input-container">
                <label for="">основной текст*</label>
                <textarea name="text" placeholder="Введите текст" rows="5" maxlength="1500" required></textarea>
            </div>
            <div class="input-container">
                <label for="">игра*</label>
                <select name="game" id="" required>
                    <option value="pubg">PUBG</option>
                    <option value="cs2">Counter-Strike 2</option>
                    <option value="dota2">Dota 2</option>
                    <option value="apex">Apex Legends</option>
                </select>
            </div>
            <button name="Upload" type="submit">ОПУБЛИКОВАТЬ</button>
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
