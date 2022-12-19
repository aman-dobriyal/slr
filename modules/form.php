<?php

include "config.php";
include "header.php";

if(isset($_GET["id"]))
{
    $id = $_GET["id"];
    $sql = "select * from `modules`.`oop_data_extraction` where `Row Id` = $id";
    $result = $conn->query($sql);
    $result = mysqli_fetch_all($result);
    $output = $result[0];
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
<title>Update OOP Data</title>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="form">
<form action="updateoop.php" method="post">
    <div class="input-group">
        <label>Row Id</label>
        <input type="text" style="pointer-events:none" value='<?php echo $id; ?>' name='Row Id'> 
    </div>
    <div class="input-group">
        <label>PMID</label>
        <input type="text" style="pointer-events:none" value='<?php echo $output[4]; ?>' name='PMID'> 
    </div>
    <div class="input-group">
        <label>Author</label>
        <input type="text" style="pointer-events:none" value='<?php echo $output[5]; ?>' name='Author'> 
    </div>
    <div class="input-group">
        <label>OOP costs to whom?</label>
        <select name="Row 6" <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>>
            <option value="Patient" <?php if($output[6]=="Patient") echo "selected";?>>Patient</option>
            <option value="Family/unpaid caregiver" <?php if($output[6]=="Family/unpaid caregiver") echo "selected";?> >Family/unpaid caregiver</option>
            <option value="Both" <?php if($output[6]=="Both") echo "selected";?>>Both</option>
        </select>
    </div>
    <div class="input-group">
        <label>Type of OOP Cost</label>
        <select name="Row 7" <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>>
            <option value="Dental care costs" <?php if($output[7]=="Dental care costs") echo "selected";?>>Dental care costs</option>
            <option value="Household care and/or bills" <?php if($output[7]=="Household care and/or bills") echo "selected";?>>Household care and/or bills</option>
            <option value="Absenteeism/lost wages" <?php if($output[7]=="Absenteeism/lost wages") echo "selected";?>>Absenteeism/lost wages</option>
            <option value="Accommodations" <?php if($output[7]=="Accommodations") echo "selected";?>>Accommodations</option>
            <option value="Childcare" <?php if($output[7]=="Childcare") echo "selected";?>>Childcare</option>
            <option value="Co-payments/co-insurance/deductible (medication)" <?php if($output[7]=="Co-payments/co-insurance/deductible (medication)") echo "selected";?>>Co-payments/co-insurance/deductible (medication)</option>
            <option value="Co-payments/co-insurance/deductible (non-medication)" <?php if($output[7]=="Co-payments/co-insurance/deductible (non-medication)") echo "selected";?>>Co-payments/co-insurance/deductible (non-medication)</option>
            <option value="Drug costs (beyond co-pays/co-insurance/deductible)" <?php if($output[7]=="Drug costs (beyond co-pays/co-insurance/deductible)") echo "selected";?>>Drug costs (beyond co-pays/co-insurance/deductible)</option>
            <option value="Family/ unpaid caregiver expense" <?php if($output[7]=="Family/ unpaid caregiver expense") echo "selected";?>>Family/ unpaid caregiver expense</option>
            <option value="Meals" <?php if($output[7]=="Meals") echo "selected";?>>Meals</option>
            <option value="Non-covered/out-of-network costs" <?php if($output[7]=="Non-covered/out-of-network costs") echo "selected";?>>Non-covered/out-of-network costs</option>
            <option value="Not specified" <?php if($output[7]=="Not specified") echo "selected";?>>Not specified</option>
            <option value="Other" <?php if($output[7]=="Other") echo "selected";?>>Other</option>
            <option value="Over the counter products" <?php if($output[7]=="Over the counter products") echo "selected";?>>Over the counter products</option>
            <option value="Parking-related costs" <?php if($output[7]=="Parking-related costs") echo "selected";?>>Parking-related costs</option>
            <option value="Presenteeism/productivity loss" <?php if($output[7]=="Presenteeism/productivity loss") echo "selected";?>>Presenteeism/productivity loss</option>
            <option value="Total OOP costs" <?php if($output[7]=="Total OOP costs") echo "selected";?>>Total OOP costs</option>
            <option value="Treatment costs (beyond co-pays/co-insurance/deductible)" <?php if($output[7]=="Treatment costs (beyond co-pays/co-insurance/deductible)") echo "selected";?>>Treatment costs (beyond co-pays/co-insurance/deductible)</option>
        </select>
    </div>
    <div class="input-group">
        <label>If "other" or "total OOP costs", please specify (Type of OOP Cost)</label>
        <input type="text" value='<?php echo $output[8]; ?>' name='Row 8' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>>  
    </div>
    <div class="input-group">
        <label>Does author refer to this specifically as an "out-of-pocket" cost?</label>
        <select name="Row 9" <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>>
            <option value="yes" <?php if($output[9]=="yes") echo "selected";?>>Yes</option>
            <option value="no" <?php if($output[9]=="no") echo "selected";?>>No</option>
        </select>
    </div>
    <div class="input-group">
        <label>Is this type of OOP stratified by demographic, clinical, economic, and social characteristics? (Yes/No)</label>
        <select name="Row 10" <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>>
            <option value="yes" <?php if($output[10]=="yes") echo "selected";?>>Yes</option>
            <option value="no" <?php if($output[10]=="no") echo "selected";?>>No</option>
        </select>
    </div>
    <div class="input-group">
        <label>Age Group</label>
        <input type="text" value='<?php echo $output[11]; ?>' name='Row 11' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Sex/Gender</label>
        <input type="text" value='<?php echo $output[12]; ?>' name='Row 12' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Education Level</label>
        <input type="text" value='<?php echo $output[13]; ?>' name='Row 13' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Race</label>
        <input type="text" value='<?php echo $output[14]; ?>' name='Row 14' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Ethnicity</label>
        <input type="text" value='<?php echo $output[15]; ?>' name='Row 15' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Urban/ Rural</label>
        <input type="text" value='<?php echo $output[16]; ?>' name='Row 16' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Health Condition</label>
        <input type="text" value='<?php echo $output[17]; ?>' name='Row 17' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Income</label>
        <input type="text" value='<?php echo $output[18]; ?>' name='Row 18' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Insurance Status (insured vs. uninsured/ underinsured)</label>
        <input type="text" value='<?php echo $output[19]; ?>' name='Row 19' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Insurance Type</label>
        <input type="text" value='<?php echo $output[20]; ?>' name='Row 20' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Employment Status</label>
        <input type="text" value='<?php echo $output[21]; ?>' name='Row 21' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Other Patient Characteristic Stratification for OOP (specify)</label>
        <select name="Row 22" <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>>
            <option value="Access to health IT" <?php if($output[22]=="Access to health IT") echo "selected";?>>Access to health IT</option>
            <option value="Geographical location" <?php if($output[22]=="Geographical location") echo "selected";?>>Geographical location</option>
            <option value="Disability status" <?php if($output[22]=="Disability status") echo "selected";?>>Disability status</option>
            <option value="Food insecurity" <?php if($output[22]=="Food insecurity") echo "selected";?>>Food insecurity</option>
            <option value="Health literacy" <?php if($output[22]=="Health literacy") echo "selected";?>>Health literacy</option>
            <option value="History of incarceration" <?php if($output[22]=="History of incarceration") echo "selected";?>>History of incarceration</option>
            <option value="Housing condition (e.g., unhoused)" <?php if($output[22]=="Housing condition (e.g., unhoused)") echo "selected";?>>Housing condition (e.g., unhoused)</option>
            <option value="Languages spoken" <?php if($output[22]=="Languages spoken") echo "selected";?>>Languages spoken</option>
            <option value="Literacy" <?php if($output[22]=="Literacy") echo "selected";?>>Literacy</option>
            <option value="Marital status" <?php if($output[22]=="Marital status") echo "selected";?>>Marital status</option>
            <option value="Nativity (e.g., U.S. Citizen, documented immigrant, etc.)" <?php if($output[22]=="Nativity (e.g., U.S. Citizen, documented immigrant, etc.)") echo "selected";?>>Nativity (e.g., U.S. Citizen, documented immigrant, etc.)</option>
            <option value="Neighborhood safety" <?php if($output[22]=="Neighborhood safety") echo "selected";?>>Neighborhood safety</option>
            <option value="Number of children" <?php if($output[22]=="Number of children") echo "selected";?>>Number of children</option>
            <option value="Number of household members (excluding primary individual)" <?php if($output[22]=="Number of household members (excluding primary individual)") echo "selected";?>>Number of household members (excluding primary individual)</option>
            <option value="Other or multiple (please describe in next column)" <?php if($output[22]=="Other or multiple (please describe in next column)") echo "selected";?>>Other or multiple (please describe in next column)</option>
            <option value="Sexual orientation" <?php if($output[22]=="Sexual orientation") echo "selected";?>>Sexual orientation</option>
            <option value="N/A" <?php if($output[22]=="N/A") echo "selected";?>>N/A</option>
        </select>
    </div>
    <div class="input-group">
        <label>If "Other or Multiple" is selected in prior column, please specify each type of stratification used </label>
        <input type="text" value='<?php echo $output[23]; ?>' name='Row 23' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>> 
    </div>
    <div class="input-group">
        <label>Outcomes: Patient decision/behavior</label>
        <select name="Row 24" <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>>
            <option value="ER visits" <?php if($output[24]=="ER visits") echo "selected";?>>ER visits</option>
            <option value="Hospitalization" <?php if($output[24]=="Hospitalization") echo "selected";?>>Hospitalization</option>
            <option value="Long-term care" <?php if($output[24]=="Long-term care") echo "selected";?>>Long-term care</option>
            <option value="Medication adherence" <?php if($output[24]=="Medication adherence") echo "selected";?>>Medication adherence</option>
            <option value="Medication selection" <?php if($output[24]=="Medication selection") echo "selected";?>>Medication Selection</option>
            <option value="N/A" <?php if($output[24]=="N/A") echo "selected";?>>N/A</option>
            <option value="Non-surgical treatment procedure" <?php if($output[24]=="Non-surgical treatment procedure") echo "selected";?>>Non-surgical treatment procedure</option>
            <option value="Other" <?php if($output[24]=="Other") echo "selected";?>>Other</option>
            <option value="Outpatient visits" <?php if($output[24]=="Outpatient visits") echo "selected";?>>Outpatient visits</option>
            <option value="Prescription fills" <?php if($output[24]=="Prescription fills") echo "selected";?>>Prescription fills</option>
            <option value="Preventive care/screenings" <?php if($output[24]=="Preventive care/screenings") echo "selected";?>>Preventive care/screenings</option>
            <option value="Routine care appointments" <?php if($output[24]=="Routine care appointments") echo "selected";?>>Routine care appointments</option>
            <option value="Surgery" <?php if($output[24]=="Surgery") echo "selected";?>>Surgery</option>
            <option value="Treatment initiation" <?php if($output[24]=="Treatment initiation") echo "selected";?>>Treatment initiation</option>
        </select>
    </div>
    <div class="input-group">
        <label>If "Other", please specify (Patient Decision/Behavior)</label>
        <input type="text" value='<?php echo $output[25]; ?>' name='Row 25' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>>
    </div>
    <div class="input-group">
        <label>Notes</label>
        <input type="text" value='<?php echo $output[26]; ?>' name='Row 26' <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>>
    </div>
    <div class="input-group">
        <label>Reviewed</label>
        <select name="Reviewed" <?php if($_SESSION["role"]=="user") echo 'style="pointer-events:none"';?>>
        <option value="1" <?php if($output[27]=="1") echo "selected";?>>Yes</option>
        <option value="0" <?php if($output[27]=="0") echo "selected";?>>No</option>
        </select>
    </div>
    <div class="input-group">
        <label>Completed</label>
        <select name="Completed" <?php  if($_SESSION["role"]=="user"){ if($output[28]==1) { echo 'style="pointer-events:none"'; }} ?>>
        <option value="1" <?php if($output[28]=="1") echo "selected";?>>Yes</option>
        <option value="0" <?php if($output[28]=="0") echo "selected";?>>No</option>
        </select>
    </div>
    <button class="home">Submit</button>
</form>
</div>