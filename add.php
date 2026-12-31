<?php
require __DIR__ . '/connect.php';

// Get all categories
$sql = "SELECT * FROM exam_cities";/*parent table name*/
$stmt = $pdo->prepare($sql);
$stmt->execute();
$buses = $stmt->fetchAll(PDO::FETCH_ASSOC);/*variable name*/

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bus_name = trim($_POST['busName'] ?? '');
    $seats = trim($_POST['Seats'] ?? '');
    $city_id=trim($_POST['City Id']?? '');

    if ($bus_name === '' || $seats === '' || $city_id==='') /**/{

        $error = "All fields are required.";

    }  elseif (!ctype_digit($city_id) || (int)$city_id < 1) {

        $error = "city_id must be a positive number.";

    }elseif (!ctype_digit($seats) || (int)$seats < 1) {

        $error = "seats must be a positive number.";

    } 
 
    else {

        $sql = "INSERT INTO exam_buses
                ('bus_name','seats' ,'city_id')
                VALUES
                (?,?,?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'busName:' => $bus_name,
            'Seats:' => $seats,
            'City Id:'=>$city_id,
            
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Buses</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Add New bus </h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="add.php" class="form-grid">

        <label>bus_name:</label>
        <input type="text" name="bus_name" required>

        <label>seats:</label>
        <input type="number input" name="seats" required>
        <label>city_id:</label>
        <input type="number input" name="city_id" required>
        

        <select name="city_id" required>

            <option value="">Select city</option>

            <?php foreach ($cities as $city): ?>

                <option value="<?php echo htmlspecialchars($city['city_id']); ?>">
                    <?php echo htmlspecialchars($city['city_name']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Add bus</button>

    </form>

    <br>

    <a href="index.php">Back to All Buses</a>

</div>

</body>
</html>