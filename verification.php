<?php
$con = mysqli_connect('localhost','root','','accountdb');

if(isset($_POST['un']) && isset($_POST['ps'])){

    $name = mysqli_real_escape_string($con,$_POST['un']);
    $pass = mysqli_real_escape_string($con,$_POST['ps']);

    $sql = "SELECT * FROM credentials 
            WHERE USER_NAME='$name' AND PASSWORDS='$pass'";

    $result = mysqli_query($con,$sql);

    if(mysqli_num_rows($result) > 0){
        header("location: interface.html");
    } else {
        echo "Invalid username or password";
    }
}
?>