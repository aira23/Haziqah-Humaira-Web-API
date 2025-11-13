<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Recipe Sharing | About Us</title>
  <style>
    /* General Styles */
    body {
      font-family: 'Arial', sans-serif;
      margin: 0;
      background: #f4f7fa;
      color: #333;
    }

    /* Header */
    header {
      background: #1e88e5;
      color: white;
      text-align: center;
      padding: 80px 20px;
    }

    header h1 {
      font-size: 3.5em;
      margin: 0;
      text-transform: uppercase;
    }

    header p {
      font-size: 1.5em;
      margin-top: 20px;
    }

    /* Navigation Bar */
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

    /* About Section */
    .about-section {
      padding: 40px;
      background-color: #ffffff;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      margin: 20px auto;
      max-width: 1000px;
      border-radius: 10px;
    }

    .about-section h2 {
      font-size: 2.5em;
      color: #1e88e5;
      margin-bottom: 20px;
    }

    .about-section p {
      font-size: 1.2em;
      line-height: 1.8;
      margin-bottom: 30px;
      color: #555;
    }

    /* Team Section (Grid Layout) */
    .team-section {
      padding: 40px;
      background-color: #f9f9f9;
      margin: 20px auto;
      max-width: 1000px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    /* Grid Layout for Team Members */
    .team-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr); /* 3 columns */
      gap: 30px;
      justify-items: center;
    }

    /* Styling for Each Team Member */
    .team-member {
      background-color: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .team-member img {
      border-radius: 50%;
      width: 150px;
      height: 150px;
      object-fit: cover;
      margin-bottom: 20px;
    }

    .team-member h3 {
      font-size: 1.8em;
      color: #333;
    }

    .team-member p {
      font-size: 1.1em;
      color: #777;
      margin-bottom: 10px;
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

<!-- About Section -->
<div class="about-section">
  <h2>Who We Are</h2>
  <p>
    At Recipe Sharing, our mission is to bring people together through the love of food. We believe that cooking is not just about food; it’s about creating memories, sharing experiences, and exploring the endless possibilities in the kitchen. Whether you’re a seasoned chef or a home cook, we strive to provide a platform where anyone can share their favorite recipes and get inspired.
  </p>
  <p>
    Our team is passionate about creating a space for food enthusiasts to connect, learn, and grow their culinary skills. We're here to make cooking more accessible, enjoyable, and fun for everyone!
  </p>
</div>

<!-- Team Section -->
<div class="team-section">
  <h2>Meet Our Team</h2>
  <div class="team-grid">
    <div class="team-member">
      <img src="dama.jpg" alt="Nur Qistina Damia">
      <h3>Nur Qistina Damia</h3>
      <p>Founder & CEO</p>
      <p>Damia is the visionary behind Recipe Sharing. With a love for cooking and technology, he founded this platform to bring culinary lovers from all over the world together.</p>
    </div>
    <div class="team-member">
      <img src="nau.jpg" alt="Naurah Syamimi">
      <h3>Naurah Syamimi</h3>
      <p>Head of Content</p>
      <p>Naurah is passionate about content creation. She curates the best recipes, articles, and tips to inspire the Recipe Sharing community.</p>
    </div>
    <div class="team-member">
      <img src="iqa.jpg" alt="Haziqah Humaira">
      <h3>Haziqah Humaira</h3>
      <p>Developer</p>
      <p>Haziqah is the tech genius behind Recipe Sharing’s seamless interface. His expertise ensures that the website runs smoothly and delivers an exceptional user experience.</p>
    </div>
  </div>
</div>

<!-- Footer Section -->
<footer>
  <p>&copy; 2025 Recipe Sharing. All rights reserved.</p>
</footer>

</body>
</html>
