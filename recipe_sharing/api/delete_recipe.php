<?php
include '../db_connect.php';

// Check if a recipe ID is passed
if (isset($_GET['id'])) {
    $recipe_id = intval($_GET['id']);

    // Prepare and execute the delete query
    $stmt = $conn->prepare("DELETE FROM recipes WHERE recipe_id = ?");
    $stmt->bind_param("i", $recipe_id);

    if ($stmt->execute()) {
        // Show alert and redirect back to homepage
        echo "<script>
            alert('Recipe deleted successfully!');
            window.location.href='../index.php';
        </script>";
    } else {
        // Show error alert
        echo "<script>
            alert('Failed to delete recipe. Please try again.');
            window.history.back();
        </script>";
    }

    $stmt->close();
} else {
    // No ID was provided
    echo "<script>
        alert('Invalid recipe ID.');
        window.history.back();
    </script>";
}

$conn->close();
?>
