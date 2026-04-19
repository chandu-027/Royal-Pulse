<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["player"]) && !empty($_POST["player"])) {
        $selectedPlayer = $_POST["player"];
        $filePath = "data/votes.json";

        if (file_exists($filePath)) {
            $jsonData = file_get_contents($filePath);
            $votes = json_decode($jsonData, true);
        } else {
            $votes = [];
        }

        if (!is_array($votes)) {
            $votes = [];
        }

        if (isset($votes[$selectedPlayer])) {
            $votes[$selectedPlayer] = $votes[$selectedPlayer] + 1;
        } else {
            $votes[$selectedPlayer] = 1;
        }

        file_put_contents($filePath, json_encode($votes, JSON_PRETTY_PRINT));

        header("Location: polls.php?success=1");
        exit();
    }
}

header("Location: polls.php");
exit();
?>