<?
    require "core.php";

    if(isset($_POST['Upload'])){
        $title = $_POST['title'];
        $text = $_POST['text'];
        $game = $_POST['game'];
        $date = date('Y-m-d');
        $conn -> query("INSERT INTO `news`(`title`, `text`, `user`, `dateUpload`, `game`) VALUES ('$title','$text','{$_SESSION['user']['id']}','$date', '$game')");
        header("location:../components/profile.php");   
    }
?>