<?php

$name = $_POST["name"];
$name_error = "";

    if(empty($name)){
        $name_error = "Name is required";
    } else {
        if(!preg_match("/^a-zA-Z/*$",$name)){
            $name_error = "Only letters and White space allowed";
        }
    }
