<?php

$players = [
    [
        "image" => "images/lebron.jpg",
        "name" => "LeBron James",
        "team" => "Los Angeles Lakers",
        "facts" => "Lakers in 5"
    ],
    [
        "image" => "images/curry.jpg",
        "name" => "Stephen Curry",
        "team" => "Golden State Warriors",
        "facts" => "Widely considered the greatest shooter in NBA history."
    ],
    [
        "image" => "images/giannis.jpg",
        "name" => "Giannis Antetokounmpo",
        "team" => "Milwaukee Bucks",
        "facts" => "Greek Freak"
    ],
    [
        "image" => "images/luka.jpg",
        "name" => "Luka Doncic",
        "team" => "Los Angeles Lakers",
        "facts" => "Known for elite scoring and playmaking ability."
    ],
    [
        "image" => "images/jokic.jpg",
        "name" => "Nikola Jokic",
        "team" => "Denver Nuggets",
        "facts" => "Multiple-time MVP with incredible passing skills."
    ],
    [
        "image" => "images/tatum.jpg",
        "name" => "Jayson Tatum",
        "team" => "Boston Celtics",
        "facts" => "19 years old"
    ],
    [
        "image" => "images/sga.jpg",
        "name" => "Shai Gilgeous-Alexander",
        "team" => "Oklahoma City Thunder",
        "facts" => "Known for smooth scoring and ball handling."
    ],
    [
        "image" => "images/kd.jpg",
        "name" => "Kevin Durant",
        "team" => "Houston Rockets",
        "facts" => "GOAT"
    ],
    [
        "image" => "images/wemby.jpg",
        "name" => "Victor Wembanyama",
        "team" => "San Antonio Spurs",
        "facts" => "Alien"
    ],
    [
        "image" => "images/dbook.jpg",
        "name" => "Devin Booker",
        "team" => "Phoenix Suns",
        "facts" => "Known for his elite scoring and shooting ability."
    ]
];


usort($players, function($a, $b){
    return strcmp($a['name'], $b['name']);
});

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NBA Players </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>🏀 NBA Players</h1>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Team</th>
                <th>Facts</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($players as $player): ?>
                <tr>
                    <td>
                        <img src="<?= $player['image']; ?>" alt="<?= $player['name']; ?>">
                    </td>

                    <td><?= $player['name']; ?></td>

                    <td><?= $player['team']; ?></td>

                    <td><?= $player['facts']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>