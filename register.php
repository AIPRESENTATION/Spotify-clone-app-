<?php
include 'db.php';
if(isset($_POST['signup'])){
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$email=$_POST['email'];
$password=$_POST['password'];
$phonenum=$_POST['phonenum'];

$checkE="SELECT * From users where email='$email'";
$result=$con->query($checkE);
if($result->num_rows>0 && $email===$checkE){
    echo"<script> alert('Email Address Already Exists !')</script>";
}
else{
    $insert="INSERT INTO users(fname,lname,email,pass,phonenum) VALUES('$fname','$lname','$email','$password','$phonenum')";
    if($con->query($insert)){
        echo "<script>
        alert('Account Created Successfully');
        window.location.href = 'signin.php';
    </script>";
    
    }
    else{
        echo "Error".$con->error;
    }
    $con->close();
}
}
?>