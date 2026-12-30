<?php
define("PROJECT_NAME", "PHP Complete Learning Dashboard");

$name = "Matinox";
$age = 25;
$score = 92.5;
$isStudent = true;
$emptyValue = null;

$number1 = 20;
$number2 = 10;
$sum = $number1 + $number2;

if ($score >= 90) {
    $result = "Excellent";
} elseif ($score >= 70) {
    $result = "Good";
} else {
    $result = "Needs Improvement";
}

$skills = [
    "PHP",
    "HTML",
    "CSS",
    "JavaScript",
    "MySQL"
];

$student = [
    "name" => "Matinox",
    "age" => 25,
    "course" => "PHP Programming",
    "score" => 92.5
];

$welcome = "Welcome " . $name . " to PHP!";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo PROJECT_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>
    <h1><?php echo PROJECT_NAME; ?></h1>
    <p>My Complete PHP Learning Project</p>
</header>

<main>

    <section class="card">
        <h2>1. PHP Variables and Data Types</h2>

        <p>Name: <?php echo $name; ?></p>
        <p>Age: <?php echo $age; ?></p>
        <p>Score: <?php echo $score; ?></p>
        <p>Student: <?php echo $isStudent ? "Yes" : "No"; ?></p>
        <p>Empty Value: <?php var_export($emptyValue); ?></p>

        <h3>Using var_dump()</h3>
        <pre><?php
            var_dump($name, $age, $score, $isStudent, $emptyValue);
        ?></pre>
    </section>

    <section class="card">
        <h2>2. PHP Constant</h2>
        <p><?php echo PROJECT_NAME; ?></p>
    </section>

    <section class="card">
        <h2>3. PHP Operators</h2>
        <p>Number 1: <?php echo $number1; ?></p>
        <p>Number 2: <?php echo $number2; ?></p>
        <p>Sum: <?php echo $sum; ?></p>
        <p>Multiplication: <?php echo $number1 * $number2; ?></p>
        <p>Division: <?php echo $number1 / $number2; ?></p>
    </section>

    <section class="card">
        <h2>4. If / Else Condition</h2>
        <p>Score: <?php echo $score; ?></p>
        <h3 class="result"><?php echo $result; ?></h3>
    </section>

    <section class="card">
        <h2>5. PHP Indexed Array</h2>
        <p>First skill: <?php echo $skills[0]; ?></p>
        <p>Last skill: <?php echo $skills[4]; ?></p>

        <h3>All Skills</h3>
        <ul>
            <?php foreach ($skills as $skill): ?>
                <li><?php echo htmlspecialchars($skill); ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>6. PHP Associative Array</h2>

        <?php foreach ($student as $key => $value): ?>
            <p>
                <strong><?php echo ucfirst($key); ?>:</strong>
                <?php echo htmlspecialchars((string)$value); ?>
            </p>
        <?php endforeach; ?>
    </section>

    <section class="card">
        <h2>7. String Concatenation</h2>
        <p><?php echo $welcome; ?></p>
    </section>

    <section class="card">
        <h2>8. PHP Error Types</h2>
        <p class="error">Notice: Undefined variable example.</p>
        <p class="error">Warning: Missing file example.</p>
        <p class="error">Fatal Error: Undefined function example.</p>
        <p class="error">Parse Error: Missing semicolon example.</p>
        <small>These are educational examples displayed as text, not executed PHP errors.</small>
    </section>

</main>

<footer>
    <p>Created by Matinox | PHP Final Project</p>
</footer>

<script src="assets/js/script.js"></script>

</body>
</html>