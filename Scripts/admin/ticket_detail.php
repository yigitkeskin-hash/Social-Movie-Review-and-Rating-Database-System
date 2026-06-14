<?php
// ticket_detail.php - Admin-side ticket detail view
require_once 'mongo_connect.php';

$ticket_id = $_GET['id'] ?? '';
$message = "";

if ($ticket_id === "") {
    die("No ticket id provided. <a href='index.php'>Back</a>");
}

try {
    $oid = new MongoDB\BSON\ObjectId($ticket_id);
} catch (Exception $e) {
    die("Invalid ticket id. <a href='index.php'>Back</a>");
}

// Handle POST: deactivate ticket
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deactivate'])) {
    try {
        $bulk = new MongoDB\Driver\BulkWrite();
        $bulk->update(
            ['_id' => $oid],
            ['$set' => ['status' => false]]
        );
        $mongo_manager->executeBulkWrite($mongo_namespace, $bulk);
        // After deactivation, redirect to admin homepage (ticket no longer visible)
        header("Location: index.php");
        exit;
    } catch (Exception $e) {
        $message = "Failed to deactivate ticket: " . $e->getMessage();
    }
}

// Handle POST: add admin comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    $text = trim($_POST['comment_text'] ?? '');
    if ($text !== "") {
        try {
            $bulk = new MongoDB\Driver\BulkWrite();
            $bulk->update(
                ['_id' => $oid],
                ['$push' => ['comments' => [
                    'username'   => 'admin',
                    'comment'    => $text,
                    'created_at' => date('Y-m-d H:i:s')
                ]]]
            );
            $mongo_manager->executeBulkWrite($mongo_namespace, $bulk);
            $message = "Admin comment added.";
        } catch (Exception $e) {
            $message = "Failed to add comment: " . $e->getMessage();
        }
    } else {
        $message = "Comment cannot be empty.";
    }
}

// Fetch the ticket
$query = new MongoDB\Driver\Query(['_id' => $oid]);
$cur = $mongo_manager->executeQuery($mongo_namespace, $query);
$tickets = iterator_to_array($cur);
if (count($tickets) === 0) {
    die("Ticket not found. <a href='index.php'>Back</a>");
}
$t = $tickets[0];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Ticket Details</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .comments-box { border: 1px solid #888; padding: 10px; margin-top: 15px; }
        .comment { border: 1px solid #aaa; padding: 8px; margin: 8px 0; }
        textarea { width: 320px; }
        .deactivate { margin-bottom: 15px; }
    </style>
</head>
<body>

<form method="post" class="deactivate">
    <button type="submit" name="deactivate" value="1">Deactivate Ticket</button>
</form>

<h2>Ticket Details</h2>

<p><b>Username:</b> <?= htmlspecialchars($t->username) ?></p>
<p><b>Body:</b> <?= htmlspecialchars($t->body) ?></p>
<p><b>Status:</b> <?= $t->status ? "Active" : "Inactive" ?></p>
<p><b>Created At:</b> <?= htmlspecialchars($t->created_at) ?></p>

<div class="comments-box">
    <h3>Comments:</h3>
    <?php
    $comments = isset($t->comments) ? (array)$t->comments : [];
    if (count($comments) === 0):
    ?>
        <p><i>No comments yet.</i></p>
    <?php else: ?>
        <?php foreach ($comments as $c): ?>
            <?php $c = (array)$c; ?>
            <div class="comment">
                <p><b>Created At:</b> <?= htmlspecialchars($c['created_at'] ?? '') ?></p>
                <p><b>Username:</b> <?= htmlspecialchars($c['username'] ?? '') ?></p>
                <p><b>Comment:</b> <?= htmlspecialchars($c['comment'] ?? '') ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php if ($message): ?>
    <p><b><?= htmlspecialchars($message) ?></b></p>
<?php endif; ?>

<form method="post">
    <textarea name="comment_text" rows="3" placeholder="Add a comment" required></textarea><br>
    <button type="submit" name="add_comment" value="1">Add Comment</button>
</form>

<p><a href="index.php">Back to Tickets</a></p>

</body>
</html>
