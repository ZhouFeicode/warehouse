<?php
session_start();
$host = '127.0.0.1';
 $dbname = 'warehouse';
$username= $_POST['username'];
$password= md5($_POST['pass2']);
$port=3316;
 $conn=mysqli_connect("localhost:3316","root","root","warehouse");
if(!$conn){
die("连接数据库服务器失败！");
}
mysqli_query($conn,"set names utf8");
$sql="select * from account where username='$username'";
$result=mysqli_query($conn,$sql);
$num=mysqli_num_rows($result);
if($num){
    echo "<script>alert('The username has already been used.');history.back();</script>";

    exit;
}
$sql="insert into account values('$username','$password')";
$result=mysqli_query($conn,$sql);
$t1=$username.'_in';
$t2=$username.'_out';
$sql1="create table $t1(
id varchar(50) ,
name varchar(50),
des text,
price double(6,2),
cost double(6,2),
quantity int
)";
$sql2="create table $t2(
id varchar(50) ,
name varchar(50),
des text,
price double(6,2),
cost double(6,2),
quantity int
)";
$intrigger=$username.'_intr';
$sql3="
create trigger `$intrigger` 
after insert on `$t1`
for each row
begin
    declare np_id varchar(50);
    set np_id=new.id;
    call search(np_id,@pro);
    if(@pro) then update product set  quantity = quantity + new.quantity where id=new.id;
    else
        insert into product (id, name, des, price, cost, quantity)
        values(
          new.id, 
            new.name, 
            new.des, 
            new.price, 
            new.cost, 
            new.quantity
        );
   end if;
end; 
";
$outrigger=$username.'_outr';
$sql4="create trigger `$outrigger` before insert on `$t2`
    for each row
begin
    declare np_id varchar(50);
    declare quan int;
    set np_id=new.id;
    call search(np_id,@pro);
    select quantity from product where id=new.id into quan;
    if(@pro and quan>=new.quantity) then update product set  quantity = quantity - NEW.quantity where id=new.id ;
    else signal sqlstate '45000' set message_text='Operation does not outbound products!';
    end if;
end;";

$deintrigger=$username.'_deintr';

$sql5="create trigger `$deintrigger` before delete on `$t1`
    for each row
begin
    declare np_id varchar(50);
    set np_id=old.id;
    call search(np_id,@pro);
    if(@pro) then update product set  quantity = quantity - old.quantity where id=old.id ;
    end if;
end;";

$deoutrigger=$username.'_deoutr';
$sql6="create trigger `$deoutrigger` after delete on `$t2`
    for each row
begin
    declare np_id varchar(50);
    set np_id=old.id;
    call search(np_id,@pro);
    if(@pro) then update product set  quantity = quantity + old.quantity where id=old.id;
    end if;
end;";

$result1=mysqli_query($conn,$sql1);
$result2=mysqli_query($conn,$sql2);
$result3=mysqli_query($conn,$sql3);
$result4=mysqli_query($conn,$sql4);
$result5=mysqli_query($conn,$sql5);
$result6=mysqli_query($conn,$sql6);
if($result&&$result1&&$result2&&$result3&&$result4&&$result5&&$result6){
    echo "<script>alert('Your account is signed up successfully! Go to log in now.');
    window.location.href='login.html';
    
    </script>";
        
}else echo "<script>alert('Failed to sign up!');history.back();</script>";




?>