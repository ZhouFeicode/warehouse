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
$sql0="select * from  `$t` where id='$id' and name= '$name' and des='$des' and price='$price' and cost='$cost' and quantity='$quan'";
$result0=mysqli_query($conn,$sql0);
if($result0){
    $num=mysqli_num_rows($result0);
if($num==0) echo" <script> 
alert('This outbound record is not existing!');history.back();exit;</script>";
else {
   $sql="delete from  `$t` where id='$id' and name= '$name' and des='$des' and price='$price' and cost='$cost' and quantity='$quan' limit 1 ";
   $result=mysqli_query($conn,$sql);
   if($result) echo " <script> 
alert('This outbound record is deleted successfully!');window.location.href='outbound1.php';</script>";

else echo " <script> 
alert('This outbound record is deleted unsuccessfully!');history.back();exit;</script>";
}}}else echo "<script>alert('Please submit your form.'); history.back();exit;</script>";
}
?>