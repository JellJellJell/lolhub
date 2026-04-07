<?
    require "core.php";

    if(isset($_POST['submitComment'])){
        $id = $_POST['id'];
        $text = $_POST['comment'];
        $date = date('Y-m-d');
        $conn -> query("INSERT INTO `comments`(`textComment`, `userId`, `newsId`, `dateUploadComment`) VALUES ('$text','{$_SESSION['user']['id']}','$id','$date')");
        header("location:../components/news.php?id={$id}");   
    }
?>