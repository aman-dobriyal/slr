<?php
include "config.php";
include "header.php";
$email = $_SESSION["email"];
$name = $_SESSION["name"];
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
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='register.php';\" class='users'>ADD USER</button>";?>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='allocation.php';\" class='users'>UPDATE ALLOCATION</button>";?>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="hero">
    <table>
        <tr>
        <th rowspan="2">Row Id</th>
        <th rowspan="2">Reviewer</th>
        <th rowspan="2">Allocation</th>
        <th rowspan="2">Include/Exclude</th>
        <th colspan='11'>Article Information</th>
        <th rowspan="2">Data Collection Period - Start Year</th>
        <th rowspan="2">Data Collection Period - End Year</th>
        <th rowspan="2">Data Collection Method</th>
        <th rowspan="2">If "Other" or "Multiple", please specify (Data Collection Method)</th>
        <th rowspan="2">If the data collection method is focus groups/interviews, surveys, social media listening, or combinations including these, specify the research participants.</th>
        <th rowspan="2">If "Other" or "Multiple" is selected in previous column, please specify here</th>
        <th rowspan="2">If the study uses a secondary database, please specify (e.g., MEPS, IBM Marketscan)</th>
        <th colspan="2">Demographic Characteristics</th>
        <th colspan="8">Patients/Unpaid Caregiver Characteristics - any characteristics that the patient/unpaid caregiver population is limited to</th>
        <th colspan="5">Clinical Characteristics</th>
        <th rowspan="2">Notes</th>
        <th rowspan="2">Reviewed</th>
        <th rowspan="2">Completed</th>
        <th rowspan="2">Edit</th>
    </tr>
        <tr>
            <th>PMID</th>
            <th>Article Title</th>
            <th>Authors</th>
            <th>Year Published</th>
            <th>Journal Title</th>
            <th>DOI</th>
            <th>Article/Study Type</th>
            <th>If "Other", please specify (Article/Study Type)</th>
            <th>Is it part of author's objective to study OOP?</th>
            <th>Author's Article/Study Objective (paste from abstract)</th>
            <th>Author's Conclusion Related to OOP Costs (paste from article)</th>
            <th>Geographic location: U.S. state(s)</th>
            <th>U.S. region</th>
            <th>Age</th>
            <th>Race</th>
            <th>If "Other" or "Multiple but not all races", please specify (Race)</th>
            <th>Gender</th>
            <th>If "Multiple but not all genders", please specify (Gender)</th>
            <th>Insurance Status/Type</th>
            <th>If "Multiple but not all insurance types", please specify (Insurance Status/Type)</th>
            <th>Other characteristics, please specify</th>
            <th>Primary Therapeutic Area</th>
            <th>Does the patient population fall within one of these therapeutic areas?</th>
            <th>Treatment</th>
            <th>Care/Treatment (Encounter) Setting </th>
            <th>If "Other" or "Multiple", please specify (Care/Treatment (Encounter) Setting)</th>
        </tr>
        <?php
        if($_SESSION["role"]=="user")
        {
            $sql = "select * from `modules`.`study` where `Allocation` = '$name'";
        }
        else if($_SESSION["role"]=="reviewer")
        {
            $sql = "select * from `modules`.`study` where `Reviewer` = '$name'";
        }
        else
        {
            $sql = "select * from `modules`.`study`";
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
                echo "<td class='buttons'><a target = '_blank' href='form2.php?id=".$result[$i][0]."'>Edit</a><a target = '_blank' href='addoop.php?uid=".$result[$i][0]."'>Create OOP</a></td>";
                echo "</tr>";
            }
        ?>
    </table>
</div>

