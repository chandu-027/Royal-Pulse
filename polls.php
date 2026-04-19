<?php
$message = "";

if (isset($_GET["success"]) && $_GET["success"] == "1") {
    $message = "Your vote was submitted successfully!";
}

$pollOptions = [
    "Virat Kohli",
    "Rajat Patidar",
    "Glenn Maxwell",
    "Cameron Green"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fan Polls - Royal Pulse</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="main-header">
    <div class="container">
        <div class="logo">
            <h1>Royal Pulse</h1>
            <p>RCB Fan Hub</p>
        </div>

        <nav class="navbar">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="schedule.php">Match Schedule</a></li>
                <li><a href="players.php">Player Stats</a></li>
                <li><a href="polls.php" class="active">Fan Polls</a></li>
                <li><a href="live.php">Live Score</a></li>
                <li><a href="gallery.php">Gallery</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="features">
    <div class="container">
        <h3>RCB Fan Poll</h3>

        <div class="feature-card" style="max-width: 600px; margin: 0 auto;">
            <h4>Who will be the next match hero?</h4>
            <p style="margin-bottom: 15px;">Vote for your favorite RCB player.</p>

            <?php if ($message != "") { ?>
                <p style="background: #d4af37; color: #111; padding: 10px; border-radius: 6px; margin-bottom: 15px;">
                    <?php echo $message; ?>
                </p>
            <?php } ?>

            <form action="submit_vote.php" method="POST">
                <?php foreach ($pollOptions as $option) { ?>
                    <div style="margin-bottom: 12px;">
                        <label>
                            <input type="radio" name="player" value="<?php echo $option; ?>" required>
                            <?php echo $option; ?>
                        </label>
                    </div>
                <?php } ?>

                <button type="submit" class="btn" style="border: none; cursor: pointer;">Submit Vote</button>
            </form>
        </div>
    </div>
</section>

<footer class="main-footer">
    <div class="container">
        <p>© 2026 Royal Pulse - RCB Fan Hub</p>
    </div>
</footer>

</body>
</html>