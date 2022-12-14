<?php
include "modules/header.php";
include "modules/config.php";

if(isset($_POST["email"]))
{
    session_start();
    $email = $_POST["email"];
    $pass = $_POST["password"];
    $sql = "select * from `slr`.`users` where email = '$email' and password = '$pass'";
    $result = $conn->query($sql);

            if ($result->num_rows > 0) 
            {
                while($row = $result->fetch_assoc()) {
                    $_SESSION["email"] = $row["email"];
                    $_SESSION["name"] = $row["name"];
                    $_SESSION["role"] = $row["role"];
                }
                header("Location: modules/dashboard.php");
            }
            else
            {
                echo "<script>alert('Invalid email and password');</script>";
            }
}
if(isset($_SESSION["role"]))
{
    header("Location: modules/dashboard.php");
}
?>

<title>Login</title>
<style>
    .hero
    {
        display: flex;
        justify-content: center;
        align-items: center;
        height:100%;
        background-color:#4056A1;
    }
    form{
        display: flex;
        width:350px;
        flex-direction:column;
        align-items: center;
        row-gap:20px;
        justify-content: center;
        padding: 20px;
        border-radius:10px;
        background:white;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    }
    input{
        display:flex;
        align-items:center;
        width:100%;
        height:40px;
        border:none;
        border-bottom: 1px solid gray;
        padding:10px;
    }
    input:focus{
        outline:none;
        background:transparent;
    }
    button{
        width: 100%;
        height: 40px;
        border:none;
        background-color: #1266f1;
        color: white;
        border-radius:10px;
        font-size:13px;
    }
    .file{
        height:100%;
    }
</style>
<div class="hero">
    <form action='index.php' method='post'>
        <h3>Sign In</h3>
        <input placeholder = 'Email' name='email' type='email' required>
        <input placeholder = 'Password' name='password' type='password' required>
        <button>Sign In</button>
</form>
</div>