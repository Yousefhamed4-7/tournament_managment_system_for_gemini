<?php function makecard($event)
{ ?>
    <div class="card col-md-3">
        <img src="..." class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title"><?= $event['event_name'] ?></h5>
            <div class="cardfooter"><?= $event["event_points"] ?></div>
            <?php if ($event["type_id"] == 2) : ?>
                <h6>Event Type: Teams</h6>
            <?php else : ?>
                <h6>Event Type: Individuals</h6>
            <?php endif ?>
            <form action="/joinevent" method="post">
                <?php $db = new Database(); ?>
                <?php if (($event["type_id"] == 2) ? $db->teamwinner() : $db->contestantwinner()) : ?>
                    <input disabled type="submit" class="btn btn-primary" value="Join Event">
                <?php elseif (array_key_exists("team_id", $_SESSION) and $event["type_id"] == 2): ?>
                    <input type="submit" class="btn btn-primary" value="Join Event">
                <?php elseif (array_key_exists("user_id", $_SESSION) and $event["type_id"] == 1) : ?>
                    <input type="submit" class="btn btn-primary" value="Join Event">
                <?php else: ?>
                    <input disabled type="submit" class="btn btn-primary" value="Join Event">
                <?php endif ?>
                <input type="hidden" name="eventid" value="<?= $event["id"] ?>">
            </form>
        </div>
    </div>
<?php } ?>