<?
    include "app/components/header.php";
?>

<section>
    <div class="container">
        <h2>В ЦЕНТРЕ ВНИМАНИЯ</h2>
        <div class="top-news" data-aos="fade-up">
            <?
                $mostPopular = $conn -> query("SELECT 
    n.*,
    u.login as author_login,
    u.email as author_email,
    COUNT(c.id) as comments_count
FROM news n
LEFT JOIN users u ON n.user = u.id
LEFT JOIN comments c ON c.newsId = n.id
GROUP BY n.id, u.login, u.email
ORDER BY comments_count DESC
LIMIT 1;");

            foreach ($mostPopular as $key => $value) {
            ?>
            <img src="assets/img/<?=$value['game']?>.png" alt="">
            <div class="right-content">
                <h2><?=$value['title']?></h2>
                <p><?=$value['text']?></p>
                <div class="button">
                    <a href="app/components/news.php?id=<?=$value['id']?>" class="button-read">ЧИТАТЬ</a>
                    <p><?=$value['dateUpload']?></p>
                </div>
            </div>
            <?}?>
        </div>
    </div>
</section>
<section>
    <div class="container">
        <h2>ПОСЛЕДНИЕ ОБСУЖДЕНИЯ</h2>
        <div class="wrap-for-news">
            <?
                $allNews = $conn -> query("SELECT * FROM `news`");
                $fetched = $allNews ->fetch_all(MYSQLI_ASSOC);
                foreach (array_reverse($fetched) as $key => $value) {
            ?>
            <a href="app/components/news.php?id=<?=$value['id']?>"><div class="news" data-aos="fade-up">
                <h3><?=$value['title']?></h3>
                <p><?=$value['text']?></p>
                <p class="date-upload"><?=$value['dateUpload']?></p>
            </div>
            </a>
            <?}?>
        </div>
    </div>
</section>

<?
    include "app/components/footer.php";
?>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
      AOS.init();
</script>
</body>
</html>