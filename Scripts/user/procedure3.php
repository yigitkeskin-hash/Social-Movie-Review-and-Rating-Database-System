<?php
// procedure3.php - Yiğit Keskin
// Stored procedure: insert a new review with validation.
require_once 'db_connect.php';

$message = "";
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rev_id = (int)$_POST['rev_id'];
    $rating = (float)$_POST['rating'];
    $text   = $_POST['review_text'];
    $movid  = (int)$_POST['movid'];
    $userid = (int)$_POST['userid'];

    $stmt = $conn->prepare("CALL sp_add_review(?, ?, ?, ?, ?)");
    $stmt->bind_param("idsii", $rev_id, $rating, $text, $movid, $userid);
    if (@$stmt->execute()) {
        $success = true;
        $message = "Review inserted successfully (rev_id=$rev_id, movid=$movid, userid=$userid, rating=$rating).";
    } else {
        $success = false;
        $message = "Procedure rejected: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Procedure 3 - Add Review</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .box { border: 1px solid #888; padding: 10px; margin: 10px 0; }
        .out { padding: 10px; margin-top: 10px; }
        .ok { background: #dfd; }
        .err { background: #fdd; }
        input[type=text], input[type=number] { width: 280px; }
    </style>
</head>
<body>

<div class="box">
    <b>Stored Procedure 3 (by Yiğit Keskin):</b>
    Adds a new review. The procedure validates that the user and movie exist
    and that the rating is between 0 and 10. If any check fails it raises
    SIGNAL 45000 and the insert is rejected.
    <form method="post">
        <input type="number" name="rev_id" placeholder="rev_id (unique int)" required><br><br>
        <input type="number" step="0.1" min="0" max="10" name="rating" placeholder="rating (0-10)" required><br><br>
        <input type="text" name="review_text" placeholder="Review text" required><br><br>
        <input type="number" name="movid" placeholder="movid (1-10)" required><br><br>
        <input type="number" name="userid" placeholder="userid (1-7)" required><br><br>
        <button type="submit">Call Procedure</button>
    </form>
</div>

<?php if ($message): ?>
<div class="out <?= $success ? 'ok' : 'err' ?>">
    <p><?= htmlspecialchars($message) ?></p>
</div>
<?php endif; ?>

<p><a href="index.php">Go to homepage</a></p>

</body>
</html>
