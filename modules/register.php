<?php

include "config.php";
include "header.php";
if(isset($_POST["email"]))
{
    $name = $_POST["name"];
    $email = $_POST["email"];
    $pass = $_POST["password"];
    $role = $_POST["role"];
    $sql = "insert into `slr`.`users`(`name`, `email`, `password`, `role`) VALUES ('$name','$email','$pass','$role')";
    $result = $conn->query($sql);
    if($result == 1)
    {
        echo "<script>alert('User successfully registered');</script>";
    }
    else
    {
        echo "<script>alert('Email already exists');</script>";
    }
}
?>
<title>Register</title>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='users.php';\" class='users'>USER MANAGEMENT</button>";?>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='update.php';\" class='users'>UPDATE ALLOCATION</button>";?>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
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
    select{
        width: 100%;
        border: none;
        border-bottom: 1px solid grey;
    }
    select:focus{
        outline: none;
    }
</style>

<div class="hero">
    <form action='register.php' method='post'>
        <h3>Register User</h3>
        <input placeholder = 'Name' name='name' type='text' required>
        <input placeholder = 'Email' name='email' type='email' required>
        <input placeholder = 'Password' name='password' type='password' required>
        <div class="col" style='width:100%'>
            <p>Select Role</p>
            <select name='role'>
                <option value='user'>User</option>
                <option value='reviewer'>Reviewer</option>
                <option value='admin'>Admin</option>
            </select>
        </div>
        <button>Submit</button>
</form>
</div>