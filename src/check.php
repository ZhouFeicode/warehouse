<?php
session_start();
if(!isset($_SESSION['loggedUsername'])){
echo "<script> alert('Please log in warehouse manager account first!');window.location.href='login.html';exit;</script>";
}else
{ $conn=mysqli_connect("localhost:3316","root","root","warehouse");
if(!$conn){
die("连接数据库服务器失败！");
}
mysqli_query($conn,"set names utf8");
$sql1="select * from product";
$result1=mysqli_query($conn,$sql1);
if($result1)
$num1=mysqli_num_rows($result1);
$cnt1=0;

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
   <script src="index.js"></script>
   <link rel="stylesheet" href="index.css">
    <title>Warehouse Management System Check</title>
</head>
<body >
    <div class="header">
        <div class="warehouse">
          <a href="index.php"><b>Warehouse Management System</b></a>  
        </div>

<div class="person">
    <a href="login.html"><img src="person.png" width="30px" height="30px"></a>
</div>
    </div>

<div id="stock">
  <select name="table" id="table">
    <option value="stock">Check</option>
  </select>
  <table >
    <?php if($result1) foreach($result1 as $row):
    if($cnt1%2==0&&$cnt1<$num1){ $cnt1++;
    echo '<tr class="even">';
    echo '<td id="i1">'.   $row['id'].' </td>';
    echo '<td id="i2">'.   $row['name'].' </td>';
    echo '<td id="i3">'.   $row['des'].' </td>';
    echo '<td id="i4">'.   $row['price'].' </td>';
    echo '<td id="i5">'.   $row['cost'].' </td>';
    echo '<td id="i6">'.   $row['quantity'].' </td>';
    echo "</tr>";
    }
    else{$cnt1++;
    echo '<tr class="odd">';
    echo '<td id="i1">'.   $row['id'].' </td>';
    echo '<td id="i2">'.   $row['name'].' </td>';
    echo '<td id="i3">'.   $row['des'].' </td>';
    echo '<td id="i4">'.   $row['price'].' </td>';
    echo '<td id="i5">'.   $row['cost'].' </td>';
    echo '<td id="i6">'.   $row['quantity'].' </td>';
    echo "</tr>";}
    endforeach; ?>
    
    </table>
  </div>
  

</body>
</html>