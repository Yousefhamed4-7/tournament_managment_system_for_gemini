<?php
require "views/joinevent.view.php";

$userid = (array_key_exists("user_id", $_SESSION)) ? $_SESSION["user_id"] : null;
$teamid = (array_key_exists("team_id", $_SESSION)) ? $_SESSION["team_id"] : null;
$eventid = $_POST["eventid"] ??  null;
$db = new Database();

if ($userid) {
    if ($db->query("select * from entries where contestant_id = $userid and event_id = $eventid")->num_rows > 0) {
        $_SESSION["error"] = ["type" => "warning", "message" => "You Are Already In This Event"];
        header("location: /");
        ob_end_flush();
    } else {
        $db->query("insert into entries (contestant_id,event_id) values($userid,$eventid)");
        $_SESSION["error"] = ["type" => "info", "message" => "Succesfully Joined Event"];
        header("location: /");
        ob_end_flush();
    }
}
if ($teamid) {
    if ($db->query("select * from entries where team_id = $teamid and event_id = $eventid")->num_rows > 0) {
        $_SESSION["error"] = ["type" => "warning", "message" => "You Are Already In This Event"];
        header("location: /");
        ob_end_flush();
    } else {
        $db->query("insert into entries (team_id,event_id) values($teamid,$eventid)");
        $_SESSION["error"] = ["type" => "info", "message" => "Succesfully Joined Event"];
        header("location: /");
        ob_end_flush();
    }
}
