<?php
// index.php - User homepage
?>
<!DOCTYPE html>
<html>
<head>
    <title>CS306 Phase 4 - Group 56 - User Home</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .section { border: 1px solid #888; padding: 10px; margin-bottom: 20px; }
        .item { border: 1px solid #aaa; padding: 8px; margin: 8px 0; }
        h2 { margin-top: 0; }
    </style>
</head>
<body>

<h1>CS306 Project Phase 4 - Group 56</h1>
<h3>Social Movie Review and Rating Database System</h3>

<div class="section">
    <h2>Triggers:</h2>

    <div class="item">
        <b>Trigger 1 (by Çağan Aydınyüz):</b>
        After a new review is inserted, the movie's avg_rating is automatically
        recalculated and the change is logged in the rating_log table.<br>
        <a href="trigger1.php">Go to the trigger's page</a>
    </div>

    <div class="item">
        <b>Trigger 2 (by Mikail Çakmak):</b>
        Before a comment is inserted, validates that the referenced review exists.
        If the review does not exist, the insertion is rejected with an error message.<br>
        <a href="trigger2.php">Go to the trigger's page</a>
    </div>

    <div class="item">
        <b>Trigger 3 (by Yiğit Keskin):</b>
        After a review is deleted, the deletion is recorded in review_audit
        and the movie's avg_rating is recalculated automatically.<br>
        <a href="trigger3.php">Go to the trigger's page</a>
    </div>
</div>

<div class="section">
    <h2>Stored Procedures:</h2>

    <div class="item">
        <b>Stored Procedure 1 (by Çağan Aydınyüz):</b>
        Given a userid, returns all movies that exist in that user's watchlists.<br>
        <a href="procedure1.php">Go to the procedure's page</a>
    </div>

    <div class="item">
        <b>Stored Procedure 2 (by Mikail Çakmak):</b>
        Given a genre name and a minimum rating, returns all movies of that genre
        with avg_rating greater than or equal to the given threshold.<br>
        <a href="procedure2.php">Go to the procedure's page</a>
    </div>

    <div class="item">
        <b>Stored Procedure 3 (by Yiğit Keskin):</b>
        Adds a new review with validation: checks that the user and movie exist
        and that the rating is in the valid range [0,10].<br>
        <a href="procedure3.php">Go to the procedure's page</a>
    </div>
</div>

<p><a href="tickets.php"><b>Support Page</b></a></p>

</body>
</html>
