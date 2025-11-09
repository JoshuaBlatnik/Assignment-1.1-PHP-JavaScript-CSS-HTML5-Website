<?php 
  $company = 'Red Horizon Tours'; // Creates a PHP variable named $company and sets its value to "Red Horizon Tours"
?>

<!-- Declares the document type as HTML5 -->
<!doctype html>

<!-- Opens the HTML document and sets the language to English -->
<html lang="en">

<!-- Opens the head section that contains metadata and linked resources -->
<head>
  <!-- Sets the character encoding to UTF-8 for proper text rendering -->
  <meta charset="utf-8">

  <!-- Makes the layout responsive to different screen sizes -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Displays the page title dynamically using the $company variable -->
  <title><?php echo $company; ?> — Home</title>

  <!-- Links the external CSS file named styles.css for styling -->
  <link rel="stylesheet" href="styles.css">
</head>
<!-- Closes the head section -->

<!-- Opens the body of the page which contains visible content -->
<body>

  <!-- Creates a navigation bar section -->
  <nav>
    <!-- Creates a container inside the navigation for alignment -->
    <div class="inner">
      <!-- Displays the company name as a brand logo -->
      <div class="brand"><?php echo $company; ?></div>

      <!-- Contains navigation links -->
      <div class="links">
        <!-- Link to the home page -->
        <a href="home.php">Home</a>

        <!-- Link to the pilot application page -->
        <a href="apply.php">Pilot Application</a>
      </div>
      <!-- Ends the links div -->
    </div>
    <!-- Ends the inner div -->
  </nav>
  <!-- Ends the navigation section -->

  <!-- Creates a hero image section -->
  <figure class="hero">
    <!-- Displays the Mars image as the main visual -->
    <img src="mars.png" alt="Mars" class="hero-img">
  </figure>
  <!-- Ends the hero section -->

  <!-- Opens the main content container -->
  <main class="container">
    <!-- Creates a card-style section for the welcome message -->
    <section class="card welcome">
      <!-- Displays a welcome heading dynamically using the company name -->
      <h1>Welcome To <?php echo $company; ?></h1>

      <!-- Provides an introductory paragraph about the company -->
      <p class="lead">
        We plan safe and inspiring trips to Mars. Our team trains pilots, supports crews, and designs smooth travel from lift off to landing. 
        If you love space and you have skill in the cockpit, we would like to hear from you.
      </p>

      <!-- Encourages users to apply -->
      <p>Ready to help fly the next mission. Start your pilot application now.</p>

      <!-- Provides a button link to the application page -->
      <p><a class="button" href="apply.php">Apply</a></p>
    </section>
    <!-- Ends the welcome card section -->
  </main>
  <!-- Ends the main content -->

  <!-- Displays the footer with the current year and company name -->
  <footer>&copy; <?php echo date('Y'); ?> <?php echo $company; ?>.</footer>
</body>
<!-- Closes the body section -->

<!-- Closes the HTML document -->
</html>
