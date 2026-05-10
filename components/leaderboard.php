<?php

$db = new Database();
$contestantWinner =  ($db->query("select * from contestants where points >= 90;")->num_rows == 0) ? "No Winners" : $db->query("select * from contestants where points >= 90;")->fetch_assoc()["name"];
$teamWinner =  ($db->query("select * from teams where team_points >= 90;")->num_rows == 0) ? "No Winners" : $db->query("select * from teams where team_points >= 90;")->fetch_assoc()["team_name"];
$contestants = $db->query("select * from contestants order by points desc")->fetch_all(MYSQLI_ASSOC);
$teams = $db->query("select * from teams order by  team_points desc")->fetch_all(MYSQLI_ASSOC);
include "views/leaderboard.view.php";
