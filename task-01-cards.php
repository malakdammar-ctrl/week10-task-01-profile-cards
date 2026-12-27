<?php
$people = [
    [
        "name" => "Ahmad Hassan",
        "role" => "Developer",
        "skills" => ["PHP", "MySQL", "JavaScript"],
        "image_url" => "https://i.pravatar.cc/150?img=11"
    ],
    [
        "name" => "Sara Ali",
        "role" => "Designer",
        "skills" => ["Figma", "UI/UX", "Adobe XD"],
        "image_url" => "https://i.pravatar.cc/150?img=5"
    ],
    [
        "name" => "Omar Khalil",
        "role" => "Manager",
        "skills" => ["Agile", "Scrum", "Leadership"],
        "image_url" => "https://i.pravatar.cc/150?img=12"
    ],
    [
        "name" => "Laila Mahmoud",
        "role" => "Analyst",
        "skills" => ["SQL", "Python", "Power BI"],
        "image_url" => "https://i.pravatar.cc/150?img=9"
    ],
    [
        "name" => "Youssef Nasser",
        "role" => "Tester",
        "skills" => ["Selenium", "Manual Testing", "JIRA"],
        "image_url" => "https://i.pravatar.cc/150?img=15"
    ]
];

function getCardColor(string $role): string {
    return match($role) {
        "Developer" => "#7c4dff",
        "Designer"  => "#ff4081",
        "Manager"   => "#00bfa5",
        "Analyst"   => "#ff6d00",
        "Tester"    => "#2979ff",
        default     => "#757575",
    };
}

function renderCard(array $person): string {
    $name = htmlspecialchars($person["name"]);
    $role = htmlspecialchars($person["role"]);
    $imageUrl = htmlspecialchars($person["image_url"]);
    $skills = htmlspecialchars(implode(", ", $person["skills"]));
    $badgeColor = getCardColor($person["role"]);

    return "
    <div class='card'>
        <img src='{$imageUrl}' alt='{$name}' class='avatar'>
        <h2>{$name}</h2>
        <span class='role-badge' style='background-color: {$badgeColor};'>{$role}</span>
        <div class='skills'>
            <strong>Skills:</strong> {$skills}
        </div>
    </div>";
}

$searchQuery = trim($_GET["search"] ?? "");
$filteredPeople = $people;

if (!empty($searchQuery)) {
    $filteredPeople = array_filter($people, function($p) use ($searchQuery) {
        return stripos($p["name"], $searchQuery) !== false;
    });
}

$totalPeople = count($filteredPeople);
$currentDate = date("F j, Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Card Generator</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        .stats-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .stat-box {
            background: #fff;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            text-align: center;
            min-width: 180px;
        }
        .stat-box span {
            display: block;
            font-size: 1.4rem;
            font-weight: bold;
            color: #7c4dff;
            margin-top: 5px;
        }
        .search-form {
            text-align: center;
            margin-bottom: 30px;
        }
        .search-form input[type="text"] {
            padding: 10px 15px;
            width: 280px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }
        .search-form button {
            padding: 10px 20px;
            background-color: #2c3e50;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
        }
        .search-form button:hover {
            background-color: #1a252f;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 25px 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #eee;
            margin-bottom: 12px;
        }
        .card h2 {
            margin: 10px 0;
            font-size: 1.3rem;
        }
        .role-badge {
            display: inline-block;
            color: #fff;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .skills {
            font-size: 0.9rem;
            color: #555;
            background: #f9f9f9;
            padding: 10px;
            border-radius: 8px;
        }
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            color: #888;
            font-size: 1.2rem;
            padding: 30px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Profile Card Generator</h1>

    <div class="stats-container">
        <div class="stat-box">
            Total People
            <span><?php echo $totalPeople; ?></span>
        </div>
        <div class="stat-box">
            Current Date
            <span><?php echo $currentDate; ?></span>
        </div>
    </div>

    <form method="GET" action="" class="search-form">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo htmlspecialchars($searchQuery); ?>">
        <button type="submit">Search</button>
        <?php if (!empty($searchQuery)): ?>
            <a href="task-01-cards.php" style="margin-left: 10px; color: #7c4dff; text-decoration: none;">Reset</a>
        <?php endif; ?>
    </form>

    <div class="grid">
        <?php
        if (!empty($filteredPeople)) {
            foreach ($filteredPeople as $person) {
                echo renderCard($person);
            }
        } else {
            echo "<p class='no-results'>No matching profiles found.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>