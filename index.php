<?php

require __DIR__ . '/connect.php';

$search = $_GET['search'] ?? '';
$city_id = $_GET['city_id'] ?? '';
$page = $_GET['page'] ?? 1;

if (!ctype_digit((string)$page) || (int)$page < 1) {
    $page = 1;
}

$page = (int)$page;

$limit = 4;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = "exam_buses.bus_id LIKE :search";
    $params[':search'] = "%" . $search . "%";
}

if ($bus_id !== '') {
    $where[] = "exam_buses.city_id = :bus_id";
    $params[':city_id'] = $city_id;
}

$whereSQL = "";

if (count($where) > 0) {
    $whereSQL = "WHERE " . implode(" AND ", $where);
}

$sql = "SELECT COUNT(*)
        FROM exam_buses
        INNER JOIN exam_cities
        ON exam_buses.bus_id = exam_cities.city_id
        $whereSQL";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

$stmt->execute();

$totalBuses = $stmt->fetchColumn();


$totalPages = ceil($totalBuses / $limit);
$totalPages = max(1, $totalPages);


if ($page > $totalPages) {
    $page = $totalPages;
}


$offset = ($page - 1) * $limit;

$sql = "SELECT
            exam_buses.bus_name,
            exam_buses.seat
            exam_cities.city_id
        FROM exam_buses
        INNER JOIN exam_cities
        ON exam_buses.bus_id = exam_cities.city_id
        $whereSQL
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$buses = $stmt->fetchAll(PDO::FETCH_ASSOC);


$sql = "SELECT * FROM exam_cities";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$buses = $stmt->fetchAll(PDO::FETCH_ASSOC);


$previousUrl = "index.php?" . http_build_query([
    'search' => $search,
    'bus_id' => $bus_id,
    'page' => $page - 1
]);

$nextUrl = "index.php?" . http_build_query([
    'search' => $search,
    'bus_id' => $bus_id,
    'page' => $page + 1
]);

?>

<!DOCTYPE html>
<html>
<head>
    <title>BUS</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Buses</h1>

    <a href="add.php">Add New bus</a>

    <h2>Search and Filter Bus</h2>

    <form method="GET" action="index.php" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search bus by busName"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="bus_id">

            <option value="">All buses</option>

            <?php foreach ($buses as $bus): ?>

                <option
                    value="<?php echo htmlspecialchars($bus['bus_id']); ?>"
                    <?php echo ($bus_id == $bus['bus_id']) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($bus['busName']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Search / Filter</button>

        <a href="index.php">Reset</a>

    </form>

    <h2>All buses</h2>

    <table>

        <tr>
            <th>bus_name</th>
            <th>Seats</th>
            <th>city_id</th>
            
            
        </tr>

        <?php if (count($bus) > 0): ?>

            <?php foreach ($buses as $bus): ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($bus['bus_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($bus['Seats']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($bus['city_id']); ?>
                    </td>
                    

                    <td>
                        <a href="edit.php?id=<?php echo htmlspecialchars($bus['bus_id']); ?>">
                            Edit
                        </a>

                        |

                        <a href="delete.php?id=<?php echo htmlspecialchars($bus['bus_id']); ?>">
                            Delete
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="5">No bus found.</td>
            </tr>

        <?php endif; ?>

    </table>
    

    <br>

    
    <div class="pagination">

        <?php if ($page > 1): ?>

            <a href="<?php echo htmlspecialchars($previousUrl); ?>">
                Previous
            </a>

        <?php endif; ?>

        <span class="active">
            Page <?php echo $page; ?> of <?php echo $totalPages; ?>
        </span>

        <?php if ($page < $totalPages): ?>

            <a href="<?php echo htmlspecialchars($nextUrl); ?>">
                Next
            </a>

        <?php endif; ?>

    </div>

</div>

</body>
</html>

