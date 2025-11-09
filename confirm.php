<?php
  // Defines a function named val that retrieves and sanitizes POST data to prevent security issues
  function val($key) {
    return isset($_POST[$key]) ? htmlspecialchars(trim((string)$_POST[$key])) : '';
  }

  // Creates a variable named $company and assigns it the value "Red Horizon Tours"
  $company = 'Red Horizon Tours';
?>

<!-- Declares the document type as HTML5 -->
<!doctype html>

<!-- Opens the HTML document and sets the language to English -->
<html lang="en">

<!-- Opens the head section containing metadata and linked resources -->
<head>
  <!-- Sets the character encoding to UTF-8 for proper text display -->
  <meta charset="utf-8">

  <!-- Makes the layout responsive to different screen sizes -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Displays the page title dynamically using the $company variable -->
  <title><?php echo $company; ?> — Application Received</title>

  <!-- Links the external CSS file for page styling -->
  <link rel="stylesheet" href="styles.css">
</head>
<!-- Closes the head section -->

<!-- Opens the body of the page -->
<body>

  <!-- Creates a navigation bar section -->
  <nav>
    <!-- Adds a container inside the navigation for layout alignment -->
    <div class="inner">
      <!-- Displays the company name as a brand element -->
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

  <!-- Opens the main content container -->
  <main class="container">
    <!-- Creates a card section for displaying submitted application details -->
    <section class="card">
      <!-- Displays a confirmation title with a checkmark symbol -->
      <h1 class="ok-title"><span class="ok-mark" aria-hidden="true">✔</span> Application received</h1>

      <!-- Provides a short message confirming submission -->
      <p class="lead">Thank you for applying. We have recorded your information below.</p>

      <!-- Opens a table to display user-submitted form data -->
      <table>
        <!-- Displays the applicant’s full name -->
        <tr><th>Full name</th><td><?php echo val('fullName'); ?></td></tr>
        <!-- Displays the applicant’s email address -->
        <tr><th>Email</th><td><?php echo val('email'); ?></td></tr>
        <!-- Displays the applicant’s age -->
        <tr><th>Age</th><td><?php echo val('age'); ?></td></tr>
        <!-- Displays total flight hours entered -->
        <tr><th>Total flight hours</th><td><?php echo val('hours'); ?></td></tr>
        <!-- Displays the applicant’s pilot license ID -->
        <tr><th>Pilot license ID</th><td><?php echo val('licenseId'); ?></td></tr>
        <!-- Displays the earliest available start date -->
        <tr><th>Earliest start date</th><td><?php echo val('startDate'); ?></td></tr>
        <!-- Displays the favorite planet selected -->
        <tr><th>Favorite planet</th><td><?php echo val('planet'); ?></td></tr>
        <!-- Displays the preferred mission role chosen -->
        <tr><th>Preferred mission role</th><td><?php echo val('role'); ?></td></tr>
        <!-- Displays the applicant’s written response about Mars -->
        <tr><th>Your answer</th><td><?php echo val('trivia'); ?></td></tr>
      </table>
      <!-- Ends the table -->

      <!-- Provides a button to return to the application page -->
      <p><a class="button" href="apply.php">Back</a></p>
    </section>
    <!-- Ends the card section -->
  </main>
  <!-- Ends the main content section -->

  <!-- Displays a footer with the current year and company name -->
  <footer>&copy; <?php echo date('Y'); ?> <?php echo $company; ?>.</footer>
</body>
<!-- Closes the body section -->

<!-- Closes the HTML document -->
</html>