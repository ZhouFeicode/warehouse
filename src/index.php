<?php
session_start();
if(!isset($_SESSION['loggedUsername'])){
echo "<script> alert('Please log in warehouse manager account first！');window.location.href='login.html';exit;</script>";
}else
{ $conn=mysqli_connect("localhost:3316","root","root","warehouse");
if(!$conn){
die("连接数据库服务器失败！");
}
mysqli_query($conn,"set names utf8");
$t1=$_SESSION['loggedUsername'].'_in';
$sql1="select * from $t1";
$result1=mysqli_query($conn,$sql1);
if($result1)
$num1=mysqli_num_rows($result1);
$cnt1=0;
$t2=$_SESSION['loggedUsername'].'_out';
$sql2="select * from $t2";
$result2=mysqli_query($conn,$sql2);
if($result2)
$num2=mysqli_num_rows($result2);
$cnt2=0;

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="charset=UTF-8">
   <script src="index.js"></script>
   <link rel="stylesheet" href="index.css">
    <title>Warehouse Management System Home Page</title>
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
<div class="board">
  <div id="class"><a href="stock1.php"><img src="import.png" width="40px" height="40px">
  <p>Stock</p></a>
  </div>  
    <div id="class"><a href="outbound1.php"><img src="export.png" width="40px" height="40xp">
      <p>Outbound</p></a></div>
   <div id="class"><a href="check.php"><img src="check.png" width="40px" height="40px">
    <p>Check</p></a></div> 
</div>

<div id="stock">
  <select name="table" id="table">
    <option value="stock">Stock</option>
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
  <div id="stock">
    <select name="table" id="table">
      <option value="outbound">Outbound</option>
    </select>
    <table >
      <?php if($result2) foreach($result2 as $row):
      if($cnt2%2==0&&$cnt2<$num2){ $cnt2++;
      echo '<tr class="even">';
      echo '<td id="i1">'.   $row['id'].' </td>';
      echo '<td id="i2">'.   $row['name'].' </td>';
      echo '<td id="i3">'.   $row['des'].' </td>';
      echo '<td id="i4">'.   $row['price'].' </td>';
      echo '<td id="i5">'.   $row['cost'].' </td>';
      echo '<td id="i6">'.   $row['quantity'].' </td>';
      echo "</tr>";
      }
      else{$cnt2++;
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