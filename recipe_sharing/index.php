<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Recipe Sharing | Home</title>
  <style>
    body { 
      font-family: Arial, sans-serif; 
      margin: 0; 
      background: #f4f7fa; /* Light gray background */
      color: #333; /* Dark gray text for better readability */
    }

    .header-video {
      position: relative;
      width: 100%;
      height: 400px; /* Set the height of the video */
      overflow: hidden;
    }

    .header-video video {
      width: 100%;
      height: 100%;
      object-fit: cover; /* Ensure the video covers the entire section */
    }

    nav { 
      background: #1e88e5; /* Primary blue color for the navbar */
      padding: 15px 0;
      display: flex;
      justify-content: center; /* Center align the navbar links */
      align-items: center; /* Vertically center the content */
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow for the navbar */
    }
    nav img {
      width: auto; /* Adjust the logo size */
      height: auto;
      margin-right: center /* Space between the logo and the links */
    }
    nav a { 
      color: white; 
      text-decoration: none; 
      margin: 0 20px; /* More space between links */
      font-weight: bold; 
      display: inline-block; /* Align links horizontally */
      transition: color 0.3s ease; /* Smooth transition for hover */
    }
    nav a:hover { 
      color: #ffcc00; /* Highlight link on hover with a golden color */
    }
    .container { 
      width: 90%; /* Fixed width for the recipe container */
      max-width: 1200px; /* Max width to prevent it from being too wide */
      padding: 40px; 
      margin: auto; /* Center align the container */
      background-color: white; /* White background for the content */
      border-radius: 10px; /* Rounded corners for the main content */
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
    }
    h1 { 
      color: #0d47a1; /* Deep blue color for the header */
      font-size: 3.5em;
      text-align: center;
      margin-bottom: 30px; /* Adds spacing below the title */
    }
    .recipe-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); /* Responsive grid layout */
      gap: 30px; /* Increased gap between cards */
      justify-items: center; /* Center align items */
      margin-top: 30px;
    }
    .card { 
      background: #ffffff; 
      padding: 25px; 
      border-radius: 10px; 
      width: 100%; /* Full width in a column */
      max-width: 320px; /* Limit the width of the box */
      box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
      border-left: 5px solid #1e88e5; /* Blue accent on the left */
      box-sizing: border-box;
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth transition for hover effects */
    }
    .card:hover {
      transform: translateY(-5px); /* Hover effect that lifts the card */
      box-shadow: 0 6px 15px rgba(0,0,0,0.2); /* Darker shadow on hover */
    }
    h2 { 
      color: #1e88e5; /* Blue color for recipe titles */
      font-size: 1.6em;
      margin-bottom: 10px;
      cursor: pointer; /* Make title clickable */
    }
    p {
      font-size: 1.1em;
      line-height: 1.6;
      color: #555; /* Light gray color for text */
    }
    .category {
      font-size: 1.1em;
      color: #555;
      font-style: italic; /* Italicized for category */
    }

    /* Modal Background */
    .modal {
      display: none; /* Hidden by default */
      position: fixed; /* Stay in place */
      z-index: 1; /* Sit on top */
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.4); /* Black with transparency */
      overflow: auto; /* Enable scroll if needed */
      padding-top: 60px;
    }

    /* Modal Content */
    .modal-content {
      background-color: #fefefe;
      margin: 5% auto;
      padding: 20px;
      border: 1px solid #888;
      width: 80%;
      max-width: 600px;
      border-radius: 10px;
    }

    /* Close Button */
    .close-btn {
      color: #aaa;
      float: right;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
    }

    .close-btn:hover,
    .close-btn:focus {
      color: black;
      text-decoration: none;
      cursor: pointer;
    }

    /* Buttons */
    .btn {
      display: inline-block;
      padding: 8px 15px;
      margin-top: 15px;
      text-decoration: none;
      background-color: #1e88e5;
      color: white;
      border-radius: 5px;
      font-size: 1em;
      transition: background-color 0.3s ease;
    }
    .btn:hover {
      background-color: #1565c0; /* Darker blue for hover effect */
    }
    .btn:active {
      background-color: #0d47a1; /* Even darker blue when clicked */
    }
    .btn-danger {
      background-color: #e74c3c; /* Red for delete button */
    }
    .btn-danger:hover {
      background-color: #c0392b; /* Darker red on hover */
    }

     .btn-youtube {
      background-color: #ff0000; /* Red color for YouTube button */
      color: white;
      text-decoration: none;
      padding: 8px 15px;
      border-radius: 5px;
      font-size: 1em;
      transition: background-color 0.3s ease;
    }

    .btn-youtube:hover {
      background-color: #c4302b; /* Darker red on hover */
    }

    .btn-youtube:active {
      background-color: #900; /* Even darker red when clicked */
    }

    .btn-clear {
      background-color: #ccc; /* Light grey for the clear button */
      color: black;
      text-decoration: none;
      padding: 8px 15px;
      border-radius: 5px;
      font-size: 1em;
      margin-left: 10px;
      transition: background-color 0.3s ease;
    }

    .btn-clear:hover {
      background-color: #999; /* Darker grey on hover */
    }

    .btn-clear:active {
      background-color: #666; /* Even darker grey when clicked */
    }

    /* Centering buttons inside the card */
    .button-group {
      display: flex;
      justify-content: center; /* Horizontally center the buttons */
      gap: 10px; /* Space between the buttons */
      margin-top: 10px;
    }
    .comments {
      display: none; /* Hide comments by default */
      margin-top: 15px;
      padding: 10px;
      background-color: #f9f9f9;
      border-radius: 5px;
      border: 1px solid #e0e0e0;
    }

    .comment-item {
      margin-bottom: 10px;
    }

    .comment-item b {
      color: #1e88e5;
    }

    .btn-view-comments {
      margin-top: 10px;
      background-color: #0d47a1;
      color: white;
      padding: 5px 10px;
      border-radius: 5px;
      text-decoration: none;
    }

    .btn-view-comments:hover {
      background-color: #1565c0;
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

<!-- Video Header Section -->
<div class="header-video">
  <video autoplay muted loop>
    <source src="video.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>

<nav>
  <!-- Logo added here, aligned to the left -->

  <a href="index.php">Home</a>
  <a href="faqs.php">FAQs</a>
  <a href="about.php">About Us</a>
  <a href="add_recipe.php">Add Recipe</a>
</nav>

<div class="container">
  <h1>Recipe Sharing Platform</h1>

  <div class="recipe-grid">
    <?php
    $sql = "SELECT * FROM recipes ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<div class='card'>";
        echo "<h2 onclick='openModal(this)'>" . htmlspecialchars($row['recipe_title']) . "</h2>";
        echo "<p><b>Author:</b> " . htmlspecialchars($row['author_name']) . "</p>";
        echo "<p><b>Category:</b> " . htmlspecialchars($row['category']) . "</p>";

        // Add the "View Comments" and "Search on YouTube" buttons inside a wrapper div
        echo "<div class='button-group'>";
        
        // Add the "View Comments" button and associate it with showing/hiding comments
        echo "<a href='#' class='btn-view-comments' onclick='toggleComments(this)'>View Comments</a>";

        // Add the "Search on YouTube" button
        $youtubeSearchURL = "https://www.youtube.com/results?search_query=" . urlencode($row['recipe_title']);
        echo "<a href='$youtubeSearchURL' class='btn-youtube' target='_blank'>Search on YouTube</a>";

        echo "</div>"; // Closing button-group div

        // Show comments under the category but hide them by default
        $recipe_title = mysqli_real_escape_string($conn, $row['recipe_title']);
        $comments = $conn->query("SELECT * FROM comments WHERE recipe_title='$recipe_title'");

        echo "<div class='comments'>";
        if ($comments->num_rows > 0) {
          while ($c = $comments->fetch_assoc()) {
            echo "<div class='comment-item'>";
            echo "<b>" . htmlspecialchars($c['guest_name']) . ":</b> " . htmlspecialchars($c['comment_text']);
            echo "</div>";
          }
        } else {
          echo "<p>No comments yet. Be the first to <a href='add_comment.php?title=" . urlencode($row['recipe_title']) . "'>add a comment!</a></p>";
        }
        echo "</div>"; // Closing comments div

        // Store the recipe details in data attributes for modal use
        echo "<div class='recipe-details' 
                  data-ingredients='" . htmlspecialchars($row['ingredients']) . "' 
                  data-instructions='" . htmlspecialchars($row['instructions']) . "' 
                  data-recipe-id='" . htmlspecialchars($row['recipe_id']) . "'></div>";

        echo "</div>"; // Closing card div
      }
    } else {
      echo "<p>No recipes yet. Be the first to <a href='add_recipe.php'>add one!</a></p>";
    }
    ?>
  </div> <!-- Closing recipe-grid div -->

</div> <!-- Closing container div -->

<!-- Modal (Popup) -->
<div id="recipeModal" class="modal">
  <div class="modal-content">
    <span class="close-btn">&times;</span>
    <h2 id="modalTitle"></h2>
    <p id="modalAuthor"></p>
    <p id="modalCategory"></p>
    <h3>Ingredients:</h3>
    <p id="modalIngredients"></p>
    <h3>Instructions:</h3>
    <p id="modalInstructions"></p>
    
    <!-- Add Comment, Edit, Delete Buttons -->
    <a href="#" id="addCommentBtn" class="btn">💬 Add Comment</a>
    <a href="#" id="editRecipeBtn" class="btn">✏ Edit</a>
    <a href="#" id="deleteRecipeBtn" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this recipe?');">🗑 Delete</a>
  </div>
</div>

<script>
// Get modal element and close button
const modal = document.getElementById("recipeModal");
const closeBtn = document.querySelector(".close-btn");

function openModal(titleElement) {
  // Get the details of the clicked recipe from the card's data attributes
  const card = titleElement.closest('.card');
  const ingredients = card.querySelector('.recipe-details').getAttribute('data-ingredients');
  const instructions = card.querySelector('.recipe-details').getAttribute('data-instructions');
  const recipeId = card.querySelector('.recipe-details').getAttribute('data-recipe-id');
  const recipeTitle = card.querySelector('h2').innerText;  // For Add Comment

  // Set modal content with the clicked recipe details
  document.getElementById("modalTitle").innerText = titleElement.innerText;
  document.getElementById("modalIngredients").innerText = ingredients;
  document.getElementById("modalInstructions").innerText = instructions;

  // Set the Edit and Delete button URLs
  document.getElementById("editRecipeBtn").href = "edit_recipe.php?id=" + recipeId;
  document.getElementById("deleteRecipeBtn").href = "api/delete_recipe.php?id=" + recipeId;

  // Set the Add Comment button URL
  document.getElementById("addCommentBtn").href = "add_comment.php?title=" + encodeURIComponent(recipeTitle);

  // Show the modal
  modal.style.display = "block";
}

// Close the modal when the close button is clicked
closeBtn.onclick = function() {
  modal.style.display = "none";
}

// Close the modal when clicking outside of the modal content
window.onclick = function(event) {
  if (event.target === modal) {
    modal.style.display = "none";
  }
}

// Function to toggle the visibility of comments when "View Comments" is clicked
function toggleComments(button) {
  const comments = button.closest('.card').querySelector('.comments');
  
  if (comments.style.display === "block") {
    comments.style.display = "none";  // Hide comments
    button.innerText = "View Comments";  // Change button text
  } else {
    comments.style.display = "block";  // Show comments
    button.innerText = "Hide Comments";  // Change button text
  }
}
</script>
<!-- Footer Section -->
<footer>
  <p>&copy; 2025 Recipe Sharing. All rights reserved.</p>
</footer>
</body>
</html>