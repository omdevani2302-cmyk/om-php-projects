<?php
$servername = "localhost";   
$username = "root";          
$password = "Om2302@";              
$dbname = "devaniz";
$port=3307;

$conn = mysqli_connect($servername, $username, $password, $dbname,$port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Connected successfully";

$SQL = "INSERT INTO STUDENT ($servername , $username , $password , $dbname)
values ('$servername','$username','$password','$dbname')";

if (mysqli_query($conn,$sql)){
    echo "record insertrted success";
}else{
    echo"error:" . mysqi_error($conn);
}
?>