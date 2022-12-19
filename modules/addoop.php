<?php

include "config.php";
include "header.php";
if(isset($_GET["uid"]))
{
    $id = $_GET["uid"];
    $sql = "select reviewer,allocation,pmid,authors from `modules`.`study` where `Row Id` = $id";
    $result = $conn->query($sql);
    $result = mysqli_fetch_array($result);
    $getOut = $result;
}
if(isset($_POST["PMID"]))
{   
    $sql = "INSERT INTO `modules`.`oop_data_extraction`(`Reviewer`, `Allocation`,`Unique Id`, `PMID`, `Author`, `Row 6`, `Row 7`, `Row 8`, `Row 9`, `Row 10`, `Row 11`, `Row 12`, `Row 13`, `Row 14`, `Row 15`, `Row 16`, `Row 17`, `Row 18`, `Row 19`, `Row 20`, `Row 21`, `Row 22`, `Row 23`, `Row 24`, `Row 25`, `Row 26`, `Reviewed`, `Completed`) VALUES (";
    foreach($_POST as $name => $value)
    {
        $value = addslashes($value);
        if($name == 'Completed')
        {
            $sql = $sql . "'$value')";
        }
        else
        {
            $sql = $sql . "'$value',";
        }
    }
    $result = $conn->query($sql);
    if($result==1)
    {
         echo "<script>alert('OOP Data Added'); location.href = 'view.php';</script>";
    }
    else
    {
        echo "<script>alert('Failed to add OOP Data');</script>";
    }
}
?>
<style>
    .form{
        height: 100%;
        width: 100%;
        display: flex;
        padding: 50px;
        justify-content: center;
    }
    form{
        width: 50%;
        height: fit-content;
        display: flex;
        flex-wrap: wrap;
        background-color: white;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        column-gap: 30px;
        Row-gap: 40px;
        padding: 40px;
    }
    .input-group{
        display: flex;
        flex-direction: column;
        width: fit-content;
        height: fit-content;
        Row-gap: 5px;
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
</style>
<title>Add OOP Data</title>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="form">
<form action="addoop.php" method="post">
    <div class="input-group">
        <label>Reviewer</label>
        <input type="text" name='Reviewer' style="pointer-events:none;" value='<?php if(isset($_GET["uid"])) echo $getOut[0]; ?>'>
    </div>
    <div class="input-group">
        <label>Allocation</label>
        <input type="text" name='Allocation' style="pointer-events:none;" value='<?php if(isset($_GET["uid"])) echo $getOut[1] ?>'>
    </div>
    <div class="input-group">
        <label>Unique Id</label>
        <input type="text" name='Unique Id' <?php if(isset($_GET["uid"])) echo 'style="pointer-events:none"'; ?> value='<?php if(isset($_GET["uid"])) echo $id; ?>'>
    </div>
    <div class="input-group">
        <label>PMID</label>
        <input type="text" name='PMID' style="pointer-events:none" value='<?php if(isset($_GET["uid"])) echo $getOut[2]; ?>'>
    </div>
    <div class="input-group">
        <label>Authors</label>
        <input type="text" name='Author' value='<?php if(isset($_GET["uid"])) echo $getOut[3]; ?>'> 
    </div>
    <div class="input-group">
        <label>OOP costs to whom?</label>
        <select name="Row 6">
            <option value="Patient" >Patient</option>
            <option value="Family/unpaid caregiver">Family/unpaid caregiver</option>
            <option value="Both">Both</option>
        </select>
    </div>
    <div class="input-group">
        <label>Type of OOP Cost</label>
        <select name="Row 7">
            <option value="Absenteeism/lost wages">Absenteeism/lost wages</option>
            <option value="Dental care costs">Dental care costs</option>
            <option value="Household care and/or bills">Household care and/or bills</option>
            <option value="Accommodations">Accommodations</option>
            <option value="Childcare">Childcare</option>
            <option value="Co-payments/co-insurance/deductible (medication)">Co-payments/co-insurance/deductible (medication)</option>
            <option value="Co-payments/co-insurance/deductible (non-medication)">Co-payments/co-insurance/deductible (non-medication)</option>
            <option value="Drug costs (beyond co-pays/co-insurance/deductible)">Drug costs (beyond co-pays/co-insurance/deductible)</option>
            <option value="Family/ unpaid caregiver expense">Family/ unpaid caregiver expense</option>
            <option value="Meals">Meals</option>
            <option value="Non-covered/out-of-network costs">Non-covered/out-of-network costs</option>
            <option value="Not specified">Not specified</option>
            <option value="Other">Other</option>
            <option value="Over the counter products">Over the counter products</option>
            <option value="Parking-related costs">Parking-related costs</option>
            <option value="Presenteeism/productivity loss">Presenteeism/productivity loss</option>
            <option value="Total OOP costs">Total OOP costs</option>
            <option value="Treatment costs (beyond co-pays/co-insurance/deductible)">Treatment costs (beyond co-pays/co-insurance/deductible)</option>
        </select>
    </div>
    <div class="input-group">
        <label>If "other" or "total OOP costs", please specify (Type of OOP Cost)</label>
        <input type="text" name='Row 8'> 
    </div>
    <div class="input-group">
        <label>Does author refer to this specifically as an "out-of-pocket" cost?</label>
        <select name="Row 9">
            <option value="yes">Yes</option>
            <option value="no">No</option>
        </select>
    </div>
    <div class="input-group">
        <label>Is this type of OOP stratified by demographic, clinical, economic, and social characteristics? (Yes/No)</label>
        <select name="Row 10">
            <option value="yes">Yes</option>
            <option value="no">No</option>
        </select>
    </div>
    <div class="input-group">
        <label>Age Group</label>
        <input type="text" name='Row 11'> 
    </div>
    <div class="input-group">
        <label>Sex/Gender</label>
        <input type="text" name='Row 12'> 
    </div>
    <div class="input-group">
        <label>Education Level</label>
        <input type="text" name='Row 13'> 
    </div>
    <div class="input-group">
        <label>Race</label>
        <input type="text" name='Row 14'> 
    </div>
    <div class="input-group">
        <label>Ethnicity</label>
        <input type="text" name='Row 15'> 
    </div>
    <div class="input-group">
        <label>Urban/ Rural</label>
        <input type="text" name='Row 16'> 
    </div>
    <div class="input-group">
        <label>Health Condition (please describe)</label>
        <input type="text" name='Row 17'> 
    </div>
    <div class="input-group">
        <label>Income</label>
        <input type="text" name='Row 18'> 
    </div>
    <div class="input-group">
        <label>Insurance Status (insured vs. uninsured/ underinsured)</label>
        <input type="text" name='Row 19'> 
    </div>
    <div class="input-group">
        <label>Insurance Type</label>
        <input type="text" name='Row 20'> 
    </div>
    <div class="input-group">
        <label>Employment Status</label>
        <input type="text" name='Row 21'> 
    </div>
    <div class="input-group">
        <label>Other Patient Characteristic Stratification for OOP (specify)</label>
        <select name="Row 22">
            <option value="Access to health IT">Access to health IT</option>
            <option value="Geographical location">Geographical location</option>
            <option value="Disability status">Disability status</option>
            <option value="Food insecurity">Food insecurity</option>
            <option value="Health literacy">Health literacy</option>
            <option value="History of incarceration">History of incarceration</option>
            <option value="Housing condition (e.g., unhoused)">Housing condition (e.g., unhoused)</option>
            <option value="Languages spoken">Languages spoken</option>
            <option value="Literacy">Literacy</option>
            <option value="Marital status">Marital status</option>
            <option value="Nativity (e.g., U.S. Citizen, documented immigrant, etc.)">Nativity (e.g., U.S. Citizen, documented immigrant, etc.)</option>
            <option value="Neighborhood safety">Neighborhood safety</option>
            <option value="Number of children">Number of children</option>
            <option value="Number of household members (excluding primary individual)">Number of household members (excluding primary individual)</option>
            <option value="Other or multiple (please describe in next column)">Other or multiple (please describe in next column)</option>
            <option value="Sexual orientation">Sexual orientation</option>
        </select>
    </div>
    <div class="input-group">
        <label>If "Other or Multiple" is selected in prior column, please specify each type of stratification used </label>
        <input type="text" name='Row 23'> 
    </div>
    <div class="input-group">
        <label>Outcomes: Patient decision/behavior</label>
        <select name="Row 24">
            <option value="ER visits">ER visits</option>
            <option value="Hospitalization">Hospitalization</option>
            <option value="Long-term care">Long-term care</option>
            <option value="Medication adherence">Medication adherence</option>
            <option value="Medication selection">Medication Selection</option>
            <option value="N/A">N/A</option>
            <option value="Non-surgical treatment procedure">Non-surgical treatment procedure</option>
            <option value="Other">Other</option>
            <option value="Outpatient visits">Outpatient visits</option>
            <option value="Prescription fills">Prescription fills</option>
            <option value="Preventive care/screenings">Preventive care/screenings</option>
            <option value="Routine care appointments">Routine care appointments</option>
            <option value="Surgery">Surgery</option>
            <option value="Treatment initiation">Treatment initiation</option>
        </select>
    </div>
    <div class="input-group">
        <label>If "Other", please specify (Patient Decision/Behavior)</label>
        <input type="text" name='Row 25'>
    </div>
    <div class="input-group">
        <label>Notes</label>
        <input type="text" name='Row 26'>
    </div>
    <div class="input-group">
        <label>Reviewed</label>
        <select name="Reviewed" <?php if($_SESSION["role"]=="user") echo "style='pointer-events:none'";?>>
            <option value="0">No</option>
            <option value="1">Yes</option>
        </select>
    </div>
    <div class="input-group">
        <label>Completed</label>
        <select name="Completed" <?php if($_SESSION["role"]=="reviewer") echo "style='pointer-events:none'";?>>
            <option value="0">No</option>
            <option value="1">Yes</option>
        </select>
    </div>
    <button class="home">Submit</button>
</form>
</div>