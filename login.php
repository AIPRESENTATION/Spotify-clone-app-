<?php
include 'db.php';

if (isset($_POST['login'])) {
    $email =  $_POST['email'];
    $password = $_POST['password'];

    // Get user by email
    $query = "SELECT * FROM users WHERE email='$email' and pass='$password'";
    $result = $con->query($query);

    if ($result->num_rows >0) {
        session_start();
        $user = $result->fetch_assoc();
        $_SESSION['email']=$row['email'];
        echo "<script>
                    alert('Login successfully');
                    window.location.href='spot.php';
                  </script>";
        } else {
            echo "<script>alert('Invalid email or password');</script>";
        }
    } 

?>

