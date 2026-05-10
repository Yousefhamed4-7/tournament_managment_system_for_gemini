<?php

if (! array_key_exists("admin_id", $_SESSION)) {
    header("location: /register");
    ob_end_flush();
}
$db = new Database();
$events = $db->query("select * from events")->fetch_all(MYSQLI_ASSOC);
require "views/configevents.view.php";
