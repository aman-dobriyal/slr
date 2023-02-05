<?php
include "config.php";
include "header.php";
$email = $_SESSION["email"];
$name = $_SESSION["name"];
$setlimit = 50;
if (!isset($_GET["start"])) {
    $startrange = 0;
} else if (isset($_GET["start"])) {
    $startrange = $_GET["start"];
}
?>
<title>Study Characteristics</title>
<style>
    body{
        display: flex;
        flex-direction: column;
    }
    .hero {
        overflow: scroll;
        padding-top: 20px;
        padding-bottom: 60px;
        height: 100%;
    }

    table {
        width: 100%;
        text-align: center;
        border-top: 1px solid grey;
        border-bottom: 1px solid grey;
        font-size: 14px;
        position: relative;
    }

    table tr {
        border-top: 1px solid grey;
    }

    table tr th {
        max-width: 250px;
        height: 40px;
        padding: 10px;
        border-right: 1px solid grey;
    }

    table tr td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 250px;
        height: 40px;
        padding: 10px;
        border-right: 1px solid grey;
    }

    .action {
        display: flex;
        align-items: center;
        justify-content: center;
        column-gap: 20px;
    }

    .action img{
        height: 20px;
    }

    pagination {
        position: absolute;
        bottom: 10px;
        height: 40px;
        width: 100%;
        background-color: white;
        display: flex;
        justify-content: flex-end;
        padding-right: 40px;
        align-items: center;
        column-gap: 15px;
    }

    pagination .img {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 30px;
        width: 30px;
        background-color: white;
        border: 1px solid grey;
        cursor: pointer;
        border-radius: 100%;
        box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
    }

    pagination .img:hover {
        transform: scale(0.9);
    }

    pagination .img img {
        height: 15px;
    }
</style>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <?php if ($_SESSION["role"] == "admin") echo "<button onclick=\"location.href='users.php';\" class='users'>USER MANAGEMENT</button>"; ?>
    <?php if ($_SESSION["role"] == "admin") echo "<button onclick=\"location.href='export.php?name=study';\" class='addmodule'>EXPORT</button>"; ?>
    <?php if ($_SESSION["role"] == "admin") echo "<button onclick=\"location.href='register.php';\" class='users'>ADD USER</button>"; ?>
    <?php if ($_SESSION["role"] == "admin") echo "<button onclick=\"location.href='allocation.php';\" class='users'>UPDATE ALLOCATION</button>"; ?>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="hero">
    <?php
    $getable = "Select `column name`,`category` from `slr`.`study`";
    $getable = $conn->query($getable);
    echo "<table>";
    echo "<tr>";
    echo "<th rowspan='2'>Edit</th>";
    $checkarray = [];
    while ($row = $getable->fetch_assoc()) {
        if ($row["category"] == 'No category') {
            echo "<th rowspan='2'>" . $row["column name"] . "</th>";
        } else {
            if (!in_array($row["category"], $checkarray)) {
                $getcount = "SELECT * FROM `slr`.`study` WHERE `Category` = '" . $row["category"] . "';";
                $result = $conn->query($getcount);
                $count = mysqli_num_rows($result);
                echo "<th colspan='$count'>" . $row["category"] . "</th>";
                array_push($checkarray, $row["category"]);
            }
        }
    }
    echo "<tr>";
    $getable = "Select `column name`,`category` from `slr`.`study`";
    $getable = $conn->query($getable);
    while ($row = $getable->fetch_assoc()) {
        if ($row["category"] != 'No category') {
            echo "<th>" . $row["column name"] . "</th>";
        }
    }
    echo "</tr>";
    ?>
    <?php
    if ($_SESSION["role"] == "user") {
        $sql = "select * from `modules`.`study_2` where `Allocation` = '$name' Order By `Authors` LIMIT $startrange,$setlimit;";
        $rowcount = "select count(*) from `modules`.`study_2` where `Allocation` = '$name' Order By `Authors`";
    } else if ($_SESSION["role"] == "reviewer") {
        $sql = "select * from `modules`.`study_2` where `Reviewer` = '$name' and `Row Id` Order By `Authors` LIMIT $startrange,$setlimit;";
        $rowcount = "select count(*) from `modules`.`study_2` where `Reviewer` = '$name' Order By `Authors`";
    } else {
        $sql = "select * from `modules`.`study_2` Order By `Authors` LIMIT $startrange,$setlimit;";
        $rowcount = "select count(*) from `modules`.`study_2` Order By `Authors`";
    }
    $totalrow = $conn->query($rowcount);
    $totalrow = mysqli_fetch_row($totalrow);
    $totalrow = $totalrow[0];
    $result = $conn->query($sql);
    $result = mysqli_fetch_all($result, MYSQLI_ASSOC);
    for ($i = 0; $i < count($result); $i++) {
        echo "<tr>";
        echo "<td class='action'><a target = '_blank' href='updatestudy.php?id=" . $result[$i]["Row Id"] . "'><img src='../images/editing.png'></a><a target = '_blank' href='addoop.php?uid=" . $result[$i]["Row Id"] . "'><img src='../images/add.png'></a></td>";
        foreach ($result[$i] as $key => $value) {
            if ($key == 'Completed' || $key == 'Reviewed') {
                if ($value == 0) {
                    echo "<td>No</td>";
                } else {
                    echo "<td>Yes</td>";
                }
            } else {
                echo "<td>$value</td>";
            }
        }
        echo "</tr>";
    }
    ?>
    </table>
</div>
<pagination>
    <?php if ($startrange + 50 >= $totalrow) {
        $gap = $startrange - $startrange;
        $endrange = $totalrow;
    } else {
        $endrange = $startrange + 50;
    }
    echo "Showing entries $startrange to $endrange of $totalrow" ?>
    <div class="img" onclick="location.href='studymodule.php?start=<?php echo $startrange - 50; ?>'" <?php if ($startrange == 0) echo "style='display:none;'"; ?>><img src="../images/back.png" alt="back"></div>
    <div class="img" onclick="location.href='studymodule.php?start=<?php echo $startrange + 50 ?>'" <?php if ($startrange + 50 >= $totalrow) echo "style='display:none;'"; ?>><img src="../images/next.png" alt="next"></div>
</pagination>
<script>
</script>