<?php

include "config.php";
include "header.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "select * from `modules`.`oop_2` where `Row Id` = $id";
    $result = $conn->query($sql);
    $result = mysqli_fetch_assoc($result);
    $getOut = $result;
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
<title>Update OOP Data</title>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="form">
    <form action="updateoop.php" method="post">
        <?php
        $getinputs = "select * from `slr`.`oop`";
        $inputs = $conn->query($getinputs);
        while ($row = $inputs->fetch_assoc()) {
            if ($row["Type"] == 'Locked') {
                echo "<div class='input-group'>";
                echo "<label>" . $row["Column Name"] . "</label>";
                echo "<input type='text' style='pointer-events:none' value='" . $getOut[$row["name"]] . "' name='" . $row["name"] . "'>";
                echo "</div>";
            } else if ($row["Type"] == "Select") {
                if ($row["Column Name"] == 'Reviewed' || $row["Column Name"] == 'Completed') {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<select name='" . $row["name"] . "' id='" . $row["name"] . "'><option value='0'";
                    if ($getOut[$row["name"]] == 0) {
                        echo 'selected';
                    }
                    echo ">No</option><option value='1'";
                    if ($getOut[$row["name"]] == 1) {
                        echo 'selected';
                    }
                    echo ">Yes</option> </select>";
                    echo "</div>";
                } else if ($row["Column Name"] == "Is this type of OOP stratified by demographic, clinical, economic, and social characteristics? (Yes/No)") {
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<select name='" . $row["name"] . "' onchange='showoop(value)'>
                        <option value='no'";
                    if ($getOut[$row["name"]] == 'no') {
                        echo 'selected';
                    }
                    echo ">No</option><option value='yes'";
                    if ($getOut[$row["name"]] == 'yes') {
                        echo 'selected';
                    }
                    echo ">Yes</option></select>";
                    echo "</div>";
                    echo "<div class='fieldset'>";
                } else {
                    if ($row["Column Name"] == "Patient Decision/Behavior") {
                        echo "</div>";
                    }
                    echo "<div class='input-group'>";
                    echo "<label>" . $row["Column Name"] . "</label>";
                    echo "<select name='" . $row["name"] . "'>";
                    $getselect = "select `Option` from `slr`.`multiplechoice` where `Name` = '" . $row["Column Name"] . "';";
                    $selects = $conn->query($getselect);
                    while ($r = $selects->fetch_assoc()) {
                        echo "<option value='" . $r["Option"] . "'";
                        if ($getOut[$row["name"]] == $r["Option"]) {
                            echo 'selected';
                        }
                        echo ">" . $r["Option"] . "</option>";
                    }
                    echo "</select></div>";
                }
            } else if ($row["Type"] == "Multiple choice") {
                echo "<div class='input-group relative'>";
                echo "<label>" . $row["Column Name"] . "</label>";
                echo "<textarea name='" . $row["name"] . "' onclick='showdropdown(this)'>" . $getOut[$row["name"]] . "</textarea>";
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
                echo "<textarea name='" . $row["name"] . "' >" . $getOut[$row["name"]] . "</textarea>";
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
    <?php $role = $_SESSION["role"]; ?>
    <?php echo "<script>let role = '$role';" ?>;
    </script>
    <script>
        if(role=='user')
        {
            $("#Reviewed").css("pointer-events","none");
        }
        if ($("#Completed").val() == 1 && role=='user') {
            $("textarea").css("pointer-events", "none");
            $("input").css("pointer-events", "none");
            $("select").css("pointer-events", "none");
        }
    </script>
</div>