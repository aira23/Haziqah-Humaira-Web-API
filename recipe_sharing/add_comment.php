<?php include('db_connect.php'); ?>

<?php
$title = $_GET['title'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $recipe_title = $_POST['recipe_title'];
    $guest_name = $_POST['guest_name'];
    $guest_email = $_POST['guest_email'];
    $comment_text = $_POST['comment_text'];

    $sql = "INSERT INTO comments (recipe_title, guest_name, guest_email, comment_text)
            VALUES ('$recipe_title', '$guest_name', '$guest_email', '$comment_text')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Comment added!');window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Recipe Sharing | Add Comment</title>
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

    /* Main container for form */
    .container { 
      width: 90%; /* Fixed width for the Add Comment container */
      max-width: 500px; /* Max width to prevent it from being too wide */
      padding: 40px; 
      margin: auto; /* Center align the container */
      background-color: white; /* White background for the container */
      border-radius: 10px; 
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); 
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

    input, textarea { 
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
  </style>
</head>
<body>

<!-- Navigation Bar -->
<nav>
  <a href="index.php">Home</a>
  <a href="faqs.php">FAQs</a>
  <a href="about.php">About Us</a>
  <a href="add_recipe.php">Add Recipe</a>
</nav>

<!-- Main Content Container -->
<div class="container">
  <h1>💬 Add a Comment</h1>

  <form method="post">
    <h2>Add Comment for "<?php echo htmlspecialchars($title); ?>"</h2>
    <input type="hidden" name="recipe_title" value="<?php echo htmlspecialchars($title); ?>">
    
    <label>Your Name:</label><br>
    <input type="text" name="guest_name" required><br>

    <label>Your Email:</label><br>
    <input type="email" name="guest_email"><br>

    <label>Comment:</label><br>
    <textarea name="comment_text" required></textarea><br><br>

    <button type="submit">Post Comment</button>
  </form>
</div>

</body>
</html>
