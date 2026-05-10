<?php $title = "Home Page";
require "compo/header.php";
require "compo/event.php";
$db = new Database();
?>
<h1>Welcome To Home Page</h1>
<div class="container text-center mt-5">
  <?php
  if (array_key_exists("user_id", $_SESSION) and $db->contestantwinner()) {
    echo "<h2>Tournament Ended And The Winner Is Contestant: <strong>" . $db->query("select name from contestants where points= (select max(points) from contestants) limit 1;")->fetch_assoc()["name"] . "</strong></h2>";
  } elseif (array_key_exists("team_id", $_SESSION) and $db->teamwinner()) {
    echo "<h2>Tournament Ended And The Winner Is Team: <strong>" . $db->query("select team_name from teams where team_points = (select max(team_points) from teams) limit 1;")->fetch_assoc()["team_name"] . "</strong></h2>";
  }
  ?>
  <div class="row gap-5">
    <?php $events = $db->get_events();
    foreach ($events as $event) : ?>
      <?php makecard($event); ?>
    <?php endforeach ?>
  </div>
</div>
<?php require "compo/footer.php" ?>