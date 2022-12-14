<?php
include "config.php";
include "header.php";
if(!isset($_SESSION["email"]))
{
    header("Location: ../index.php");
}
if(isset($_POST["email"]))
{
    $sql = 'UPDATE `slr`.`users` SET ';
    $email = $_POST["email"];
    $uname = $_POST["name"];
    foreach($_POST as $name => $value)
    {
        $name = str_replace("_"," ",$name);
        $value = addslashes($value);
        if($name == 'password')
        {
            if($value!='')
            {
                $sql = $sql . "`$name`=" . "'$value',";
            }
            else
            {
                continue;
            }
        }
        else if($name == 'role')
        {
            $sql = $sql . "`$name`=" . "'$value' where email = '$email'";
        }
        else
        {
            $sql = $sql . "`$name`=" . "'$value',";
        }
    }
    $result = $conn->query($sql);
    if($result==1)
    {
            echo "<script>alert('Successfully updated profile for $uname'); location.href='users.php'</script>";
    }
}
if(isset($_GET["demail"]))
{
    $email = $_GET["demail"];
    $sql = "delete from `slr`.`users` where `email` = '$email'";
    $result = $conn->query($sql);
    if($result==1)
    {
            echo "<script>alert('$email successfully deleted'); location.href='users.php';</script>";
    }
}
?>
<title>User Management</title>
<style>
    .hero{
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 20px;
    }
    .card{
        width: 50%;
        padding: 20px;
        background-color: white;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        overflow-x: scroll;
    }
    table tr{
        height: 40px;
        border-bottom: 1px solid grey;
    }
    img{
        height: 20px;
        cursor: pointer;
        margin-left: 10px;
    }
    .line{
        height: 1px;
        width: 100%;
        background-color: black;
    }
    .overlay{
        width: 100%;
        height: 70%;
        position: absolute;
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 99;
    }
    form{
        display: none;
        flex-direction: column;
        width: fit-content;
        height: fit-content;
        align-items: center;
        background-color: white;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        column-gap: 30px;
        Row-gap: 20px;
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
    select{
        width: 100%;
        min-width: 100px;
        height: 40px;
        border:none;
        border-bottom: 1px solid grey;
    }
    select:focus{
        outline: none;
    }
    .col{
        display: flex;
        width: 100%;
        column-gap: 50px;
        justify-content: space-around;
    }
</style>
<div class="overlay">
<form action="users.php" method="POST">
    <h3>Update User Details</h3>
    <div class="col">
    <div class="input-group">
        <label>Name</label>
        <input type="text" name='name'> 
    </div>
    <div class="input-group">
        <label>Email</label>
        <input type="text" name='email'> 
    </div>
    </div>
    <div class="col">
    <div class="input-group">
        <label>Password</label>
        <input type="password" name='password'> 
    </div>
    <div class="input-group">
        <label>Password</label>
        <select name="role">
            <option value="user">User</option>
            <option value="reviewer">Reviewer</option>
            <option value="admin">Admin</option>
        </select>
    </div>
    </div>
    <div class="col"><button class="logout" type='button' onclick="closeForm()">Close</button><button class="home" type="submit">Submit</button></div>
</form>
</div>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='register.php';\" class='users'>ADD USER</button>";?>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="hero">
    <div class="card">
        <table>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
            <?php
                $sql = "select name,email,role from `slr`.`users`;";
                $result = $conn->query($sql);
                $result = mysqli_fetch_all($result);
                for($i=0; $i<count($result); $i++)
                {
                    echo "<tr>";
                    for($j=0; $j<count($result[$i]); $j++)
                    {   
                        echo "<td>".$result[$i][$j]."</td>";
                    }
                    echo "<td class='action'><img src='../images/editing.png' alt='edit' onclick='edit(this.parentNode)'>
                    <img src='../images/delete.png' alt='edit' onclick='deleteuser(this.parentNode)'></td>";
                    echo "</tr>";
                }
            ?>
        </table>
    </div>
</div>
<script>
    let overlay = document.querySelector(".overlay");
    let form = document.querySelector("form");
    function edit(parent)
    {
        let parentRow = parent.parentNode;
        let td = parentRow.querySelectorAll("td");
        let name = td[0].textContent;
        let email = td[1].textContent;
        let role = td[2].textContent;
        let inputs = document.querySelectorAll("input");
        inputs[0].value = name;
        inputs[1].value = email;
        inputs[2].value = "";
        let select = document.querySelector("select");
        select.value = role;
        overlay.style.display = "flex";
        form.style.display = "flex";
    }
    function closeForm()
    {
        overlay.style.display = "none";
        form.style.display = "none";
    }
    function deleteuser(parent)
    {
        let parentRow = parent.parentNode;
        let td = parentRow.querySelectorAll("td");
        let email = td[1].textContent;
        let name = td[0].textContent;
        let v = confirm("Do you want want to delete "+name+" from database?");
        if(v==1)
        {
            location.href = "users.php?demail="+email;
        }
    }
</script>