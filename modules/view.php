<?php
include "config.php";
include "header.php";
if(!isset($_SESSION["email"]))
{
    header("Location: ../index.php");
}
$name = $_SESSION["name"];
if(isset($_GET["deleteid"]))
{
    $rowid = $_GET["deleteid"];
    $sql = "delete from `modules`.`oop_data_extraction` where `Row Id` = $rowid";
    $result = $conn->query($sql);
    if($result==1)
    {
            echo "<script>alert('Row number $rowid successfully deleted'); location.href='view.php'</script>";
    }
}
?>
<title>Module Viewer</title>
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
        height: 40px;
        border-top:1px solid grey;
    }
    table tr th{
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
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
    .delete{
        height:35px;
        padding: 10px;
    }
</style>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='users.php';\" class='users'>USER MANAGEMENT</button>";?>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='register.php';\" class='users'>ADD USER</button>";?>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="hero">
    <table>
        <tr style='background-color:white; z-index:9;'>
        <th rowspan="2">Row Id</th>
        <th rowspan="2">Unique Id</th>
        <th rowspan="2">Reviewer</th>
        <th rowspan="2">Allocation</th>
        <th colspan='2'>Article Information</th>
        <th>Whose OOP is being measured?</th>
        <th colspan='2'>OOP Costs</th>
        <th>Patient Characteristics Straification</th>
        <th colspan='14'>Type "Yes" in the cell for any patient characteristics used to stratify OOP, include more details as requested</th>
        <th colspan='2'>Outcomes: Patient Decisions and Behaviors</th>
        <th colspan='4'></th>
        </tr>
        <tr style='background-color:white; z-index:9;'>
            <th>PMID</th>
            <th>Author</th>
            <th>OOP costs to whom?</th>
            <th>Type of OOP Cost</th>
            <th>If "other" or "total OOP costs", please specify (Type of OOP Cost)</th>
            <th>Does author refer to this specifically as an "out-of-pocket" cost?</th>
            <th>Is this type of OOP stratified by demographic, clinical, economic, and social characteristics? (Yes/No)</th>
            <th>Age Group</th>
            <th>Sex/Gender</th>
            <th>Education Level</th>
            <th>Race</th>
            <th>Ethnicity</th>
            <th>Urban/Rural</th>
            <th>Health Condition(please describe)</th>
            <th>Income</th>
            <th>Insurance Status (insured vs. uninsured/ underinsured)</th>
            <th>Insurance Type</th>
            <th>Employment Status</th>
            <th>Other Patient Characteristic Stratification for OOP (specify)</th>
            <th>If "Other or Multiple" is selected in prior column, please specify each type of stratification used </th>
            <th>Patient Decision/Behavior</th>
            <th>If "Other", please specify (Patient Decision/Behavior)</th>
            <th>Notes</th>
            <th>Reviewed</th>
            <th>Completed</th>
            <th>Edit</th>
        </tr>
        <?php
        if($_SESSION["role"]=="user")
        {
            $sql = "select * from `modules`.`oop_data_extraction` where `Allocation` = '$name'";
        }
        else if($_SESSION["role"]=="reviewer")
        {
            $sql = "select * from `modules`.`oop_data_extraction` where `Reviewer` = '$name'";
        }
        else
        {
            $sql = "select * from `modules`.`oop_data_extraction`";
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
                echo "<td class='buttons'><a target = '_blank' href='form.php?id=".$result[$i][0]."'>Edit</a><button class='logout delete' onclick='deleteRow(rowid=".$result[$i][0].")'>Delete</button></td>";
                echo "</tr>";
            }
        ?>
    </table>
</div>
<script>
    function deleteRow(rowid)
    {
        let v = confirm("Do you want to delete row number "+rowid+"?");
        if(v==1)
        {
            location.href = 'view.php?deleteid='+rowid;
        }
    }
</script>