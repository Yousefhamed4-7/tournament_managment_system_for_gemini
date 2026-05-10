<?php

function Isempty($redirct, ...$lst)
{
    foreach ($lst as $item) {
        if (empty(trim($item))) {
            $error = ["type" => "warning", "message" => "Please Dont Leave Blank Data."];
            $_SESSION["error"] = $error;
            header("location: $redirct");
            ob_end_flush();
            die();
        }
    }
}
