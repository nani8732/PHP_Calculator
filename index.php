<?php
include 'db.php';

$result = '';
$expression = '';

if (isset($_POST['calculate'])) {
    $expression = $_POST['expression'];

    // Evaluate safely using eval
    try {
        // Only allow numbers and operators
        if (preg_match('/^[0-9+\-.*\/()%\s]+$/', $expression)) {
            $result = eval("return $expression;");
        } else {
            $result = "Invalid Expression";
        }
    } catch (Exception $e) {
        $result = "Error";
    }

    // Store in database if valid
    if ($result !== "Invalid Expression" && $result !== "Error") {
        $stmt = $conn->prepare("INSERT INTO calculations (expression, result) VALUES (?, ?)");
        $stmt->bind_param("ss", $expression, $result);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch previous calculations
$history = $conn->query("SELECT * FROM calculations ORDER BY id DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="calculator-container">
    <h1>PHP Calculator</h1>
    <form method="POST">
        <input type="text" name="expression" placeholder="Enter expression" value="<?php echo htmlspecialchars($expression); ?>" required>
        <button type="submit" name="calculate">Calculate</button>
    </form>

    <?php if ($result !== ''): ?>
        <div class="result">
            Result: <?php echo htmlspecialchars($result); ?>
        </div>
    <?php endif; ?>

    <h2>History</h2>
    <ul class="history">
        <?php while($row = $history->fetch_assoc()): ?>
            <li><?php echo htmlspecialchars($row['expression']) . " = " . htmlspecialchars($row['result']); ?></li>
        <?php endwhile; ?>
    </ul>
</div>
</body>
</html>
