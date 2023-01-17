<?php
include "config.php";
include "header.php";
$email = $_SESSION["email"];
$name = $_SESSION["name"];
?>
<title>Study Characteristics</title>
<style>
    .hero{
        overflow-y: scroll;
        overflow-x: scroll;
        height: 93%;
        padding-top: 20px;
        padding-bottom: 20px;
    }
    table{
        width: 100%;
        text-align: center;
        border-top: 1px solid grey;
        border-bottom: 1px solid grey;
        font-size: 14px;
        position: relative;
    }
    table tr{
        border-top:1px solid grey;
    }
    table tr th{
        max-width: 250px;
        height: 40px;
        padding: 10px;
        border-right: 1px solid grey;
    }
    table tr td{
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 250px;
        height: 40px;
        padding: 10px;
        border-right: 1px solid grey;
    }
    .buttons{
        display: flex;
        align-items: center;
        justify-content: center;
        column-gap: 20px;
    }
    a{
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: white;
        height: 30px;
        width: fit-content;
        padding: 10px;
        background-color: #1266f1;
        border-radius: 10px;
    }
    a:hover{
        color: white;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    }
</style>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='users.php';\" class='users'>USER MANAGEMENT</button>";?>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='export.php?name=study';\" class='addmodule'>EXPORT</button>";?>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='register.php';\" class='users'>ADD USER</button>";?>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='allocation.php';\" class='users'>UPDATE ALLOCATION</button>";?>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="hero">
<?php 
        $getable = "Select `column name`,`category` from `slr`.`study`";
        $getable = $conn->query($getable);
        echo "<table>";
        echo "<tr>";
        $checkarray = [];
        while($row = $getable->fetch_assoc())
        {
            if($row["category"]=='No category')
            {
                echo "<th rowspan='2'>".$row["column name"]."</th>";
            }
            else
            {
                if(!in_array($row["category"],$checkarray))
                {
                    $getcount = "SELECT * FROM `slr`.`study` WHERE `Category` = '".$row["category"]."';";
                    $result = $conn->query($getcount);
                    $count = mysqli_num_rows($result);
                    echo "<th colspan='$count'>".$row["category"]."</th>";
                    array_push($checkarray,$row["category"]);
                }
            }
        }
        echo "<th rowspan='2'>Edit</th>";
        echo "<tr>";
        $getable = "Select `column name`,`category` from `slr`.`study`";
        $getable = $conn->query($getable);
        while($row = $getable->fetch_assoc())
        {
            if($row["category"]!='No category')
            {
                echo "<th>".$row["column name"]."</th>";
            }
        }
        echo "</tr>";
    ?>
        <?php
        if($_SESSION["role"]=="user")
        {
            $sql = "select * from `modules`.`study_2` where `Allocation` = '$name' Order By `Authors`";
        }
        else if($_SESSION["role"]=="reviewer")
        {
            $sql = "select * from `modules`.`study_2` where `Reviewer` = '$name' Order By `Authors`";
        }
        else
        {
            $sql = "select * from `modules`.`study_2` Order By `Authors`";
        }
        $result = $conn->query($sql);
            $result = mysqli_fetch_all($result);
            for($i=0; $i<count($result); $i++)
            {
                echo "<tr>";
                for($j=0; $j<count($result[$i]); $j++)
                {
                    if($j==(count($result[$i])-1))
                    {
                        if($result[$i][$j]==0)
                        {
                            echo "<td>No</td>";
                        }
                        else
                        {
                            echo "<td>Yes</td>";
                        }
                    }
                    else if($j==(count($result[$i])-2))
                    {
                        if($result[$i][$j]==0)
                        {
                            echo "<td>No</td>";
                        }
                        else
                        {
                            echo "<td>Yes</td>";
                        }
                    }
                    else
                    {
                        echo "<td>".$result[$i][$j]."</td>";
                    }
                }
                echo "<td class='buttons'><a target = '_blank' href='updatestudy.php?id=".$result[$i][0]."'>Edit</a><a target = '_blank' href='addoop.php?uid=".$result[$i][0]."'>Create OOP</a></td>";
                echo "</tr>";
            }
        ?>
    </table>
</div>

