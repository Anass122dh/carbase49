<?php
require_once 'data.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$selected_car = null;

foreach ($cars as $car) {
    if ($car['id'] === $id) {
        $selected_car = $car;
        break;
    }
}

if (!$selected_car) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($selected_car['name']); ?> - CarBase</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar">
    <div class="container nav-content">
        <a href="index.php" class="logo">CAR<span>BASE</span></a>
        <a href="index.php" class="btn btn-secondary">&larr; Back to All Cars</a>
    </div>
</header>

<main class="container detail-page">
    <div class="detail-layout">
        <div class="detail-image">
            <?php if (!empty($selected_car['image'])): ?>
                <img
                    src="<?php echo htmlspecialchars($selected_car['image']); ?>"
                    alt="<?php echo htmlspecialchars($selected_car['name']); ?>"
                    onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($selected_car['fallback_image']); ?>';"
                >
            <?php endif; ?>
        </div>

        <div class="detail-info">
            <span class="badge-inline"><?php echo htmlspecialchars($selected_car['class']); ?></span>
            <h1><?php echo htmlspecialchars($selected_car['name']); ?></h1>
            <p class="manufacturer-label">by <?php echo htmlspecialchars($selected_car['manufacturer']); ?></p>
            <p class="description"><?php echo htmlspecialchars($selected_car['description']); ?></p>

            <div class="price-box">
                <span>Price</span>
                <strong><?php echo $selected_car['price'] > 0 ? '$' . number_format($selected_car['price']) : 'Free'; ?></strong>
            </div>

            <table class="specs-table">
                <tr>
                    <th>Top Speed</th>
                    <td><?php echo htmlspecialchars($selected_car['top_speed']); ?></td>
                </tr>
                <tr>
                    <th>Drivetrain</th>
                    <td><?php echo htmlspecialchars($selected_car['drivetrain']); ?></td>
                </tr>
                <tr>
                    <th>Seats</th>
                    <td><?php echo htmlspecialchars($selected_car['seats']); ?></td>
                </tr>
                <tr>
                    <th>Release / Update</th>
                    <td><?php echo htmlspecialchars($selected_car['release']); ?></td>
                </tr>
            </table>
            <?php if (!empty($selected_car['source_url'])): ?>
                <p class="source-link">
                    <a href="<?php echo htmlspecialchars($selected_car['source_url']); ?>" target="_blank" rel="noopener noreferrer">
                        View full vehicle details on GTACars.net &rarr;
                    </a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</main>
</body>
</html>
