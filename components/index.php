<?php

if ($_SESSION["loggedin"] ?? null) {
    require "views/index.view.php";
} else {
    header("location: /register");
    ob_end_flush();
}
