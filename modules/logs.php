<?php
include "config.php";
include "header.php";
if (!isset($_SESSION["email"])) {
    header("Location: ../index.php");
}
if(isset($_POST["start"]))
{
    $start = $_POST["start"];
    $end = $_POST["end"];
    $start = explode("-",$start);
    $startday = $start[2];
    $startmonth = $start[1];
    $startyear = $start[0];
    $start = $startyear . "-" . $startmonth . "-" . $startday;
    $end = explode("-",$end);
    $endday = $end[2];
    $endmonth = $end[1];
    $endyear = $end[0];
    $end = $endyear . "-" . $endmonth . "-" . $endday;
}   
else
{
    $start = date("20y-01-01");
    $end = date("20y-m-d");
}
$getusers = "Select name from `slr`.`users` where role = 'user'";
$getusers = $conn->query($getusers);
$completed = [];
$users = [];
while($row = $getusers->fetch_assoc()) { 
    $getcounts = "select count(*) from `slr`.`logs` where username = '".$row["name"]."' and (`date`>='$start' and `date`<='$end');";
    $getcounts = $conn->query($getcounts);
    $getcounts = mysqli_fetch_row($getcounts);
    $count = $getcounts[0];
    array_push($completed,$count);
    array_push($users,$row["name"]);
}
echo "<script>let comp = " . json_encode($completed) . "; let users = " . json_encode($users) . ";"."</script>";
?>
<style>
    .hero {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        row-gap: 100px;
        width: 100%;
        padding-top: 50px;
        padding-bottom: 50px;
    }

    .row {
        display: flex;
        width: fit-content;
        column-gap: 50px;
    }

    .col {
        display: flex;
        flex-direction: column;
    }

    .card {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 250px;
        height: 80px;
        border: none;
        border-radius: 12px;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    }

    h5 {
        font-size: 14px;
        margin-top: 10px;
    }

    p {
        font-size: 18px;
        font-weight: 500;
    }

    sub {
        margin-left: 4px;
        color: green;
    }

    .chart {
        width: 50%;
        border-radius: 12px;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        padding: 10px;
    }
    form{
        display: flex;
        height: fit-content;
        width: fit-content;
        column-gap: 20px;
        align-items: flex-end;
        padding-left: 20px;
    }
    form input{
        width: fit-content;
        border: none;
        border-bottom: 1px solid grey;
        padding-left: 5px;
    }
    input:focus{
        outline: none;
    }
    .submit{
        height: 40px;
        width: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 100%;
        box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
    }
    .submit img{
        height: 20px;
    }
</style>
<title>Logs</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="hero">
    <div class="row">
        <div class="card">
            <h5>Total Entries</h5>
            <?php
            $sql = "select * from `modules`.`study_2`";
            $totalcount = $conn->query($sql);
            $totalcount = mysqli_num_rows($totalcount);
            ?>
            <p><?php echo $totalcount; ?></p>
        </div>
        <div class="card">
            <h5>Completed Entries</h5>
            <?php
            $sql = "select * from `modules`.`study_2` where Completed = 1";
            $completed = $conn->query($sql);
            $completed = mysqli_num_rows($completed);
            ?>
            <p><?php echo $completed; ?><sub><?php echo round(($completed * 100) / $totalcount, 1); ?>%</sub></p>
        </div>
        <div class="card">
            <h5>Reviewed Entries</h5>
            <?php
            $sql = "select * from `modules`.`study_2` where Reviewed = 1";
            $reviewed = $conn->query($sql);
            $reviewed = mysqli_num_rows($reviewed);
            ?>
            <p><?php echo $reviewed; ?><sub><?php echo round(($reviewed * 100) / $totalcount, 1); ?>%</sub></p>
        </div>
    </div>
    <div class="chart">
        <form action="logs.php" method="post">
            <div class="col">
                <label>Starting Date</label>
                <input type="date" name="start" value='<?php if(isset($_POST["start"])) echo $_POST["start"]; else echo $start; ?>' required>
            </div>
            <div class="col">
                <label>Ending Date</label>
                <input type="date" name="end" value='<?php if(isset($_POST["start"])) echo $_POST["end"]; else echo $end; ?>' required>
            </div>
            <button class='addmodule submit'><img src="../images/check.png"></button>
        </form>
        <canvas id="datefilter">
            <script>
                const p = document.getElementById('datefilter');
                new Chart(p, {
                    type: 'bar',
                    data: {
                        labels: users,
                        datasets: [{
                                label: 'Completed Entries',
                                data: comp,
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            </script>
        </canvas>
    </div>
    <?php
    $getusers = "select name from `slr`.`users` where role = 'user';";
    $getusers = $conn->query($getusers);
    $allocated = [];
    $completed = [];
    $user = [];
    while ($row = $getusers->fetch_assoc()) {
        $getcompleted = "select * from `modules`.`study_2` where Allocation = '" . $row["name"] . "' and Completed = 1";
        $getcompleted = $conn->query($getcompleted);
        $getcompleted = mysqli_num_rows($getcompleted);
        $totalcomplete = "select * from `modules`.`study_2` where Allocation = '" . $row["name"] . "'";
        $totalcomplete = $conn->query($totalcomplete);
        $totalcomplete = mysqli_num_rows($totalcomplete);
        array_push($completed, $getcompleted);
        array_push($user, $row["name"]);
        array_push($allocated, $totalcomplete);
    }
    echo "<script>let completed = " . json_encode($completed) . "; let user = " . json_encode($user) . "; let allocated = " . json_encode($allocated) . "</script>";
    ?>
    <div class="chart">
        <canvas id="completed">
            <script>
                const ctx = document.getElementById('completed');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: user,
                        datasets: [{
                                label: 'Completed Entries',
                                data: completed,
                                borderWidth: 1,
                            },
                            {
                                label: 'Allocated Entries',
                                data: allocated,
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            </script>
        </canvas>
    </div>
    <?php
    $getusers = "select name from `slr`.`users` where role = 'reviewer';";
    $getusers = $conn->query($getusers);
    $reviewed = [];
    $reviewer = [];
    $allocated = [];
    while ($row = $getusers->fetch_assoc()) {
        $getreviewed = "select * from `modules`.`study_2` where Reviewer = '" . $row["name"] . "' and Reviewed = 1";
        $getreviewed = $conn->query($getreviewed);
        $getreviewed = mysqli_num_rows($getreviewed);
        $totalreview = "select * from `modules`.`study_2` where Reviewer = '" . $row["name"] . "'";
        $totalreview = $conn->query($totalreview);
        $totalreview = mysqli_num_rows($totalreview);
        array_push($reviewed, $getreviewed);
        array_push($allocated, $totalreview);
        array_push($reviewer, $row["name"]);
    }
    echo "<script>let reviewed = " . json_encode($reviewed) . "; let reviewer = " . json_encode($reviewer) . "; allocated = " . json_encode($allocated) . ";</script>";
    ?>
    <div class="chart">
        <canvas id="reviewed">
            <script>
                const r = document.getElementById('reviewed');
                new Chart(r, {
                    type: 'bar',
                    data: {
                        labels: reviewer,
                        datasets: [{
                                label: 'Reviewed Entries',
                                data: reviewed,
                                borderWidth: 1
                            },
                            {
                                label: 'Allocated Entries',
                                data: allocated,
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            </script>
        </canvas>
    </div>
</div>