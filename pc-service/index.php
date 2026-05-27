<?php

include 'db.php';

/* =========================
   ADD PC
========================= */
if (isset($_POST['add_pc'])) {

    $name = $_POST['name'];
    $cpu = $_POST['cpu'];
    $ram = $_POST['ram'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    function getPCImage($cpu) {

        if (strpos($cpu, 'i3') !== false) {
            return "https://images.unsplash.com/photo-1555617981-dac3880eac6e";
        }

        if (strpos($cpu, 'i5') !== false) {
            return "https://images.unsplash.com/photo-1593642632823-8f785ba67e45";
        }

        if (strpos($cpu, 'i7') !== false) {
            return "https://images.unsplash.com/photo-1527443154391-507e9dc6c5cc";
        }

        if (strpos($cpu, 'i9') !== false) {
            return "https://images.unsplash.com/photo-1603481546238-487240415921";
        }

        if (strpos($cpu, 'Ryzen') !== false) {
            return "https://images.unsplash.com/photo-1591488320449-011701bb6704";
        }

        if (strpos($cpu, 'Xeon') !== false) {
            return "https://images.unsplash.com/photo-1587202372751-5d0c1b7a0f8c";
        }

        return "https://images.unsplash.com/photo-1587202372775-e229f172b9d7";
    }

    $image = getPCImage($cpu);

    $repair_price = null;

    if ($status === "Repairing") {
        $repair_price = rand(50, 600);
    }

    $sql = "
        INSERT INTO pcs (name, cpu, ram, price, status, image, repair_price)
        VALUES (
            '$name',
            '$cpu',
            '$ram',
            '$price',
            '$status',
            '$image',
            " . ($repair_price === null ? "NULL" : $repair_price) . "
        )
    ";

    $conn->query($sql);

    header("Location: index.php");
    exit;
}

/* =========================
   DELETE PC (BLOCK SOLD)
========================= */
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $check = $conn->query("SELECT status FROM pcs WHERE id=$id");
    $row = $check->fetch_assoc();

    if ($row && $row['status'] !== 'Sold') {
        $conn->query("DELETE FROM pcs WHERE id=$id");
    }

    header("Location: index.php");
    exit;
}

/* =========================
   SEARCH + FILTER
========================= */
$search = $_GET['search'] ?? "";
$filter = $_GET['filter'] ?? "";

$sql = "SELECT * FROM pcs WHERE 1=1";

if (!empty($search)) {
    $sql .= " AND name LIKE '%" . $conn->real_escape_string($search) . "%'";
}

if ($filter === "sale") {
    $sql .= " AND status='For Sale'";
}
elseif ($filter === "repair") {
    $sql .= " AND status='Repairing'";
}
elseif ($filter === "sold") {
    $sql .= " AND status='Sold'";
}

$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PC Manager</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <h1 class="title">PC Repair & Sales Management</h1>

    <!-- ADD PC -->
    <form class="form-box" method="POST">

        <input type="text" name="name" placeholder="PC Name" required>
        <input type="text" name="cpu" placeholder="CPU" required>
        <input type="text" name="ram" placeholder="RAM" required>
        <input type="number" name="price" placeholder="Price" required>

        <select name="status">
            <option value="For Sale">For Sale</option>
            <option value="Repairing">Repairing</option>
            <option value="Sold">Sold</option>
        </select>

        <button type="submit" name="add_pc">Add PC</button>

    </form>

    <!-- SEARCH -->
    <form method="GET" class="form-box" style="margin-top: 20px;">

        <input type="text"
               name="search"
               placeholder="Search PC by name..."
               value="<?php echo htmlspecialchars($search); ?>">

        <button type="submit">Search</button>

    </form>

    <!-- 🔥 COMPACT FILTER BAR -->
    <div style="
        margin-top: 15px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    ">

        <a href="index.php">
            <button class="filter-btn">All</button>
        </a>

        <a href="?filter=sale">
            <button class="filter-btn">For Sale</button>
        </a>

        <a href="?filter=repair">
            <button class="filter-btn">Repairing</button>
        </a>

        <a href="?filter=sold">
            <button class="filter-btn">Sold</button>
        </a>
    </div><br>

    <!-- GRID -->
    <div class="pc-grid">

        <?php while ($pc = $result->fetch_assoc()) : ?>

            <?php
                $statusClass = "";

                if ($pc['status'] == "For Sale") $statusClass = "sale";
                if ($pc['status'] == "Repairing") $statusClass = "repair";
                if ($pc['status'] == "Sold") $statusClass = "sold";
            ?>

            <div class="pc-card <?php echo ($pc['status'] == 'Sold') ? 'sold-card' : ''; ?>">

                <img src="<?php echo $pc['image']; ?>" class="pc-img">

                <h2 class="pc-name"><?php echo $pc['name']; ?></h2>

                <div class="pc-info">CPU: <?php echo $pc['cpu']; ?></div>
                <div class="pc-info">RAM: <?php echo $pc['ram']; ?></div>
                <div class="pc-info">Price: $<?php echo $pc['price']; ?></div>

                <div class="status <?php echo $statusClass; ?>">

                    <?php echo $pc['status']; ?>

                    <?php if ($pc['status'] === "Repairing" && $pc['repair_price'] !== null): ?>
                        <span class="repair-price">
                            +$<?php echo $pc['repair_price']; ?> repair cost
                        </span>
                    <?php endif; ?>

                </div>

                <?php if ($pc['status'] !== 'Sold'): ?>

                    <a href="?delete=<?php echo $pc['id']; ?>">
                        <button class="delete-btn">Delete PC</button>
                    </a>

                <?php else: ?>

                    <button class="delete-btn" disabled>
                        Cannot Delete (Sold)
                    </button>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    </div>

</div>

</body>
</html>