<?
    include "{$_SERVER['DOCUMENT_ROOT']}/app/components/header.php";

    $id = $_GET['id'];
?>

<section>
    <div class="container">
        <?
            $thisNews = $conn -> query("SELECT `news`.*, `users`.*
FROM `news` 
	LEFT JOIN `users` ON `news`.`user` = `users`.`id` WHERE `news`.`id` = '$id'");
            foreach ($thisNews as $key => $value) {
        ?>
        <div class="main-news">
            <div class="right-content">
                <h2><?=$value['title']?></h2>
                <p>от @<?=$value['login']?></p>
                <p><?=$value['text']?></p>
                <p><?=$value['dateUpload']?></p>
            </div>
        </div>
        <?}?>
    </div>
</section>
<section>
    <div class="container">
        <h2>Комментарии</h2>
        <form action="../functions/addComment.php" method="post" class="submitCommentForm">
            <input type="hidden" name="id" value="<?=$id?>">
            <input type="text" name="comment" placeholder="Оставить комментарий" class="width">
            <button name="submitComment">Опубликовать</button>
        </form>
        <div class="wrap-for-news">
            <?
                $allComments = $conn -> query("SELECT `comments`.*, `news`.*, `users`.*
FROM `comments` 
	LEFT JOIN `news` ON `comments`.`newsId` = `news`.`id` 
	LEFT JOIN `users` ON `comments`.`userId` = `users`.`id` WHERE `news`.`id` = '$id'");
                $fetched = $allComments -> fetch_all(MYSQLI_ASSOC);
                foreach (array_reverse($fetched) as $key => $value) {
            ?>
            <div class="news" data-aos="fade-up">
                <h3>@<?=$value['login']?></h3>
                <p><?=$value['textComment']?></p>
                <p class="date-upload"><?=$value['dateUploadComment']?></p>
            </div>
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