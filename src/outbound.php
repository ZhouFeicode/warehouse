<?php
session_start();
header("Content-Type:text/html;charset=utf-8");
if(!isset($_SESSION['loggedUsername'])){
    echo "<script>alert('Please log in warehouse manager account first!'); window.location.href='login.html';exit;</script>";
}else{
    if(isset($_POST['id'])){

    $id=$_POST['id'];
    $name=$_POST['name'];
    $des=$_POST['des'];
    $price=$_POST['price'];
    $cost=$_POST['cost'];
    $quan=$_POST['quan'];
 $conn=mysqli_connect("localhost:3316","root","root","warehouse");
if(!$conn){
die("连接数据库服务器失败！");
}
mysqli_query($conn,"set names utf8");
$t=$_SESSION['loggedUsername'].'_out';
 $sql="insert into  $t values('$id','$name','$des','$price','$cost','$quan')";
$result=mysqli_query($conn,$sql);
if($result) echo " <script> 
alert('Outbound successfully!');window.location.href='outbound1.php';</script>";
 else echo " <script> 
 alert('Outbound unsuccessfully!');history.back();exit;</script>";
}else  echo "<script>alert('Please submit your form!'); history.back();exit;</script>";

}
?>