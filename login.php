<?php
$con = mysqli_connect('localhost','root','','accountdb');
$name = mysqli_real_escape_string($con,$_POST["f"]);
$last = mysqli_real_escape_string($con,$_POST["l"]);
$address = mysqli_real_escape_string($con,$_POST["a"]);
$phone = mysqli_real_escape_string($con,$_POST["t"]);
$user = mysqli_real_escape_string($con,$_POST["u"]);
$pass = mysqli_real_escape_string($con,$_POST["p"]);

$sql = "INSERT INTO credentials (FIRST_NAME,LAST_NAME,ADDRESSES,TELEPHONE,USER_NAME,PASSWORDS)
VALUES('$name','$last','$address','$phone','$user','$pass')";
if(mysqli_query($con,$sql)){
    echo "successfuly inserted";
}

?>