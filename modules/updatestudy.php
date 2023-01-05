<?php

include "config.php";
include "header.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "select * from `modules`.`study_2` where `Row Id` = $id";
    $result = $conn->query($sql);
    $result = mysqli_fetch_assoc($result);
    $output = $result;
}
if (isset($_POST["PMID"])) {
    $id = $_POST["Row_Id"];
    $sql = "UPDATE `modules`.`study_2` SET ";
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
        echo "<script>alert('OOP Data Added'); location.href='updatestudy.php?id=" . $id . "';</script>";
    } else {
        echo "<script>alert('Failed to add OOP Data'); location.href='updatestudy.php?id=" . $id . "'</script>";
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
    textarea {
        height: fit-content;
        width: fit-content;
        resize: both;
    }

    textarea:focus {
        outline: none;
    }

    .relative {
        position: relative;
    }

    .dropdown {
        display: flex;
        position: absolute;
        z-index: 20;
        top: 100px;
        min-width: 100px;
        max-height: 300px;
        overflow-y: scroll;
        flex-direction: column;
        background-color: white;
        padding-left: 5px;
        width: fit-content;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        padding-bottom: 5px;
        padding-top: 5px;
    }

    .option {
        display: flex;
        align-items: center;
        height: fit-content;
    }

    .option:hover {
        background-color: grey;
        color: white;
        cursor: pointer;
    }
</style>
<title>Update Study Characteristics</title>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="form">
    <form action="updatestudy.php" method="post">
    <?php
        $getinputs = "select * from `slr`.`study`";
        $inputs = $conn->query($getinputs);
        while ($row = $inputs->fetch_assoc()) {
            if ($row["Type"] == 'Locked') {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<input type='text' style='pointer-events:none' value='" . $output[$row["name"]] . "' name='" . $row["name"] . "'>";
                    echo "</div>";
            } else if ($row["Type"] == "Select") {
                if ($row["Column Name"] == 'Reviewed' || $row["Column Name"] == 'Completed') {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<select name='" . $row["name"] . "'><option value='0'";
                    if($output[$row["name"]]==0)
                    {
                        echo 'selected';
                    }
                    echo ">No</option><option value='1'";
                    if($output[$row["name"]]==1)
                    {
                        echo 'selected';
                    }
                    echo ">Yes</option> </select>";
                    echo "</div>";
                } 
                else {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<select name='" . $row["name"] . "'><option value='yes'";
                    if($output[$row["name"]]=='yes')
                    {
                        echo 'selected';
                    }
                    echo ">Yes</option><option value='no'";
                    if($output[$row["name"]]=='no')
                    {
                        echo 'selected';
                    }
                    echo ">No</option>
                        </select>
                        ";
                    echo "</div>";
                }
            } else if ($row["Type"] == "Multiple choice") {
                echo "<div class='input-group relative'>";
                echo "<label>" . $row["Column Name"] . "</label>";
                echo "<textarea name=\"" . $row["name"] . "\" onclick='showdropdown(this)'>".$output[$row["name"]]."</textarea>";
                echo "<div class='dropdown'>";
                $row["Column Name"] = str_replace("'","''",$row["Column Name"]);
                $getoptions = "select `option` from `slr`.`multiplechoice` where `Name` = '" . $row["Column Name"] . "';";
                $options = $conn->query($getoptions);
                while ($o = $options->fetch_assoc()) {
                    echo "<div class='option' onclick='addtoinput(this)'>" . $o["option"] . "</div>";
                }
                echo "</div>";
                echo "</div>";
            } else if ($row["Type"] == "Free text") {
                if ($row["Column Name"] == "Employment Status") {
                    echo "</div>";
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<textarea name=\"" . $row["name"] . "\" >".$output[$row["name"]]."</textarea>";
                    echo "</div>";
                } else {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<textarea name=\"" . $row["name"] . "\" >".$output[$row["name"]]."</textarea>";
                    echo "</div>";
                }
            }
        }
        ?>
        <button class="home">Submit</button>
    </form>
</div>
<script>
    $(".dropdown").hide();

    function showdropdown(elem) {
        let inputgroup = elem.parentNode;
        let dropdown = inputgroup.querySelector(".dropdown");
        $(".dropdown").hide();
        $(dropdown).show();
    }

    function addtoinput(elem) {
        let dropdown = elem.parentNode;
        let inputgroup = dropdown.parentNode;
        let textarea = inputgroup.querySelector("textarea");
        let currentValue = textarea.value;
        if (currentValue == "") {
            textarea.value = elem.textContent + "; ";
        } else {
            textarea.value = currentValue + elem.textContent + "; ";
        }
    }
    $('body').click(function(e) {
        var target = $(e.target);
        if (!target.is('textarea') && !target.is('.option')) {
            $(".dropdown").hide();
        }
    });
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
            if ($output['Completed'] == 1) {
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
