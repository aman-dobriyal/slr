<?php
    include "config.php";
    include "header.php";
if(isset($_POST["filename"]))
{
        $csv = $_FILES['file']["tmp_name"];
        $csvAsArray = array_map('str_getcsv', file($csv));
        $dataUpload = "Insert into `modules`.`study` (";
        for($i=0; $i<1; $i++)
        {  
            for($j=0; $j<count($csvAsArray[$i]); $j++)
            {
                    if($j==0)
                    {
                        $dataUpload = $dataUpload . "`Reviewer`,";
                    }
                    else if($j == (count($csvAsArray[$i])-1))
                    {
                        $dataUpload = $dataUpload . "`" . $csvAsArray[$i][$j] . "`) values ";
                    }
                    else
                    {
                        $dataUpload = $dataUpload . "`" . $csvAsArray[$i][$j] . "`,";
                    }
            }
        }
        for($i=1; $i<count($csvAsArray); $i++)
        {
            $uploadRow = $dataUpload;
            for($j=0; $j<count($csvAsArray[$i]); $j++)
            {
                $value = $csvAsArray[$i][$j];
                $value = trim($value," ");
                $value = addslashes($value);
                if($j==0)
                {
                    $uploadRow = $uploadRow . "('" . $value . "',";
                }
                else if($j == (count($csvAsArray[$i])-1))
                {
                    $uploadRow = $uploadRow . "'" . $value . "');";
                }
                else
                {
                    $uploadRow = $uploadRow . "'" . $value . "',";
                }
            }
            echo $uploadRow;
            $result = $conn->query($uploadRow);
            if($result)
            {
                echo "Row $i uploaded";
            }
            else
            {
                echo "Failed to upload row $i";
            }
        }
}
?>
<style>
    .hero{
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 50px;
    }
    form
    {
        display: flex;
        flex-direction: column;
        align-items: center;
        row-gap: 20px;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        background-color: white;
        padding: 30px;
        border-radius: 20px;
    }
    input[type='file']{
        width: 250px;
        padding: 10px;
        border: 1px solid grey;
    }
</style>
<div class="navbar">
    <button onclick="location.href='dashboard.php';" class='home'>HOME</button>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='users.php';\" class='users'>USER MANAGEMENT</button>";?>
    <?php if($_SESSION["role"]=="admin") echo "<button onclick=\"location.href='register.php';\" class='users'>ADD USER</button>";?>
    <button onclick="location.href='logout.php';" class='logout'>LOGOUT</button>
</div>
<div class="hero">
<form action="upload.php" method="post" enctype="multipart/form-data"> 
    <h3>Add Module</h3>
    <input type="text" name="filename" style='display:none'>
    <input type="file" accept=".csv" name='file' class="file">
    <button class="home" type="submit">Submit</button>
</form>
</div>