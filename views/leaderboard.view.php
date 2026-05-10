<?php $title = "Leader Board";
include "compo/header.php" ?>
<h1>Leader Board</h1>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <h4>Winner: <?= $contestantWinner ?></h4>
            <table class="table table-striped table-hover col-md-6">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < sizeof($contestants); $i++): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= $contestants[$i]["name"] ?></td>
                            <td><?= $contestants[$i]["points"] ?></td>
                        </tr>
                    <?php endfor ?>
                </tbody>
            </table>
        </div>
        <div class="col-md-6">
            <h4>Winner: <?= $teamWinner ?></h4>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Team Name</th>
                        <th>Team Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < sizeof($teams); $i++): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= $teams[$i]["team_name"] ?></td>
                            <td><?= $teams[$i]["team_points"] ?></td>
                        </tr>
                    <?php endfor ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "compo/footer.php" ?>