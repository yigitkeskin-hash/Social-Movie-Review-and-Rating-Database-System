<?php
// trigger1.php - Çağan Aydınyüz
// Trigger that recalculates avg_rating after a review is inserted.
require_once 'db_connect.php';

$message = "";
$old_avg = null;
$new_avg = null;
$log_row = null;

if (isset($_POST['case'])) {
    $case = $_POST['case'];

    if ($case == "1") {
        // Case 1: insert a HIGH rating review for movie 1 (Inception)
        $movid = 1;
        $rating = 10.0;

        // Get next rev_id
        $res = $conn->query("SELECT COALESCE(MAX(rev_id),0)+1 AS nid FROM review");
        $row = $res->fetch_assoc();
        $new_rev = $row['nid'];

        // Get old avg
        $res2 = $conn->query("SELECT avg_rating FROM movie WHERE movid=$movid");
        $old_avg = $res2->fetch_assoc()['avg_rating'];

        $stmt = $conn->prepare("INSERT INTO review (rev_id, rating, review_text, movid, userid) VALUES (?, ?, ?, ?, ?)");
        $txt = "Test high-rating review (Trigger 1 demo).";
        $uid = 2;
        $stmt->bind_param("idsii", $new_rev, $rating, $txt, $movid, $uid);
        if ($stmt->execute()) {
            $res3 = $conn->query("SELECT avg_rating FROM movie WHERE movid=$movid");
            $new_avg = $res3->fetch_assoc()['avg_rating'];
            $message = "Case 1 executed: Inserted a high-rating (10.0) review for movie 'Inception'. The trigger recalculated avg_rating.";
            $log_q = $conn->query("SELECT * FROM rating_log ORDER BY log_id DESC LIMIT 1");
            $log_row = $log_q->fetch_assoc();
        } else {
            $message = "Insert failed: " . $stmt->error;
        }
    }
    elseif ($case == "2") {
        // Case 2: insert a LOW rating review for movie 5 (Joker)
        $movid = 5;
        $rating = 1.0;

        $res = $conn->query("SELECT COALESCE(MAX(rev_id),0)+1 AS nid FROM review");
        $new_rev = $res->fetch_assoc()['nid'];

        $res2 = $conn->query("SELECT avg_rating FROM movie WHERE movid=$movid");
        $old_avg = $res2->fetch_assoc()['avg_rating'];

        $stmt = $conn->prepare("INSERT INTO review (rev_id, rating, review_text, movid, userid) VALUES (?, ?, ?, ?, ?)");
        $txt = "Test low-rating review (Trigger 1 demo).";
        $uid = 4;
        $stmt->bind_param("idsii", $new_rev, $rating, $txt, $movid, $uid);
        if ($stmt->execute()) {
            $res3 = $conn->query("SELECT avg_rating FROM movie WHERE movid=$movid");
            $new_avg = $res3->fetch_assoc()['avg_rating'];
            $message = "Case 2 executed: Inserted a low-rating (1.0) review for movie 'Joker'. The trigger recalculated avg_rating.";
            $log_q = $conn->query("SELECT * FROM rating_log ORDER BY log_id DESC LIMIT 1");
            $log_row = $log_q->fetch_assoc();
        } else {
            $message = "Insert failed: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Trigger 1 - Update avg_rating</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .box { border: 1px solid #888; padding: 10px; margin: 10px 0; }
        .out { background: #eef; padding: 10px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="box">
    <b>Trigger 1 (by Çağan Aydınyüz):</b>
    After a new review is inserted, the movie's avg_rating is automatically
    recalculated using AVG(rating) over all reviews of that movie, and the
    change (old vs. new) is logged in the rating_log table.
    <form method="post">
        <button type="submit" name="case" value="1">Case 1: Insert HIGH rating (10.0) for Inception</button>
        <button type="submit" name="case" value="2">Case 2: Insert LOW rating (1.0) for Joker</button>
    </form>
</div>

<?php if ($message): ?>
<div class="out">
    <p><?= htmlspecialchars($message) ?></p>
    <?php if ($old_avg !== null && $new_avg !== null): ?>
        <p>Old avg_rating: <b><?= htmlspecialchars($old_avg) ?></b></p>
        <p>New avg_rating: <b><?= htmlspecialchars($new_avg) ?></b></p>
    <?php endif; ?>
    <?php if ($log_row): ?>
        <p>Last rating_log entry: log_id=<?= $log_row['log_id'] ?>, movid=<?= $log_row['movid'] ?>,
           old_avg=<?= $log_row['old_avg'] ?>, new_avg=<?= $log_row['new_avg'] ?>,
           time=<?= $log_row['log_time'] ?></p>
    <?php endif; ?>
</div>
<?php endif; ?>

<p><a href="index.php">Go to homepage</a></p>

</body>
</html>
