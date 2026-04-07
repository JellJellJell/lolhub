<?
    require "core.php";

    if(isset($_POST['regUser'])){
        $login = $_POST['login'];
        $email = $_POST['email'];
        $pass = md5($_POST['pass']);

        $allUsers = $conn -> query("SELECT * FROM `users` WHERE `login` = '$login'");
        if($allUsers->num_rows != 0){
            $_SESSION['error']['reg'] = "Такой логин уже существует!";
            header("location:../components/registation.php");
        }else{
            $conn -> query("INSERT INTO `users`(`login`, `email`, `password`) VALUES ('$login','$email','$pass')");
            $thisUser = $conn -> query("SELECT * FROM `users` WHERE `login` = '$login'");
            $thisUser = $thisUser -> fetch_assoc();
            $_SESSION['user'] = [
                'id' => $thisUser['id'],
                'login' => $thisUser['login'],
                'email' => $thisUser['email'],
                'password' => $thisUser['password'],
                'role' => $thisUser['role']
            ];
            $_SESSION['error']['reg'] = "";
            
            if($_SESSION['user']['role'] == 0){
                header("location:../components/profile.php");
            }else{
                header("location:../components/admin-panel.php");
            }
        }
    }
?>