<?php
$conn = mysqli_connect("localhost","root","","hotelreservation");
if(!$conn){
    die("no net");
}

$mobile =$_POST['mobile']??'';
$password = $_POST['password']??'';

$sql="SELECT * from guest where mobile='$mobile' and password='$password'";
$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
    echo"Success";
    exit();
}
else{
    echo"retry";
}
mysqli_close($conn);
?>