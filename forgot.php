
<?php
include 'db.php';
if(isset($_POST['forgot'])){
$email=$_POST['email'];
$password=$_POST['password'];
$cpass=$_POST['cpassword'];
if($password=== $cpass){
    echo"<script> alert('password is not matched')</script>";
}
else{
$checkE="SELECT * From users where email='$email'";
$result=$con->query($checkE);
if($result->num_rows>0 ){
  $insert="UPDATE users SET pass='$cpass' WHERE email=$email";
    if($con->query($insert)){
        echo "<script>
        alert('Password Changed Successfully');
        window.location.href = 'signin.php';
    </script>";
    
     }
    else{
        echo "<script>alert('Error updating password');</script>";
    }
else{
    echo "<script>alert('Email not found');</script>";
}
}
}
    $con->close();
}

?>