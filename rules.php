<?php

$type = $_SESSION["type"];

if($type == "MOD")
{
    $color = "lime";
}
elseif($type == "DEV")
{
    $color = "magenta";
}
elseif($type == "USER")
{
    $color = "blue";
}
else
{
    $color = "gray";
}

?>