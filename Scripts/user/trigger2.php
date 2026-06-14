<?php
// trigger2.php - Mikail Çakmak
// Trigger that validates a comment before insertion: rejects if review does not exist.
require_once 'db_connect.php';

$message = "";
$success = null;

if (isset($_POST['case'])) {
    $case = $_POST['case'];

    // Get next cid
    $res = $conn->query("SELECT COALESCE(MAX(cid),0)+1 AS nid FROM comment");
    $new_cid = $res->fetch_assoc()['nid'];

    if ($case == "1") {
        // Case 1: VALID - rev_id 1 exists
        $rev_id = 1;
        $userid = 5;
        $txt = "Test comment for existing review (Trigger 2 demo).";

        $stmt = $conn->prepare("INSERT INTO comment (cid, comment_date, comment_time, comment_text, rev_id, userid) VALUES (?, CURDATE(), CURTIME(), ?, ?, ?)");
        $stmt->bind_param("isii", $new_cid, $txt, $rev_id, $userid);
        if ($stmt->execute()) {
            $success = true;
            $message = "Case 1 succeeded: Comment was inserted on existing review (rev_id=1). The trigger validated the reference and accepted the row.";
        } else {
            $success = false;
            $message = "Case 1 failed unexpectedly: " . $stmt->error;
        }
    }
    elseif ($case == "2") {
        // Case 2: INVALID - rev_id 9999 does NOT exist
        $rev_id = 9999;
        $userid = 5;
        $txt = "Test comment for non-existing review (Trigger 2 demo).";

        $stmt = $conn->prepare("INSERT INTO comment (cid, comment_date, comment_time, comment_text, rev_id, userid) VALUES (?, CURDATE(), CURTIME(), ?, ?, ?)");
        $stmt->bind_param("isii", $new_cid, $txt, $rev_id, $userid);
        if (@$stmt->execute()) {
            $success = true;
            $message = "Case 2 unexpectedly succeeded.";
        } else {
            $success = false;
            $message = "Case 2 correctly REJECTED by trigger: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Trigger 2 - Validate Comment</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .box { border: 1px solid #888; padding: 10px; margin: 10px 0; }
        .out { padding: 10px; margin-top: 10px; }
        .ok { background: #dfd; }
        .err { background: #fdd; }
    </style>
</head>
<body>

<div class="box">
    <b>Trigger 2 (by Mikail Çakmak):</b>
    Before a comment is inserted, this BEFORE INSERT trigger checks whether
    the referenced rev_id exists in the review table. If the review does not
    exist, the trigger raises a SIGNAL 45000 error and the insertion is rejected.
    <form method="post">
        <button type="submit" name="case" value="1">Case 1: Insert comment on EXISTING review (rev_id = 1)</button>
        <button type="submit" name="case" value="2">Case 2: Insert comment on NON-EXISTING review (rev_id = 9999)</button>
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
