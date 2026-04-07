<?
    require 'core.php';

    if($_POST){
        $login = $_POST['login'];
        $pass = md5($_POST['pass']);

        $allUsers = $conn -> query("SELECT * FROM `users` WHERE `login` = '$login' AND `password` = '$pass'");
        if($allUsers->num_rows > 0){
            $thisUser = $conn -> query("SELECT * FROM `users` WHERE `login` = '$login'");
            $thisUser = $thisUser -> fetch_assoc();
            $_SESSION['user'] = [
                'id' => $thisUser['id'],
                'login' => $thisUser['login'],
                'email' => $thisUser['email'],
                'password' => $thisUser['password'],
                'role' => $thisUser['role']
            ];
            $_SESSION['error']['log'] = "";

            if($_SESSION['user']['role'] == 0){
                header("location:../components/profile.php");
            }else{
                header("location:../admin/admin-panel.php");
            }
        }else{
            $_SESSION['error']['log'] = "Неправильный логин или пароль!";
            header("location:../components/login.php");
        }
    }
?>