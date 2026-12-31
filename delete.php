<?php
require __DIR__ . '/connect.php';

$bus_id = $_GET['bus_id'] ?? '';
if (!ctype_digit((string)$bus_id) || $bus_id === '') {
    die("Invalid bus ID.");
}

$sql = "SELECT * FROM exam_buses WHERE bus_id = :bus_id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':bus_id', $bus_id);
$stmt->execute();

$bus = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bus) {
    die("bus not found.");
}

// Delete book after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "DELETE FROM exam_buses WHERE bus_id = :bus_id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':bus_id', $bus_id);
    $stmt->execute();

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete bus</title>/*change the button name*/
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Delete bus</h1>

    <p>
        Are you sure you want to delete
        <strong>
            <?php echo htmlspecialchars($bus['busName']); ?>/
        </strong>?
    </p>

    <form method="POST"
          action="delete.php?id=<?php echo htmlspecialchars($bus_id); ?>">

        <button type="submit">Delete bus</button>

        <a href="index.php">Cancel</a>

    </form>

</div>

</body>
</html>