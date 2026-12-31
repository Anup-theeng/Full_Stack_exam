//edit.php
<?php
require __DIR__ . '/connect.php';

$city_id = $_GET['id'] ?? '';

if (!ctype_digit((string)$city_id) || $city_id === '') {
    die("Invalid bus ID.");}

$sql = "SELECT * FROM exam_buses WHERE bus_id = :bus_id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':bus_id', $bus_id);
$stmt->execute();

$bus = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bus) {
    die("bus not found.");
}

$sql = "SELECT * FROM exam_cities";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$buses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus_name = trim($_POST['busName'] ?? '');
    $seats = trim($_POST['seats'] ?? '');
    $city_id=trim($_POST['city_id']?? '');
    

     if ($bus_name === '' || $seats === '' || $city_id===''){

        $error = "All fields are required.";

    }elseif (!ctype_digit($seats) || (int)$seats < 1) {

        $error = "Seats must be a positive number.";

    }elseif(!ctype_digit($city_id) || (int) $city_id < 1){
        $error = "City Id must be a positive number.";
    }else {

        $sql = "UPDATE exam_buses/*change the variables */
                SET bus_name = :busName,
                    seats = :seats,
                    city_id=:city_id,
                WHERE bus_id = bus_id:";

        $stmt = $pdo->prepartye($sql);

        $stmt->execute([
            ':busName' => $bus_name,
            ':seats' => $seats,
            ':city_id'=>$city_id,
            
            ':bus_id' => $bus_id
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Bus</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Edit Bus</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST"
          action="edit.php?id=<?php echo htmlspecialchars($bus_id); ?>"
          class="form-grid">

        <label>Title:</label>

        <input type="text" name="bus_name"
               value="<?php echo htmlspecialchars($bus['busName']); ?>"
               required>

        <label>Author:</label>

        <input type="number input" name="seats"
               value="<?php echo htmlspecialchars($bus['Seats']); ?>" required>
        <label>City Id:</label>
        <input type="Year" name="publishedYear" value="<?php echo htmlspecialchars($bus['city_id']); ?>" required>
        
            <option value="">Select bus</option>

            <?php foreach ($buses as $bus): ?>/*same as the add */

                <option
                    value="<?php echo htmlspecialchars($bus['bus_id']); ?>"
                    <?php echo ($bus['bus_id'] == $bus['bus_id']) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($bus['busName']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Update bus</button>

    </form>

    <br>

    <a href="index.php">Back to All buses</a>

</div>

</body>
</html>