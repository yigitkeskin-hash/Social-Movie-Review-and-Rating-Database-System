<?php
// tickets.php - User-side ticket list page
require_once 'mongo_connect.php';

// Build dropdown of distinct usernames that have at least one ACTIVE ticket
$active_users = [];
try {
    $query = new MongoDB\Driver\Query(['status' => true]);
    $cursor = $mongo_manager->executeQuery($mongo_namespace, $query);
    foreach ($cursor as $doc) {
        if (isset($doc->username) && !in_array($doc->username, $active_users)) {
            $active_users[] = $doc->username;
        }
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>MongoDB error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// If user selected a username, fetch their active tickets
$user_tickets = [];
$selected_user = isset($_GET['username']) ? $_GET['username'] : "";

if ($selected_user !== "") {
    try {
        $q = new MongoDB\Driver\Query(
            ['status' => true, 'username' => $selected_user],
            ['sort' => ['created_at' => -1]]
        );
        $cur = $mongo_manager->executeQuery($mongo_namespace, $q);
        foreach ($cur as $doc) {
            $user_tickets[] = $doc;
        }
    } catch (Exception $e) {
        echo "<p style='color:red;'>MongoDB error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Support Tickets - User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .ticket { border: 1px solid #888; padding: 10px; margin: 10px 0; }
        .results-box { border: 1px solid #888; padding: 10px; margin-top: 20px; }
    </style>
</head>
<body>

<h2>Support Tickets</h2>

<form method="get">
    <select name="username">
        <option value=""></option>
        <?php foreach ($active_users as $u): ?>
            <option value="<?= htmlspecialchars($u) ?>" <?= $u === $selected_user ? "selected" : "" ?>>
                <?= htmlspecialchars($u) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Select</button>
</form>

<a href="create_ticket.php">Create a Ticket</a>
<br><br>
<a href="index.php">Home</a>

<div class="results-box">
    <h3>Results:</h3>
    <?php if ($selected_user === ""): ?>
        <p><i>Select a username to view tickets.</i></p>
    <?php elseif (count($user_tickets) === 0): ?>
        <p><i>No active tickets for <?= htmlspecialchars($selected_user) ?>.</i></p>
    <?php else: ?>
        <?php foreach ($user_tickets as $t): ?>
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
