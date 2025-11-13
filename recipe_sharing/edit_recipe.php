<?php
include 'db_connect.php';

// Get the recipe ID from the URL
if (!isset($_GET['id'])) {
    die("Recipe ID not provided.");
}

$recipe_id = intval($_GET['id']);

// Fetch recipe details
$stmt = $conn->prepare("SELECT * FROM recipes WHERE recipe_id = ?");
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Recipe not found.");
}

$row = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Recipe</title>
<style>
    body { 
      font-family: Arial, sans-serif; 
      margin: 0; 
      background: #e3f2fd; /* Light blue background */
    }

    nav { 
      background: #1e88e5; /* Primary blue color for the navbar */
      padding: 15px; 
      text-align: center;
    }

    nav a { 
      color: white; 
      text-decoration: none; 
      margin: 0 15px; 
      font-weight: bold; 
    }

    nav a:hover { 
      text-decoration: underline; 
    }

    .container { 
      width: 90%; 
      max-width: 500px; 
      padding: 40px; 
      margin: 40px auto; 
      background-color: white; 
      border-radius: 10px; 
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    h2 { 
      color: #0d47a1; 
      font-size: 2.5em; 
      text-align: center;
    }

    label { 
      font-size: 1.2em; 
      color: #0d47a1;
    }

    input, textarea { 
      width: 100%; 
      padding: 10px; 
      margin-top: 10px; 
      border-radius: 5px; 
      border: 1px solid #ddd; 
      font-size: 1em; 
    }

    button { 
      background-color: #1e88e5; 
      color: white; 
      padding: 10px 20px; 
      border: none; 
      border-radius: 5px; 
      font-size: 1.2em; 
      cursor: pointer; 
    }

    button:hover { 
      background-color: #1565c0;
    }

    textarea { 
      height: 150px;
    }

    footer { 
      background-color: #1e88e5; 
      color: white; 
      text-align: center; 
      padding: 20px;
    }

    footer p { 
      margin: 0; 
      font-size: 1.2em; 
    }

</style>
</head>
<body>
<!-- Navbar -->
<nav>
  <a href="index.php">Home</a>
  <a href="faqs.php">FAQs</a>
  <a href="about.php">About Us</a>
  <a href="add_recipe.php">Add Recipe</a>
</nav>

<!-- Main content inside the container -->
<div class="container">
  <h2>Edit Recipe</h2>
  <form action="api/update_recipe.php" method="POST">
    <input type="hidden" name="recipe_id" value="<?php echo $row['recipe_id']; ?>">

    <label>Recipe Title</label>
    <input type="text" name="recipe_title" value="<?php echo htmlspecialchars($row['recipe_title']); ?>" required>

    <label>Author Name</label>
    <input type="text" name="author_name" value="<?php echo htmlspecialchars($row['author_name']); ?>" required>

    <label>Ingredients</label>
    <textarea name="ingredients" rows="4" required><?php echo htmlspecialchars($row['ingredients']); ?></textarea>

    <label>Instructions</label>
    <textarea name="instructions" rows="4" required><?php echo htmlspecialchars($row['instructions']); ?></textarea>

    <label>Category</label>
    <input type="text" name="category" value="<?php echo htmlspecialchars($row['category']); ?>">

    <label>YouTube URL (Optional)</label>
    <input type="url" name="youtube_url" value="<?php echo htmlspecialchars($row['youtube_url']); ?>" placeholder="Enter YouTube video URL">

    <button type="submit">💾 Save Changes</button>
  </form>
</div>

<!-- Footer Section -->
<footer>
  <p>&copy; 2025 Recipe Sharing. All rights reserved.</p>
</footer>

</body>
</html>