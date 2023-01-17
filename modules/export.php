<?php
include "config.php";
session_start();
if(!isset($_SESSION["email"]))
{
    header("Location: ../index.php");
}
if(isset($_GET["name"]))
{
    $name = $_GET["name"];
    $date = date("d-m-y");
    $filename = $name . $date.".csv";
    $sql = "select `Column Name` from `slr`.`$name`";
    $result = mysqli_query($conn, $sql);
    $fp = fopen($filename, 'wb');
    $header = [];
    while($row = mysqli_fetch_assoc($result))
    {
        array_push($header,$row["Column Name"]);
    }
    fputcsv($fp, $header);
    $name = $name."_2";
    $sql = "select * from `modules`.`$name`";
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result))
    {
        fputcsv($fp, $row);
    }
    fclose($fp);
    header('Content-Encoding: UTF-8');
    header('Content-type: text/csv; charset=UTF-8');
    header("Content-disposition: attachment; filename=$filename");
    readfile($filename);
    unlink($filename);
    header("Location : ".$name."module.php");
}
?>