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
        <div class="top-news">
            <div class="right-content-about">
                <h2>О ПЛОЩАДКЕ</h2>
                <p>LOLHUB — это форум, где игроки говорят, а не просто стреляют. Делись мыслями о любимых играх, спорь до хрипоты, поддержи чужие идеи, находи единомышленников и получай живые ответы на свои посты.</p>
            </div>
        </div>
    </div>
</section>    
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
      </script>
<?
    include "{$_SERVER['DOCUMENT_ROOT']}/app/components/footer.php";
?>
</body>
</html>
