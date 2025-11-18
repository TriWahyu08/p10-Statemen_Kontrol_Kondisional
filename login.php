<?php
$username = $_POST['username'];
$password = $_POST['pass'];
if (($username == "widya") && ($password == "passwidya") || 
    ($username == "wahyu") && ($password == "passwahyu")) {
    echo "Login sukses";
} 
else {
    echo "Login gagal";
}
?>
