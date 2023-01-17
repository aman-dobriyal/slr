<?php
include "config.php";
include "header.php";
if(!isset($_SESSION["email"]))
{
    header("Location: ../index.php");
}
if($_SESSION["role"]!="admin")
{
    header("Location: dashboard.php");
}
if(isset($_POST["user"]))
{
    $starting = $_POST["starting"];
    $ending = $_POST["ending"];
    $user = $_POST["user"];
    $sql = "UPDATE `modules`.`study_2` SET `Allocation` = '$user' where `Row Id` between $starting and $ending";
    $result = $conn->query($sql);
    $sql = "UPDATE `modules`.`oop_2` SET `Allocation` = '$user' where `Unique Id` between $starting and $ending";
    $result = $conn->query($sql);
    if($result==1)
    {
        echo "<script>alert('Successfully updated allocations');</script>";
    }
    else
    {
        echo "<script>alert('Failed to update allocations');</script>";
    }
}
if(isset($_POST["reviewer"]))
{
    $starting = $_POST["starting"];
    $ending = $_POST["ending"];
    $reviewer = $_POST["reviewer"];
    $sql = "UPDATE `modules`.`study_2` SET `Reviewer` = '$reviewer' where `Row Id` between $starting and $ending";
    $result = $conn->query($sql);
    $sql = "UPDATE `modules`.`oop_2` SET `Reviewer` = '$reviewer' where `Unique Id` between $starting and $ending";
    $result = $conn->query($sql);
    if($result==1)
    {
        echo "<script>alert('Successfully updated allocations');</script>";
    }
    else
    {
        echo "<script>alert('Failed to update allocations');</script>";
    }
}
?>
<style>
    .form-section{
        height: 100%;
        width: fit-content;
        display: flex;
        flex-direction: column;
        width: 100%;
        row-gap: 50px;
        padding: 50px;
        justify-content: center;
        align-items: center;
    }
    form{
        height: fit-content;
        display: flex;
        flex-direction: column;
        align-items: center;
        background-color: white;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        column-gap: 30px;
        row-gap: 20px;
        padding: 40px;
    }
    .input-group{
        display: flex;
        flex-direction: column;
        width: fit-content;
        height: fit-content;
        row-gap: 5px;
    }
    label{
        font-weight: 600;
    }
    input{
        border:none;
        width: fit-content;
        height: 40px;
        border-bottom: 1px solid grey;
    }
    input:focus{
        outline: none;
    }
    select{
        width: fit-content;
        min-width: 100px;
        height: 40px;
        border:none;
        border-bottom: 1px solid grey;
    }
    select:focus{
        outline: none;
    }
    .row{
        display: flex;
    }
</style>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='users.php';\" class='users'>USER MANAGEMENT</button>";?>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='register.php';\" class='users'>ADD USER</button>";?>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="form-section">
<form action="allocation.php" method="post">
    <h3 style="text-decoration: underline;">Update User Allocation</h3>
    <div class="row">
    <div class="input-group">
        <label>Starting Row</label>
        <input type="number" name='starting'>
    </div>
    <div class="input-group">
        <label>Ending Row</label>
        <input type="number" name='ending'>
    </div>
    <div class="input-group">
        <label>User</label>
        <select name="user">
        <?php 
                $sql = "select name from `slr`.`users` where role = 'user'";
                $result = $conn->query($sql);
                $result = mysqli_fetch_all($result);
                for($i=0; $i<count($result); $i++)
                {
                    for($j=0; $j<count($result[$i]); $j++)
                    {
                        echo "<option value='".$result[$i][$j]."'>".$result[$i][$j]."</option>";
                    }
                }
            ?>
        </select>
    </div>
    </div>
    <button class="home">Submit</button>
</form>
<form action="allocation.php" method="post">
    <h3 style="text-decoration: underline;">Update Reviewer Allocation</h3>
    <div class="row">
    <div class="input-group">
        <label>Starting Row</label>
        <input type="number" name='starting'>
    </div>
    <div class="input-group">
        <label>Ending Row</label>
        <input type="number" name='ending'>
    </div>
    <div class="input-group">
        <label>Reviewer</label>
        <select name="reviewer">
        <?php 
                $sql = "select name from `slr`.`users` where role = 'reviewer'";
                $result = $conn->query($sql);
                $result = mysqli_fetch_all($result);
                for($i=0; $i<count($result); $i++)
                {
                    for($j=0; $j<count($result[$i]); $j++)
                    {
                        echo "<option value='".$result[$i][$j]."'>".$result[$i][$j]."</option>";
                    }
                }
            ?>
        </select>
    </div>
    </div>
    <button class="home">Submit</button>
</form>
</div>