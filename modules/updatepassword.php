<?php
include "config.php";
include "header.php";
if(isset($_POST["password"]))
{
    $password = $_POST["password"];
    $email = $_SESSION["email"];
    $sql = "UPDATE `slr`.`users` SET `password` = '$password' where `email` = '$email'";
    $result = $conn->query($sql);
    if($result==1)
    {
            echo "<script>alert('Password successfully updated'); location.href='dashboard.php';</script>";
    }
}
?>
<style>
    .hero{
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 20px;
        width: 100%;
    }
    form{
        display: flex;
        flex-direction: column;
        width: fit-content;
        height: fit-content;
        align-items: center;
        background-color: white;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        column-gap: 30px;
        Row-gap: 10px;
        padding: 20px;
        border-radius: 20px;
    }
    .input-group{
        display: flex;
        flex-direction: column;
        width: fit-content;
        height: fit-content;
        Row-gap: 5px;
        width: 100%;
    }
    label{
        font-weight: 600;
    }
    input{
        width: 300px;
        border:none;
        height: 40px;
        border-bottom: 1px solid grey;
    }
    input:focus{
        outline: none;
    }
</style>
<title>Update Password</title>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="hero">
<form action="updatepassword.php" method="POST">
    <h3>Update Password</h3>
    <div class="input-group">
        <label>Password</label>
        <input type="password"> 
    </div>
    <div class="input-group">
        <label>Confirm Password</label>
        <input type="password" name='password' onkeyup="checkpassword()"> 
    </div>
    <p></p>
    <button class="home" type="submit">Update</button>
</form>
</div>
<script>
    function checkpassword()
    {
        let input = document.querySelectorAll("input");
        let p = document.querySelector("p");
        if(input[0].value != input[1].value)
        {
            p.style.color = 'red';
            p.textContent = "Passwords does not match";
        }
        else
        {
            p.style.color = "green";
            p.textContent = "Password Matched";
        }
    }
</script>