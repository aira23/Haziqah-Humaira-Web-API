<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Recipe Sharing | FAQs</title>
  <style>
    /* General Styles */
    body { 
      font-family: 'Arial', sans-serif; 
      margin: 0; 
      background: #e3f2fd; /* Light blue background */
      color: #333; /* Dark gray text */
    }

    /* Centered Navigation Bar */
    nav { 
      background: #1e88e5; /* Primary blue color for the navbar */
      padding: 15px 20px;
      position: sticky;
      top: 0;
      z-index: 1000; /* Ensures navbar stays on top */
      text-align: center;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Soft shadow */
    }

    nav a { 
      color: white; 
      text-decoration: none; 
      margin: 0 20px; /* More space between links */
      font-weight: bold; 
      font-size: 1.1em;
      transition: color 0.3s ease; /* Smooth transition for hover effect */
    }

    nav a:hover { 
      color: #ffcc00; /* Highlight link on hover */
    }

    /* Main Container */
    .container { 
      width: 90%;
      max-width: 1200px;
      padding: 40px;
      margin: 40px auto; /* Center the container */
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Soft shadow for container */
    }

    h1 { 
      color: #0d47a1;
      font-size: 2.5em;
      text-align: center;
      margin-bottom: 30px;
    }

    /* Styling for the FAQ Items */
    .faq-item {
      margin-bottom: 15px;
      padding: 15px;
      background-color: #ffffff;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Soft shadow effect */
      transition: transform 0.3s ease-in-out; /* Smooth transition on hover */
    }

    .faq-item:hover {
      transform: translateY(-5px); /* Lift the FAQ item on hover */
    }

    .faq-item h3 {
      margin: 0;
      cursor: pointer;
      color: #0d47a1; /* Blue color for question titles */
      padding: 10px;
      border-radius: 5px;
      font-size: 1.2em;
      background-color: #f1f1f1; /* Light background for the question */
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .faq-item h3:hover {
      background-color: #1e88e5;
      color: white; /* White text on hover */
    }

    .faq-answer {
      padding: 15px;
      background-color: #f9f9f9;
      border-radius: 5px;
      display: none; /* Hidden by default */
      margin-top: 10px;
      font-size: 1.1em;
      color: #555; /* Lighter text color for answers */
    }

    .faq-item.active .faq-answer {
      display: block; /* Show answer when question is clicked */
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

<!-- Navigation Bar -->
<nav>
  <a href="index.php">Home</a>
  <a href="faqs.php">FAQs</a>
  <a href="about.php">About Us</a>
  <a href="add_recipe.php">Add Recipe</a>
</nav>

<!-- FAQ Container -->
<div class="container">
  <h1>❓ Frequently Asked Questions</h1>

  <!-- FAQ Item 1 -->
  <div class="faq-item">
    <h3 onclick="toggleAnswer(this)">1. How do I submit a recipe?</h3>
    <div class="faq-answer">
      <p>Click on the “Add Recipe” link in the menu and fill out the form with your recipe details.</p>
    </div>
  </div>

  <!-- FAQ Item 2 -->
  <div class="faq-item">
    <h3 onclick="toggleAnswer(this)">2. Can I edit or delete a recipe after posting?</h3>
    <div class="faq-answer">
      <p>Currently, the platform only supports adding recipes and comments. Editing will be added soon!</p>
    </div>
  </div>

  <!-- FAQ Item 3 -->
  <div class="faq-item">
    <h3 onclick="toggleAnswer(this)">3. Do I need an account to comment?</h3>
    <div class="faq-answer">
      <p>No account is required — just enter your name and email to post a comment.</p>
    </div>
  </div>

  <!-- FAQ Item 4 -->
  <div class="faq-item">
    <h3 onclick="toggleAnswer(this)">4. Is this site free to use?</h3>
    <div class="faq-answer">
      <p>Yes! It’s a free recipe-sharing platform for anyone who loves cooking.</p>
    </div>
  </div>
</div>

<!-- JavaScript to Toggle FAQ Answers -->
<script>
  // Function to toggle the FAQ answer visibility
  function toggleAnswer(element) {
    const faqItem = element.parentElement;
    faqItem.classList.toggle('active'); // Toggle active class to show/hide answer
  }
</script>
<!-- Footer Section -->
<footer>
  <p>&copy; 2025 Recipe Sharing. All rights reserved.</p>
</footer>
</body>
</html>
