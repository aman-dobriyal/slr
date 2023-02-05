<?php
include "config.php";
include "header.php";
if(!isset($_SESSION["email"]))
{
    header("Location: ../index.php");
}
?>
<style>
    .hero{
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 50px;
    }
    .row{
        display: flex;
        flex-direction: row;
        column-gap: 20px;
    }
    .modules{
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 400px;
        padding: 30px;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        border-radius: 15px;
        row-gap: 20px;
    }
    a{
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        height: 40px;
        width: fit-content;
        padding-left: 20px;
        padding-right: 20px;
        background-color: #39c0ed;
        color: white;
        font-size: 12px;
        font-weight: 600;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        border-radius: 5px;
    }
    a:hover{
        box-shadow: none;
        color: white;
    }
    .line{
        width: 100%;
        height: 1px;
        background-color: gray;
    }
</style>
<title>Dashboard</title>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <button onclick="location.href='updatepassword.php';" class='users'>UPDATE PASSWORD</button>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='users.php';\" class='users'>USER MANAGEMENT</button>";?>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='register.php';\" class='users'>ADD USER</button>";?>
    <button onclick="location.href='logs.php';" class='addmodule'>LOGS</button>
    <button onclick="window.open('guide.php');" class='users'>GUIDE</button>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="hero">
    <div class="modules">
        
    <h4>Welcome, <?php echo $_SESSION["name"]; ?></h4>
    <div class='line'></div>
    <a href="studymodule.php">Study Characteristics</a>
    <a href="oopmodule.php">OOP Data Extraction</a>
    <div class='line'></div>
    </div>
</div>