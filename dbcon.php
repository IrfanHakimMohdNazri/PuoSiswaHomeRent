<?php

$con = mysqli_connect("localhost","root","12345","blog");

if(!$con){
    die('Connection Failed'. mysqli_connect_error());
}

?>