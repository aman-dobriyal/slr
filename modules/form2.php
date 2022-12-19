<?php

include "config.php";
include "header.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "select * from `modules`.`study` where `Row Id` = $id";
    $result = $conn->query($sql);
    $result = mysqli_fetch_all($result);
    $output = $result[0];
}
if (isset($_POST["PMID"])) {
    $id = $_POST["Row_Id"];
    $sql = "UPDATE `modules`.`study` SET ";
    foreach ($_POST as $name => $value) {
        $name = str_replace("_", " ", $name);
        $value = addslashes($value);
        if ($name == 'Completed') {
            $sql = $sql . "`$name`=" . "'$value' where `Row Id` = $id";
        } else {
            $sql = $sql . "`$name`=" . "'$value',";
        }
    }
    $result = $conn->query($sql);
    if ($result == 1) {
        echo "<script>alert('OOP Data Added'); location.href='form2.php?id=" . $id . "';</script>";
    } else {
        echo "<script>alert('Failed to add OOP Data'); location.href='form2.php?id=" . $id . "'</script>";
    }
}
?>
<style>
    .form {
        height: 100%;
        width: 100%;
        display: flex;
        padding: 50px;
        justify-content: center;
    }

    form {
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

    .input-group {
        display: flex;
        flex-direction: column;
        width: fit-content;
        height: fit-content;
        Row-gap: 5px;
    }

    label {
        font-weight: 600;
    }

    input {
        border: none;
        width: fit-content;
        height: 40px;
        border-bottom: 1px solid grey;
    }

    input:focus {
        outline: none;
    }

    select {
        width: fit-content;
        min-width: 100px;
        height: 40px;
        border: none;
        border-bottom: 1px solid grey;
    }
    select:focus {
        outline: none;
    }
</style>
<title>Update Study Characteristics</title>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="form">
    <form action="form2.php" method="post">
        <div class="input-group">
            <label>Row Id</label>
            <input type="text" style="pointer-events:none" value='<?php echo $id; ?>' name='Row Id'>
        </div>
        <div class="input-group">
            <label>Include/Exclude</label>
            <select name="Status" onchange="lockall(this.value)">
                <option value='Yes' <?php if ($output[3] == 'Yes') echo 'selected'; ?>>Yes</option>
                <option value='Excluded based on abstract screening' <?php if ($output[3] == 'Excluded based on abstract screening') echo 'selected'; ?>>Excluded based on abstract screening</option>
                <option value='Wrong timeline' <?php if ($output[3] == 'Wrong timeline') echo 'selected'; ?>>Wrong timeline</option>
                <option value='Does not define/describe OOP (directly or indirectly)' <?php if ($output[3] == 'Does not define/describe OOP (directly or indirectly)') echo 'selected'; ?>>Does not define/describe OOP (directly or indirectly)</option>
                <option value='Wrong intervention' <?php if ($output[3] == 'Wrong intervention') echo 'selected'; ?>>Wrong intervention</option>
                <option value='Non-US articles' <?php if ($output[3] == 'Non-US articles') echo 'selected'; ?>>Non-US articles</option>
                <option value='Wrong study design' <?php if ($output[3] == 'Wrong study design') echo 'selected'; ?>>Wrong study design</option>
                <option value='Other (please specify by adding a note)' <?php if ($output[3] == 'Other (please specify by adding a note)') echo 'selected'; ?>>Other (please specify by adding a note)</option>
            </select>
        </div>
        <div class="input-group">
            <label>PMID</label>
            <input type="text" style="pointer-events:none" value='<?php echo $output[4]; ?>' name='PMID'>
        </div>
        <div class="input-group">
            <label>Article Title</label>
            <input type="text" style="pointer-events:none" value='<?php echo $output[5]; ?>' name='Article title'>
        </div>
        <div class="input-group">
            <label>Authors</label>
            <input type="text" style="pointer-events:none" value='<?php echo $output[6]; ?>' name='Authors'>
        </div>
        <div class="input-group">
            <label>Year Published</label>
            <input type="text" style="pointer-events:none" value='<?php echo $output[7]; ?>' name='Year Published'>
        </div>
        <div class="input-group">
            <label>Journal Title</label>
            <input type="text" style="pointer-events:none" value='<?php echo $output[8]; ?>' name='Journal Title'>
        </div>
        <div class="input-group">
            <label>DOI</label>
            <input type="text" style="pointer-events:none" value='<?php echo $output[9]; ?>' name='DOI'>
        </div>
        <div class="input-group">
            <label>Article/Study Type</label>
            <select name="Row 12">
                <option value='Case series' <?php if ($output[10] == 'Case series') echo 'selected'; ?>>Case series</option>
                <option value='Mixed methods study' <?php if ($output[10] == 'Mixed methods study') echo 'selected'; ?>>Mixed methods study</option>
                <option value='Qualitative research' <?php if ($output[10] == 'Qualitative research') echo 'selected'; ?>>Qualitative research</option>
                <option value='Qualitative observational research' <?php if ($output[10] == 'Qualitative observational research') echo 'selected'; ?>>Qualitative observational research</option>
                <option value='Descriptive research' <?php if ($output[10] == 'descriptive research') echo 'selected'; ?>>Descriptive research</option>
                <option value='Case-control study' <?php if ($output[10] == 'Case-control study') echo 'selected'; ?>>Case-control study</option>
                <option value='Cross-sectional study' <?php if ($output[10] == 'Cross-sectional study') echo 'selected'; ?>>Cross-sectional study</option>
                <option value='Instrument validation studies' <?php if ($output[10] == 'Instrument validation studies') echo 'selected'; ?>>Instrument validation studies</option>
                <option value='Other' <?php if ($output[10] == 'Other') echo 'selected'; ?>>Other</option>
                <option value='Prospective cohort study' <?php if ($output[10] == 'Prospective cohort study') echo 'selected'; ?>>Prospective cohort study</option>
                <option value='RCT' <?php if ($output[10] == 'RCT') echo 'selected'; ?>>RCT</option>
                <option value='Retrospective cohort study' <?php if ($output[10] == 'Retrospective cohort study') echo 'selected'; ?>>Retrospective cohort study</option>
                <option value='Systematic review (with/without meta-analysis)' <?php if ($output[10] == 'Systematic review (with/without meta-analysis)') echo 'selected'; ?>>Systematic review (with/without meta-analysis)</option>
                <option value='Not specified' <?php if ($output[10] == 'Not specified') echo 'selected'; ?>>Not specified</option>
            </select>
        </div>
        <div class="input-group">
            <label>If "Other", please specify (Article/Study Type)</label>
            <input type="text" value='<?php echo $output[11]; ?>' name='Row 13'>
        </div>
        <div class="input-group">
            <label>Is it part of author's objective to study OOP?</label>
            <select name="Row 14">
                <option value='Yes' <?php if ($output[12] == 'Yes') echo 'selected'; ?>>Yes</option>
                <option value='Unclear' <?php if ($output[12] == 'Unclear') echo 'selected'; ?>>Unclear</option>
                <option value='No' <?php if ($output[12] == 'No') echo 'selected'; ?>>No</option>
            </select>
        </div>
        <div class="input-group">
            <label>Author's Article/Study Objective (paste from abstract)</label>
            <input type="text" value='<?php echo $output[13]; ?>' name='Row 15'>
        </div>
        <div class="input-group">
            <label>Author's Conclusion Related to OOP Costs (paste from article)</label>
            <input type="text" value='<?php echo $output[14]; ?>' name='Row 16'>
        </div>
        <div class="input-group">
            <label>Data Collection Period - Start Year</label>
            <input type="text" value='<?php echo $output[15]; ?>' name='Row 17'>
        </div>
        <div class="input-group">
            <label>Data Collection Period - End Year</label>
            <input type="text" value='<?php echo $output[16]; ?>' name='Row 18'>
        </div>
        <div class="input-group">
            <label>Data Collection Method</label>
            <select name="Row 19">
                <option value='Claims' <?php if ($output[17] == 'Claims') echo 'selected'; ?>>Claims</option>
                <option value='Electronic health record (EHR)' <?php if ($output[17] == 'Electronic health record (EHR)') echo 'selected'; ?>>Electronic health record (EHR)</option>
                <option value='Focus groups/interviews' <?php if ($output[17] == 'Focus groups/interviews') echo 'selected'; ?>>Focus groups/interviews</option>
                <option value='Multiple' <?php if ($output[17] == 'Multiple') echo 'selected'; ?>>Multiple</option>
                <option value='Other' <?php if ($output[17] == 'Other') echo 'selected'; ?>>Other</option>
                <option value='Other clinical or pharmacy data' <?php if ($output[17] == 'Other clinical or pharmacy data') echo 'selected'; ?>>Other clinical or pharmacy data</option>
                <option value='Other reviews' <?php if ($output[17] == 'Other reviews') echo 'selected'; ?>>Other reviews</option>
                <option value='Social media listening' <?php if ($output[17] == 'Social media listening') echo 'selected'; ?>>Social media listening</option>
                <option value='Surveys' <?php if ($output[17] == 'Surveys') echo 'selected'; ?>>Surveys</option>
            </select>
        </div>
        <div class="input-group">
            <label>If "Other" or "Multiple", please specify (Data Collection Method)</label>
            <input type="text" value='<?php echo $output[18]; ?>' name='Row 20'>
        </div>
        <div class="input-group">
            <label>If the data collection method is focus groups/interviews, surveys, social media listening, or combinations including these, specify the research participants.</label>
            <select name="Row 21">
                <option value='Patients' <?php if ($output[19] == 'Patients') echo 'selected'; ?>>Patients</option>
                <option value='Family/unpaid caregiver' <?php if ($output[19] == 'Family/unpaid caregiver') echo 'selected'; ?>>Family/unpaid caregiver</option>
                <option value='Clinicians' <?php if ($output[19] == 'Clinicians') echo 'selected'; ?>>Clinicians</option>
                <option value='Other' <?php if ($output[19] == 'Other') echo 'selected'; ?>>Other</option>
                <option value='Multiple' <?php if ($output[19] == 'Multiple') echo 'selected'; ?>>Multiple</option>
                <option value='N/A' <?php if ($output[19] == 'N/A') echo 'selected'; ?>>N/A</option>
            </select>
        </div>
        <div class="input-group">
            <label>If "Other" or "Multiple" is selected in previous column, please specify here</label>
            <input type="text" value='<?php echo $output[20]; ?>' name='Row 22'>
        </div>
        <div class="input-group">
            <label>If the study uses a secondary database, please specify (e.g., MEPS, IBM Marketscan)</label>
            <input type="text" value='<?php echo $output[21]; ?>' name='Row 23'>
        </div>
        <div class="input-group">
            <label>Geographic location: U.S. state(s)</label>
            <input type="text" value='<?php echo $output[22]; ?>' name='Row 24'>
        </div>
        <div class="input-group">
            <label>U.S. region</label>
            <select name="Row 25">
                <option value='All' <?php if ($output[23] == 'All') echo 'selected'; ?>>All</option>
                <option value='Midwest' <?php if ($output[23] == 'Midwest') echo 'selected'; ?>>Midwest</option>
                <option value='Northeast' <?php if ($output[23] == 'Northeast') echo 'selected'; ?>>Northeast</option>
                <option value='South' <?php if ($output[23] == 'South') echo 'selected'; ?>>South</option>
                <option value='West' <?php if ($output[23] == 'West') echo 'selected'; ?>>West</option>
                <option value='Multiple' <?php if ($output[23] == 'Multiple') echo 'selected'; ?>>Multiple</option>
                <option value='Not specified' <?php if ($output[23] == 'Not specified') echo 'selected'; ?>>Not specified</option>
            </select>
        </div>
        <div class="input-group">
            <label>Age</label>
            <select name="Row 26">
                <option value='Adult (18 or older)' <?php if ($output[24] == 'Adult (18 or older)') echo 'selected'; ?>>Adult (18 or older)</option>
                <option value='Both but not all age groups' <?php if ($output[24] == 'Both but not all age groups') echo 'selected'; ?>>Both but not all age groups</option>
                <option value='Not limited' <?php if ($output[24] == 'Not limited') echo 'selected'; ?>>Not limited</option>
                <option value='Pediatric (<18 years)' <?php if ($output[24] == 'Pediatric (<18 years)') echo 'selected'; ?>>Pediatric (Less then 18 Years)</option>
            </select>
        </div>
        <div class="input-group">
            <label>Race</label>
            <select name="Row 27">
                <option value='American Indian or Alaska Native' <?php if ($output[25] == 'American Indian or Alaska Native') echo 'selected'; ?>>American Indian or Alaska Native</option>
                <option value='Asian' <?php if ($output[25] == 'Asian') echo 'selected'; ?>>Asian</option>
                <option value='Black or African American' <?php if ($output[25] == 'Black or African American') echo 'selected'; ?>>Black or African American</option>
                <option value='Multiple but not all races' <?php if ($output[25] == 'Multiple but not all races') echo 'selected'; ?>>Multiple but not all races</option>
                <option value='Native Hawaiian or Other Pacific Islander' <?php if ($output[25] == 'Native Hawaiian or Other Pacific Islander') echo 'selected'; ?>>Native Hawaiian or Other Pacific Islander</option>
                <option value='Not limited' <?php if ($output[25] == 'Not limited') echo 'selected'; ?>>Not limited</option>
                <option value='Other' <?php if ($output[25] == 'Other') echo 'selected'; ?>>Other</option>
                <option value='White' <?php if ($output[25] == 'White') echo 'selected'; ?>>White</option>
            </select>
        </div>
        <div class="input-group">
            <label>If "Other" or "Multiple but not all races", please specify (Race)</label>
            <input type="text" value='<?php echo $output[26]; ?>' name='Row 28'>
        </div>
        <div class="input-group">
            <label>Gender</label>
            <select name="Row 29">
                <option value='Men' <?php if ($output[27] == 'Men') echo 'selected'; ?>>Men</option>
                <option value='Multiple but not all genders' <?php if ($output[27] == 'Multiple but not all genders') echo 'selected'; ?>>Multiple but not all genders</option>
                <option value='Non-binary/non-conforming' <?php if ($output[27] == 'Non-binary/non-conforming') echo 'selected'; ?>>Non-binary/non-conforming</option>
                <option value='Not limited' <?php if ($output[27] == 'Not limited') echo 'selected'; ?>>Not limited</option>
                <option value='Transgender' <?php if ($output[27] == 'Transgender') echo 'selected'; ?>>Transgender</option>
                <option value='Women' <?php if ($output[27] == 'Women') echo 'selected'; ?>>Women</option>
            </select>
        </div>
        <div class="input-group">
            <label>If "Multiple but not all genders", please specify (Gender)</label>
            <input type="text" value='<?php echo $output[28]; ?>' name='Row 30'>
        </div>
        <div class="input-group">
            <label>Insurance Status/Type</label>
            <select name="Row 31">
                <option value='Commercial/private (HMO, PPO, POS, etc.)' <?php if ($output[29] == 'Commercial/private (HMO, PPO, POS, etc.)') echo 'selected'; ?>>Commercial/private (HMO, PPO, POS, etc.)</option>
                <option value='Medicaid' <?php if ($output[29] == 'Medicaid') echo 'selected'; ?>>Medicaid</option>
                <option value='Medicare' <?php if ($output[29] == 'Medicare') echo 'selected'; ?>>Medicare</option>
                <option value='Multiple but not all insurance types' <?php if ($output[29] == 'Multiple but not all insurance types') echo 'selected'; ?>>Multiple but not all insurance types</option>
                <option value='No insurance' <?php if ($output[29] == 'No insurance') echo 'selected'; ?>>No insurance</option>
                <option value='Not limited' <?php if ($output[29] == 'Not limited') echo 'selected'; ?>>Not limited</option>
            </select>
        </div>
        <div class="input-group">
            <label>If "Multiple but not all insurance types", please specify (Insurance Status/Type)</label>
            <input type="text" value='<?php echo $output[30]; ?>' name='Row 32'>
        </div>
        <div class="input-group">
            <label>Other characteristics, please specify</label>
            <input type="text" value='<?php echo $output[31]; ?>' name='Row 33'>
        </div>
        <div class="input-group">
            <label>Primary Therapeutic Area</label>
            <input type="text" value='<?php echo $output[32]; ?>' name='Row 34'>
        </div>
        <div class="input-group">
            <label>Does the patient population fall within one of these therapeutic areas?</label>
            <select name="Row 35">
                <option value="Alzheimer's/Dementia" <?php if ($output[33] == "Alzheimer's/Dementia") echo 'selected'; ?>>Alzheimer's/Dementia</option>
                <option value='Cardiology' <?php if ($output[33] == 'Cardiology') echo 'selected'; ?>>Cardiology</option>
                <option value='Diabetes' <?php if ($output[33] == 'Diabetes') echo 'selected'; ?>>Diabetes</option>
                <option value='HIV' <?php if ($output[33] == 'HIV') echo 'selected'; ?>>HIV</option>
                <option value='Lupus' <?php if ($output[33] == 'Lupus') echo 'selected'; ?>>Lupus</option>
                <option value='NASH (Nonalcoholic Steatohepatitis)' <?php if ($output[33] == 'NASH (Nonalcoholic Steatohepatitis)') echo 'selected'; ?>>NASH (Nonalcoholic Steatohepatitis)</option>
                <option value='None of the above' <?php if ($output[33] == 'None of the above') echo 'selected'; ?>>None of the above</option>
                <option value='Not specified/broad application' <?php if ($output[33] == 'Not specified/broad application') echo 'selected'; ?>>Not specified/broad application</option>
                <option value='Oncology' <?php if ($output[33] == 'Oncology') echo 'selected'; ?>>Oncology</option>
                <option value='Schizophrenia' <?php if ($output[33] == 'Schizophrenia') echo 'selected'; ?>>Schizophrenia</option>
            </select>
        </div>
        <div class="input-group">
            <label>Treatment</label>
            <input type="text" value='<?php echo $output[34]; ?>' name='Row 36'>
        </div>
        <div class="input-group">
            <label>Care/Treatment (Encounter) Setting</label>
            <select name="Row 37">
                <option value='Community center' <?php if ($output[35] == 'Community center') echo 'selected'; ?>>Community center</option>
                <option value='ED' <?php if ($output[35] == 'ED') echo 'selected'; ?>>ED</option>
                <option value='ICU' <?php if ($output[35] == 'ICU') echo 'selected'; ?>>ICU</option>
                <option value='Inpatient/hospital' <?php if ($output[35] == 'Inpatient/hospital') echo 'selected'; ?>>Inpatient/hospital</option>
                <option value='Multiple' <?php if ($output[35] == 'Multiple') echo 'selected'; ?>>Multiple</option>
                <option value='Not specified' <?php if ($output[35] == 'Not specified') echo 'selected'; ?>>Not specified</option>
                <option value='Nursing homes and other long-term care facilities' <?php if ($output[35] == 'Nursing homes and other long-term care facilities') echo 'selected'; ?>>Nursing homes and other long-term care facilities</option>
                <option value='Other' <?php if ($output[35] == 'Other') echo 'selected'; ?>>Other</option>
                <option value='Outpatient/ambulatory' <?php if ($output[35] == 'Outpatient/ambulatory') echo 'selected'; ?>>Outpatient/ambulatory</option>
                <option value='Pharmacy' <?php if ($output[35] == 'Pharmacy') echo 'selected'; ?>>Pharmacy</option>
                <option value='Primary care/family medicine/general medicine/provider office' <?php if ($output[35] == 'Primary care/family medicine/general medicine/provider office') echo 'selected'; ?>>Primary care/family medicine/general medicine/provider office</option>
                <option value='Specialty clinic' <?php if ($output[35] == 'Specialty clinic') echo 'selected'; ?>>Specialty clinic</option>
                <option value='Telehealth' <?php if ($output[35] == 'Telehealth') echo 'selected'; ?>>Telehealth</option>
            </select>
        </div>
        <div class="input-group">
            <label>If "Other" or "Multiple", please specify (Care/Treatment (Encounter) Setting)</label>
            <input type="text" value='<?php echo $output[36]; ?>' name='Row 38'>
        </div>
        <div class="input-group">
            <label>Notes</label>
            <input type="text" value='<?php echo $output[37]; ?>' name='Notes'>
        </div>
        <div class="input-group">
            <label>Reviewed</label>
            <select name="Reviewed" <?php if ($_SESSION["role"] == "user") echo "style='pointer-events:none'"; ?>>
                <option value="1" <?php if ($output[38] == "1") echo "selected"; ?>>Yes</option>
                <option value="0" <?php if ($output[38] == "0") echo "selected"; ?>>No</option>
            </select>
        </div>
        <div class="input-group">
            <label>Completed</label>
            <select name="Completed">
                <option value="1" <?php if ($output[39] == "1") echo "selected"; ?>>Yes</option>
                <option value="0" <?php if ($output[39] == "0") echo "selected"; ?>>No</option>
            </select>
        </div>
        <button class="home">Submit</button>
    </form>
</div>
<script>
    let inputs = document.querySelectorAll("input");
    let selects = document.querySelectorAll("select");

    function lockall(value) {
        if (value == "Yes") {
            for (let i = 7; i < inputs.length; i++) {
                inputs[i].style.pointerEvents = 'all';
            }
            for (let i = 1; i < selects.length; i++) {
                selects[i].style.pointerEvents = 'all';
            }
        } else {
            for (let i = 7; i < (inputs.length) - 1; i++) {
                inputs[i].style.pointerEvents = 'none';
            }
            for (let i = 1; i < selects.length; i++) {
                selects[i].style.pointerEvents = 'none';
            }
        }
    }
    <?php
    if (isset($_GET["id"]))
    {
        if ($_SESSION["role"] == "user") {
            if ($output[39] == 1) {
                echo 'for (let i = 0; i < inputs.length; i++) {
                    inputs[i].style.pointerEvents = "none";
                }
                for (let i = 0; i < selects.length; i++) {
                    selects[i].style.pointerEvents = "none";
                }';
            }
        }
    }
?>
</script>
