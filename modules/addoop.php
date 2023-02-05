<?php

include "config.php";
include "header.php";
if (isset($_GET["uid"])) {
    $id = $_GET["uid"];
    $sql = "select * from `modules`.`study_2` where `Row Id` = $id";
    $result = $conn->query($sql);
    $result = mysqli_fetch_assoc($result);
    $getOut = $result;
}
if (isset($_POST["PMID"])) {
    $addoop = "INSERT INTO `modules`.`oop_2`(";
    foreach ($_POST as $name => $value)
    {
        $name = str_replace("_"," ",$name);
        if($name=='Notes')
        {
            $addoop = $addoop . "`$name`) values (";
        }
        else
        {
            $addoop = $addoop . "`$name`,";
        }
    }
    foreach ($_POST as $name => $value) {
        $value = addslashes($value);
        if ($name == 'Notes') {
            $addoop = $addoop . "'$value')";
        } else {
            $addoop = $addoop . "'$value',";
        }
    }
    $result = $conn->query($addoop);
    if ($result == 1) {
        echo "<script>alert('OOP Data Added'); location.href = 'oopmodule.php';</script>";
    } else {
        echo "<script>alert('Failed to add OOP Data');</script>";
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
        width: 100%;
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

    .fieldset {
        display: flex;
        flex-wrap: wrap;
        column-gap: 30px;
        Row-gap: 40px;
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
<title>Add OOP Data</title>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="form">
    <form action="addoop.php" method="post">
        <?php
        $getinputs = "select * from `slr`.`oop`";
        $inputs = $conn->query($getinputs);
        while ($row = $inputs->fetch_assoc()) {
            if ($row["Type"] == 'Locked') {
                if ($row["name"] == "Row Id") {
                    continue;
                } else if ($row["name"] == "Unique Id") {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<input type='text' style='pointer-events:none' value='" . $getOut["Row Id"] . "' name='" . $row["name"] . "'>";
                    echo "</div>";
                } else {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<input type='text' style='pointer-events:none' value='" . $getOut[$row["name"]] . "' name='" . $row["name"] . "'>";
                    echo "</div>";
                }
            } else if ($row["Type"] == "Select") {
                if ($row["Column Name"] == 'Reviewed' || $row["Column Name"] == 'Completed') {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<select name='" . $row["name"] . "'>
                        <option value='0'>No</option>
                        <option value='1'>Yes</option>
                        </select>
                        ";
                    echo "</div>";
                } else if ($row["Column Name"] == "Is this type of OOP stratified by demographic, clinical, economic, and social characteristics? (Yes/No)") {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<select name='" . $row["name"] . "' onchange='showoop(value)'>
                        <option value='no'>No</option>
                        <option value='yes'>Yes</option>
                        </select>
                        ";
                    echo "</div>";
                    echo "<div class='fieldset'>";
                } else {
                    if($row["Column Name"]=="Patient Decision/Behavior")
                    {
                        echo "</div>";
                    }
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<select name='" . $row["name"] . "'>";
                    $getselect = "select `Option` from `slr`.`multiplechoice` where `Name` = '" .$row["Column Name"] ."'";
                    $selects = $conn->query($getselect);
                    while($row = $selects->fetch_assoc())
                    {
                        if($row["Option"]=="N/A")
                        {
                            echo "<option value='".$row["Option"]."' selected>".$row["Option"]."</option>";
                        }
                        else
                        {
                            echo "<option value='".$row["Option"]."'>".$row["Option"]."</option>";
                        }
                    }
                    echo "</select></div>";
                }
            } else if ($row["Type"] == "Multiple choice") {
                echo "<div class='input-group relative'>";
                echo "<label>" . $row["Column Name"] . "</label>";
                echo "<textarea name='" . $row["name"] . "' onclick='showdropdown(this)'></textarea>";
                echo "<div class='dropdown'>";
                $getoptions = "select `option` from `slr`.`multiplechoice` where `Name` = '" . $row["Column Name"] . "';";
                $options = $conn->query($getoptions);
                while ($o = $options->fetch_assoc()) {
                    echo "<div class='option' onclick='addtoinput(this)'>" . $o["option"] . "</div>";
                }
                echo "</div>";
                echo "</div>";
            } else if ($row["Type"] == "Free text") {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<textarea name='" . $row["name"] . "' ></textarea>";
                    echo "</div>";
            }
        }
        ?>
        <button class="home">Submit</button>
    </form>
    <script>
        let fieldset = document.querySelector(".fieldset");
        $(fieldset).hide();

        function showoop(value) {
            if (value == 'yes') {
                $(fieldset).show();
            } else {
                $(fieldset).hide();
            }
        }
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
    </script>
</div>