<?php $title = $event["event_name"];
require "compo/header.php"; ?>
<h1>Event Participants</h1>
<table class="table table-striped">
    <thead>
        <tr>
            <?php if ($event["type_id"] == "2"): ?>
                <th>#</th>
                <th>Team Name</th>
                <th>Points</th>
                <th>Assign Points</th>
                <th>Kick</th>
            <?php else : ?>
                <th>#</th>
                <th>Contestant Name</th>
                <th>Points</th>
                <th>Assign Points</th>
                <th>Kick</th>
            <?php endif ?>

        </tr>
    </thead>
    <tbody>
        <?php for ($i = 0; $i < sizeof($participant); $i++): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <?php if ($event["type_id"] == "2"): ?>
                    <td><?= $participant[$i]["team_name"] ?></td>
                    <td><?= $participant[$i]["team_points"] ?></td>
                <?php else : ?>
                    <td><?= $participant[$i]["name"] ?></td>
                    <td><?= $participant[$i]["points"] ?></td>
                <?php endif ?>
                <td>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Assign Points
                    </button>
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel"><?= ($event["type_id"] == 2) ? $participant[$i]["team_name"] : $participant[$i]["name"] ?></h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="post">
                                    <div class="modal-body">
                                        <span>Current Points: <?= ($event["type_id"] == 2) ? $participant[$i]["team_points"] : $participant[$i]["points"]  ?></span>
                                        <input type="number" required min="0" max="<?= $event["event_points"] ?>" class="form-control" name="points" id="points">
                                        <input type="hidden" name="action" value="assign">
                                        <input type="hidden" name="type" value="<?= ($event["type_id"] == 2) ? "teams" : "individual" ?>">
                                        <input type="hidden" name="id" value="<?= ($event["type_id"] == 2) ? $participant[$i]["team_id"] : $participant[$i]["contestant_id"] ?>">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" value="Save changes">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <form method="post">
                        <input type="submit" value="Kick" class="btn btn-danger">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= ($event["type_id"] == 2) ? $participant[$i]["team_id"] : $participant[$i]["contestant_id"] ?>">
                        <input type="hidden" name="type" value="<?= ($event["type_id"] == 2) ? "teams" : "individual" ?>">
                    </form>
                </td>
            </tr>
        <?php endfor ?>
    </tbody>
</table>
<?php require "compo/footer.php" ?>