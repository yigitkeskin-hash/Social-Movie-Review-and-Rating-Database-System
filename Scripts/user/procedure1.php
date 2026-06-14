<?php
// procedure1.php - Çağan Aydınyüz
// Stored procedure: returns movies in a given user's watchlists.
require_once 'db_connect.php';

$results = null;
$message = "";

if (isset($_POST['userid']) && $_POST['userid'] !== "") {
    $userid = (int)$_POST['userid'];
    $res = $conn->query("CALL sp_get_user_watchlist_movies($userid)");
    if ($res) {
        $results = [];
        while ($row = $res->fetch_assoc()) {
            $results[] = $row;
        }
        if (count($results) === 0) {
            $message = "No movies found for user id $userid.";
        }
    } else {
        $message = "Procedure call failed: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Procedure 1 - User Watchlist Movies</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .box { border: 1px solid #888; padding: 10px; margin: 10px 0; }
        table { border-collapse: collapse; margin-top: 10px; }
        td, th { border: 1px solid #888; padding: 6px 10px; }
    </style>
</head>
<body>

<div class="box">
    <b>Stored Procedure 1 (by Çağan Aydınyüz):</b>
    Given a userid, returns the watchlist movies that user has saved
    (joined through watchlist and contains tables).
    <form method="post">
        <input type="number" name="userid" placeholder="Enter userid (e.g. 1)" required>
        <button type="submit">Call Procedure</button>
    </form>
</div>

<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<?php if ($results && count($results) > 0): ?>
<table>
    <tr>
        <th>Watchlist</th><th>Title</th><th>Year</th><th>Avg Rating</th><th>Since</th>
    </tr>
    <?php foreach ($results as $r): ?>
    <tr>
        <td><?= htmlspecialchars($r['wl_name']) ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= htmlspecialchars($r['release_year']) ?></td>
        <td><?= htmlspecialchars($r['avg_rating']) ?></td>
        <td><?= htmlspecialchars($r['since']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<p><a href="index.php">Go to homepage</a></p>

</body>
</html>
