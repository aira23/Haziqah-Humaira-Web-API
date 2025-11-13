<?php
include 'common.php';

// Fetch all recipes
$sql = "SELECT * FROM recipes ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px;'>";
        echo "<h3>" . htmlspecialchars($row['recipe_title']) . "</h3>";
        echo "<p><strong>Author:</strong> " . htmlspecialchars($row['author_name']) . "</p>";
        echo "<p><strong>Category:</strong> " . htmlspecialchars($row['category']) . "</p>";
        echo "<p><strong>Ingredients:</strong><br>" . nl2br(htmlspecialchars($row['ingredients'])) . "</p>";
        echo "<p><strong>Instructions:</strong><br>" . nl2br(htmlspecialchars($row['instructions'])) . "</p>";
        if (!empty($row['image'])) {
            echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' alt='Recipe Image' style='max-width:200px; border-radius:8px;'><br>";
        }
        echo "<small>Created at: " . $row['created_at'] . "</small>";
        echo "</div>";
    }
} else {
    echo "<p>No recipes found.</p>";
}

$conn->close();
?>
