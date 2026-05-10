<?php $title = "Config Evenets";
require "compo/header.php" ?>
<h1>Welcome To Config</h1>
<div class="container-fluid">
    <div class="row">
        <?php foreach ($events as $event) : ?>
            <a class="col-12 border  my-2 text-center" href="/viewevent?id=<?= $event["id"] ?>">
                <h5><?= $event["event_name"] ?></h5>
                <h5><?= $event["event_points"] ?></h5>
                <h5><?= ($event["type_id"] == 1) ? "Individual" : "Teams" ?></h5>
            </a>
        <?php endforeach ?>
    </div>
</div>
<?php require "compo/footer.php" ?>