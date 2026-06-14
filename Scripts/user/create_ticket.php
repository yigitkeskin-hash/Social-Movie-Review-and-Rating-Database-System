<?php
// create_ticket.php - User-side ticket creation page
require_once 'mongo_connect.php';

$confirmation = "";
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $body     = trim($_POST['body'] ?? '');

    if ($username === "" || $body === "") {
        $success = false;
        $confirmation = "Please fill in both username and body fields.";
    } else {
        try {
            $bulk = new MongoDB\Driver\BulkWrite();
            $doc = [
                'username'   => $username,
                'body'       => $body,
                'status'     => true,
                'created_at' => date('Y-m-d H:i:s'),
                'comments'   => []
            ];
            $bulk->insert($doc);
            $mongo_manager->executeBulkWrite($mongo_namespace, $bulk);
            $success = true;
            $confirmation = "Ticket successfully created for username '" . htmlspecialchars($username) . "'.";
        } catch (Exception $e) {
            $success = false;
            $confirmation = "Failed to create ticket: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create a Ticket</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .out { padding: 10px; margin-top: 10px; }
        .ok { background: #dfd; }
        .err { background: #fdd; }
        input[type=text], textarea { width: 320px; }
    </style>
</head>
<body>

<a href="tickets.php">View Tickets</a><br>
<a href="index.php">Home</a>

<h2>Create a Ticket</h2>

<form method="post">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <textarea name="body" rows="4" placeholder="Body of the ticket message" required></textarea><br><br>
    <button type="submit">Create Ticket</button>
</form>

<?php if ($confirmation): ?>
<div class="out <?= $success ? 'ok' : 'err' ?>">
    <p><?= htmlspecialchars($confirmation) ?></p>
    <p>
        <a href="create_ticket.php">Create another ticket</a> |
        <a href="tickets.php">Back to ticket list</a>
    </p>
</div>
<?php endif; ?>

</body>
</html>
