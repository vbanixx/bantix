<?php
$conn = mysqli_connect("localhost","root","","obcianal");
if(!$conn){
    die("connection failed");
}
$username=$_POST['username'];
$password=$_POST['password'];
$sql="SELECT * From instructor WHERE username='$username' AND password='$password'";
$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
    header("LOCATION: page.html");
    exit();
}else{
    echo"login failed";
}
mysqli_close($conn);
?>