<?php include('db_connect.php'); ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $title = mysqli_real_escape_string($conn, $_POST['recipe_title']);
  $author = mysqli_real_escape_string($conn, $_POST['author_name']);
  $ingredients = mysqli_real_escape_string($conn, $_POST['ingredients']);
  $instructions = mysqli_real_escape_string($conn, $_POST['instructions']);
  $category = mysqli_real_escape_string($conn, $_POST['category']);
  $youtube_url = mysqli_real_escape_string($conn, $_POST['youtube_url']); // Get the YouTube URL

  if ($category == 'Other') {
    $category = mysqli_real_escape_string($conn, $_POST['other_category']); // If 'Other' is selected, use the custom category
  }

  $sql = "INSERT INTO recipes (recipe_title, author_name, ingredients, instructions, category, youtube_url)
          VALUES ('$title', '$author', '$ingredients', '$instructions', '$category', '$youtube_url')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Recipe added successfully!');window.location='index.php';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Recipe Sharing | Add Recipe</title>
  <style>
    body { 
      font-family: Arial, sans-serif; 
      margin: 0; 
      background: #e3f2fd; /* Light blue background */
    }

    /* Centered Navigation Bar */
    nav { 
      background: #1e88e5; /* Primary blue color for the navbar */
      padding: 15px; 
      text-align: center; /* Center align the navbar */
    }

    nav a { 
      color: white; 
      text-decoration: none; 
      margin: 0 15px; 
      font-weight: bold; 
      display: inline-block; /* Align links horizontally */
    }

    nav a:hover { 
      text-decoration: underline; 
    }

    .container { 
      width: 90%; /* Fixed width for the Add Recipe container */
      max-width: 500px; /* Max width to prevent it from being too wide */
      padding: 40px; 
      margin: 40px auto; /* Center align the container with margin */
      background-color: white; /* White background for the content */
      border-radius: 10px; /* Rounded corners for the main content */
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
    }

    h1 { 
      color: #0d47a1; /* Deep blue color for the header */
      font-size: 2.5em;
      text-align: center;
    }

    h2 { 
      color: #0d47a1; /* Deep blue color for subheadings */
      font-size: 2em;
      margin-bottom: 20px;
    }

    label { 
      font-size: 1.2em;
      color: #0d47a1;
    }

    input, textarea, select { 
      width: 100%; 
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 5px;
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

    .other-category {
      display: none;
      margin-top: 10px;
    }

    /* Footer */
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

<nav>
  <a href="index.php">Home</a>
  <a href="faqs.php">FAQs</a>
  <a href="about.php">About Us</a>
  <a href="add_recipe.php">Add Recipe</a>
</nav>

<!-- Main content inside a container -->
<div class="container">
  <h1>Add a New Recipe</h1>
  
  <form method="post">
    <h2>Fill in the Recipe Details</h2>
    <label for="recipe_title">Title:</label><br>
    <input type="text" name="recipe_title" id="recipe_title" required><br>

    <label for="youtube_url">YouTube URL (Optional):</label><br>
    <input type="url" name="youtube_url" id="youtube_url" placeholder="Enter YouTube video URL"><br>

    <label for="author_name">Author:</label><br>
    <input type="text" name="author_name" id="author_name" required><br>

    <label for="ingredients">Ingredients:</label><br>
    <textarea name="ingredients" id="ingredients" required></textarea><br>

    <label for="instructions">Instructions:</label><br>
    <textarea name="instructions" id="instructions" required></textarea><br>

    <label for="category">Category:</label><br>
    <select name="category" id="category" required onchange="toggleOtherCategory()">
      <option value="" disabled selected>Select a category</option>
      <option value="Appetizer">Appetizer</option>
      <option value="Main Course">Main Course</option>
      <option value="Dessert">Dessert</option>
      <option value="Other">Other</option>
    </select><br>

    <div class="other-category" id="other-category">
      <label for="other_category">If Other, please specify:</label><br>
      <input type="text" name="other_category" id="other_category"><br>
    </div>

    <button type="submit">Save Recipe</button>
  </form>
</div>

<script>
  // Toggle the "Other" category input field based on the selected category
  function toggleOtherCategory() {
    const categorySelect = document.getElementById('category');
    const otherCategoryInput = document.getElementById('other-category');

    if (categorySelect.value === 'Other') {
      otherCategoryInput.style.display = 'block'; // Show the "Other" input
    } else {
      otherCategoryInput.style.display = 'none'; // Hide the "Other" input
    }
  }
</script>

<!-- Footer Section -->
<footer>
  <p>&copy; 2025 Recipe Sharing. All rights reserved.</p>
</footer>

</body>
</html>
