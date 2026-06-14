<?php
// trigger3.php - Yiğit Keskin
// Trigger that on DELETE of a review, writes an audit row and recalculates avg_rating.
require_once 'db_connect.php';

$message = "";
$audit_row = null;
$movie_after = null;

if (isset($_POST['case'])) {
    $case = $_POST['case'];

    if ($case == "1") {
        // Case 1: Delete the most recent review of a movie that has multiple reviews
        $res = $conn->query("
            SELECT R.rev_id, R.movid, R.rating, M.title
            FROM review R
            JOIN movie M ON R.movid = M.movid
            WHERE R.movid IN (SELECT movid FROM review GROUP BY movid HAVING COUNT(*) > 1)
            ORDER BY R.rev_id DESC LIMIT 1
        ");
        if ($r = $res->fetch_assoc()) {
            $rev_id = $r['rev_id'];
            $movid  = $r['movid'];
            $title  = $r['title'];

            $stmt = $conn->prepare("DELETE FROM review WHERE rev_id = ?");
            $stmt->bind_param("i", $rev_id);
            if ($stmt->execute()) {
                $message = "Case 1: Deleted review rev_id=$rev_id of movie '$title'. Trigger recalculated avg_rating and recorded audit.";
                $aq = $conn->query("SELECT * FROM review_audit ORDER BY audit_id DESC LIMIT 1");
                $audit_row = $aq->fetch_assoc();
                $mq = $conn->query("SELECT title, avg_rating FROM movie WHERE movid=$movid");
                $movie_after = $mq->fetch_assoc();
            } else {
                $message = "Delete failed: " . $stmt->error;
            }
        } else {
            $message = "No suitable review found to delete (need a movie with >1 review).";
        }
    }
    elseif ($case == "2") {
        // Case 2: Delete the ONLY review of a movie -> avg becomes 0.0
        $res = $conn->query("
            SELECT R.rev_id, R.movid, M.title
            FROM review R
            JOIN movie M ON R.movid = M.movid
            WHERE R.movid IN (SELECT movid FROM review GROUP BY movid HAVING COUNT(*) = 1)
            LIMIT 1
        ");
        if ($r = $res->fetch_assoc()) {
            $rev_id = $r['rev_id'];
            $movid  = $r['movid'];
            $title  = $r['title'];

            $stmt = $conn->prepare("DELETE FROM review WHERE rev_id = ?");
            $stmt->bind_param("i", $rev_id);
            if ($stmt->execute()) {
                $message = "Case 2: Deleted the only review of movie '$title'. Trigger set avg_rating to 0.0 and recorded audit.";
                $aq = $conn->query("SELECT * FROM review_audit ORDER BY audit_id DESC LIMIT 1");
                $audit_row = $aq->fetch_assoc();
                $mq = $conn->query("SELECT title, avg_rating FROM movie WHERE movid=$movid");
                $movie_after = $mq->fetch_assoc();
            } else {
                $message = "Delete failed: " . $stmt->error;
            }
        } else {
            $message = "No movie with exactly one review available right now. Try Case 1 first or insert a single review.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Trigger 3 - Review Delete Audit</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .box { border: 1px solid #888; padding: 10px; margin: 10px 0; }
        .out { background: #eef; padding: 10px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="box">
    <b>Trigger 3 (by Yiğit Keskin):</b>
    After a review is deleted, this AFTER DELETE trigger writes an audit
    record into review_audit (storing the old rating and timestamp) and
    recalculates the movie's avg_rating. If the deleted review was the
    movie's only review, the avg_rating is set to 0.0.
    <form method="post">
        <button type="submit" name="case" value="1">Case 1: Delete a review from a movie with multiple reviews</button>
        <button type="submit" name="case" value="2">Case 2: Delete the only review of a movie (avg becomes 0.0)</button>
    </form>
</div>

<?php if ($message): ?>
<div class="out">
    <p><?= htmlspecialchars($message) ?></p>
    <?php if ($audit_row): ?>
        <p>Audit record: audit_id=<?= $audit_row['audit_id'] ?>,
           rev_id=<?= $audit_row['rev_id'] ?>,
           movid=<?= $audit_row['movid'] ?>,
           action=<?= $audit_row['action_type'] ?>,
           note="<?= htmlspecialchars($audit_row['note']) ?>",
           time=<?= $audit_row['action_time'] ?></p>
    <?php endif; ?>
    <?php if ($movie_after): ?>
        <p>Movie after deletion: '<?= htmlspecialchars($movie_after['title']) ?>'
           new avg_rating = <b><?= $movie_after['avg_rating'] ?></b></p>
    <?php endif; ?>
</div>
<?php endif; ?>

<p><a href="index.php">Go to homepage</a></p>

</body>
</html>
