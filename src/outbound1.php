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
    $t=$_SESSION['loggedUsername'].'_out';
$sql="select * from $t";
$result=mysqli_query($conn,$sql);
if($result)
$num=mysqli_num_rows($result);
$cnt=0;

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <script src="index.js"></script>
    <link rel="stylesheet" href="index.css">
    <title>Warehouse Management System Outbound</title>
</head>
<body>
    <div class="header">
        <div class="warehouse">
          <a href="index.php"><b>Warehouse Management System</b></a>  
        </div>

<div class="person">
    <a href="login.html"><img src="person.png" width="30px" height="30px"></a>
</div>
    </div>
    <div class="class1">
<form action="outbound.php" method="post">
    Product ID:<input type="number" name="id" id="id" required>
    Name:<input type="text" name="name" id="name" required>
     Description:<input type="text" name="des" id="des" required>
    Price:<input type="number" min="0.01" step="0.01" name="price" id="price" required><br>
     Cost:<input type="number" min="0.01" step="0.01" name="cost" id="cost" required>
    Quantity:<input type="number" min="1" name="quan" id="quan" required> 
   <input type="submit" name="stock" id="stock" value="Submit">
</form>
    </div>   
    <div id="stock">
        <table>
<?php if($result) foreach($result as $row):
if($cnt%2==0&&$cnt<$num){ $cnt++;
echo '<tr class="even">';
    echo '<td id="i1">'.   $row['id'].' </td>';
    echo '<td id="i2">'.   $row['name'].' </td>';
    echo '<td id="i3">'.   $row['des'].' </td>';
    echo '<td id="i4">'.   $row['price'].' </td>';
    echo '<td id="i5">'.   $row['cost'].' </td>';
    echo '<td id="i6">'.   $row['quantity'].' </td>';
echo "</tr>";
}
else{$cnt++;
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
    <div id="bin">
        <form  action="outbound2.php" method="post">
            Product ID:<input type="number" name="id" id="id" required>
            Name:<input type="text" name="name" id="name" required>
             Descritption:<input type="text" name="des" id="des" required>
            Price:<input type="number" min="0.01" step="0.01" name="price" id="price" required><br>
             Cost:<input type="number" min="0.01" step="0.01" name="cost" id="cost" required>
            Quantity:<input type="number" min="1" name="quan" id="quan" required> 
           <input type="submit" name="stock2" id="stock2" value="Delete">
        </form>
    </div>
</body>
</html>