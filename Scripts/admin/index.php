<?php
// index.php - Admin homepage: list ALL active tickets from ALL users
require_once 'mongo_connect.php';

$tickets = [];
try {
    $q = new MongoDB\Driver\Query(
        ['status' => true],
        ['sort' => ['created_at' => -1]]
    );
    $cur = $mongo_manager->executeQuery($mongo_namespace, $q);
    foreach ($cur as $doc) {
        $tickets[] = $doc;
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>MongoDB error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - All Tickets</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .ticket { border: 1px solid #888; padding: 10px; margin: 10px 0; }
        .results-box { border: 1px solid #888; padding: 10px; margin-top: 15px; }
    </style>
</head>
<body>

<h2>Admin - Active Tickets</h2>

<div class="results-box">
    <h3>Results:</h3>
    <?php if (count($tickets) === 0): ?>
        <p><i>No active tickets in the system.</i></p>
    <?php else: ?>
        <?php foreach ($tickets as $t): ?>
            <div class="ticket">
                <p><b>Status:</b> <?= $t->status ? "Active" : "Inactive" ?></p>
                <p><b>Body:</b> <?= htmlspecialchars($t->body) ?></p>
                <p><b>Created At:</b> <?= htmlspecialchars($t->created_at) ?></p>
                <p><b>Username:</b> <?= htmlspecialchars($t->username) ?></p>
                <a href="ticket_detail.php?id=<?= (string)$t->_id ?>">View Details</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
