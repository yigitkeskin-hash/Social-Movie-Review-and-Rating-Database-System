<?php
// procedure2.php - Mikail Çakmak
// Stored procedure: movies of a given genre with avg_rating >= threshold.
require_once 'db_connect.php';

$results = null;
$message = "";

if (isset($_POST['genre']) && $_POST['genre'] !== "" && isset($_POST['min_rating'])) {
    $genre = $conn->real_escape_string($_POST['genre']);
    $min   = (float)$_POST['min_rating'];

    $stmt = $conn->prepare("CALL sp_movies_by_genre_rating(?, ?)");
    $stmt->bind_param("sd", $genre, $min);
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        $results = [];
        while ($row = $res->fetch_assoc()) {
            $results[] = $row;
        }
        if (count($results) === 0) {
            $message = "No movies match the given genre and rating threshold.";
        }
    } else {
        $message = "Procedure call failed: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Procedure 2 - Movies by Genre and Rating</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .box { border: 1px solid #888; padding: 10px; margin: 10px 0; }
        table { border-collapse: collapse; margin-top: 10px; }
        td, th { border: 1px solid #888; padding: 6px 10px; }
    </style>
</head>
<body>

<div class="box">
    <b>Stored Procedure 2 (by Mikail Çakmak):</b>
    Given a genre name and a minimum rating, returns all movies of the
    given genre with avg_rating greater than or equal to the threshold.
    <form method="post">
        <input type="text" name="genre" placeholder="Genre (e.g. Sci-Fi)" required><br><br>
        <input type="number" step="0.1" min="0" max="10" name="min_rating" placeholder="Min rating (0-10)" required><br><br>
        <button type="submit">Call Procedure</button>
    </form>
</div>

<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<?php if ($results && count($results) > 0): ?>
<table>
    <tr>
        <th>movid</th><th>Title</th><th>Year</th><th>Avg Rating</th>
    </tr>
    <?php foreach ($results as $r): ?>
    <tr>
        <td><?= htmlspecialchars($r['movid']) ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= htmlspecialchars($r['release_year']) ?></td>
        <td><?= htmlspecialchars($r['avg_rating']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<p><a href="index.php">Go to homepage</a></p>

</body>
</html>
