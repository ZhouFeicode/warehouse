<?php
session_start();
$host = '127.0.0.1';
 $dbname = 'bill';
$username=$_POST['username'];
$password=md5($_POST['pass']);
$port=3316;
 $conn=mysqli_connect("localhost:3316","root","root","warehouse");
if(!$conn){
die("连接数据库服务器失败！");
}

$sql="select * from account where username='$username'and password='$password'";
$result=mysqli_query($conn,$sql);
$num=mysqli_num_rows($result);
if(!$num){
    unset($_SESSION['loggedUsername']);
    echo"<script>alert('Sorry, we don't recognize that username and password.');history.back();exit;</script>";
    
}else{
    $_SESSION['loggedUsername']=$username;
    echo"<script>alert('Log in successfully!');window.location.href='index.php';exit;</script>";
}


?>