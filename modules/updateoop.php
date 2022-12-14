<?php
include "config.php";
$sql = "UPDATE `modules`.`oop_data_extraction` SET ";
foreach($_POST as $name=>$value)
{
    $name = str_replace("_"," ",$name);
    if($name == 'Row Id')
    {
       $id = $value;
       continue;
    }
    else if($name == 'Completed')
    {
        $sql = $sql . "`$name` = " . "'$value' where `Row Id` = $id;";
    }
    else
    {
        $value = addslashes($value);
        $sql = $sql . "`$name` = " . "'$value',";
    }
}

$result = $conn->query($sql);
if($result == 1)
{
    echo "<script>alert('Data Updated'); location.href = 'form.php?id=$id';</script>";
}
?>