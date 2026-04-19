<?php
$players = [
    [
        "name" => "Virat Kohli",
        "role" => "Batsman",
        "runs" => 7412,
        "matches" => 252
    ],
    [
        "name" => "Faf du Plessis",
        "role" => "Batsman",
        "runs" => 4571,
        "matches" => 145
    ],
    [
        "name" => "Glenn Maxwell",
        "role" => "All-Rounder",
        "runs" => 2771,
        "matches" => 134
    ],
    [
        "name" => "Cameron Green",
        "role" => "All-Rounder",
        "runs" => 890,
        "matches" => 42
    ],
    [
        "name" => "Rajat Patidar",
        "role" => "Batsman",
        "runs" => 799,
        "matches" => 27
    ],
    [
        "name" => "Dinesh Karthik",
        "role" => "Wicket Keeper",
        "runs" => 4516,
        "matches" => 242
    ],
    [
        "name" => "Mahipal Lomror",
        "role" => "All-Rounder",
        "runs" => 527,
        "matches" => 30
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Stats - Royal Pulse</title>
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
                <li><a href="players.php" class="active">Player Stats</a></li>
                <li><a href="polls.php">Fan Polls</a></li>
                <li><a href="live.php">Live Score</a></li>
                <li><a href="gallery.php">Gallery</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="features">
    <div class="container">
        <h3>RCB Player Stats</h3>

        <div class="feature-boxes">
            <?php foreach ($players as $player) { ?>
                <div class="feature-card">
                    <h4><?php echo $player["name"]; ?></h4>
                    <p><strong>Role:</strong> <?php echo $player["role"]; ?></p>
                    <p><strong>Matches:</strong> <?php echo $player["matches"]; ?></p>
                    <p><strong>Runs:</strong> <?php echo $player["runs"]; ?></p>
                </div>
            <?php } ?>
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