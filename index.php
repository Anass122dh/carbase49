<?php
require_once 'data.php';

$search = isset($_GET['search']) ? trim(strtolower($_GET['search'])) : '';
$selected_class = isset($_GET['class']) ? $_GET['class'] : 'All';

$classes = ['All'];
foreach ($cars as $car) {
    if (!in_array($car['class'], $classes)) {
        $classes[] = $car['class'];
    }
}

$filtered_cars = array_filter($cars, function ($car) use ($search, $selected_class) {
    $matches_search = empty($search)
        || strpos(strtolower($car['name']), $search) !== false
        || strpos(strtolower($car['manufacturer']), $search) !== false;
    $matches_class = $selected_class === 'All' || $car['class'] === $selected_class;

    return $matches_search && $matches_class;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarBase - Vehicle Database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <a href="index.php" class="logo">CAR<span>BASE</span></a>
        <p class="subtitle">Vehicle Database &amp; Specs</p>
    </div>
</header>

<main class="container">
    <form method="GET" action="index.php" class="filter-bar">
        <input
            type="text"
            name="search"
            placeholder="Search car or manufacturer..."
            value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
        >
        <select name="class">
            <?php foreach ($classes as $cls): ?>
                <option value="<?php echo htmlspecialchars($cls); ?>" <?php echo $selected_class === $cls ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cls); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Filter</button>
        <?php if (!empty($search) || $selected_class !== 'All'): ?>
            <a href="index.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <p class="results-count">Showing <?php echo count($filtered_cars); ?> vehicle(s)</p>

    <div class="car-grid">
        <?php if (count($filtered_cars) > 0): ?>
            <?php foreach ($filtered_cars as $car): ?>
                <a href="car.php?id=<?php echo $car['id']; ?>" class="car-card">
                    <div class="card-image">
                        <?php if (!empty($car['image'])): ?>
                            <img
                                src="<?php echo htmlspecialchars($car['image']); ?>"
                                alt="<?php echo htmlspecialchars($car['name']); ?>"
                                onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($car['fallback_image']); ?>';"
                            >
                        <?php endif; ?>
                        <span class="badge"><?php echo htmlspecialchars($car['class']); ?></span>
                    </div>
                    <div class="card-info">
                        <div class="card-meta"><?php echo htmlspecialchars($car['manufacturer']); ?></div>
                        <h3><?php echo htmlspecialchars($car['name']); ?></h3>
                        <div class="card-stats">
                            <span class="price">
                                <?php echo $car['price'] > 0 ? '$' . number_format($car['price']) : 'Free'; ?>
                            </span>
                            <span class="speed"><?php echo htmlspecialchars($car['top_speed']); ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-results">No vehicles found matching your search.</div>
        <?php endif; ?>
    </div>
</main>

</body>
</html>
