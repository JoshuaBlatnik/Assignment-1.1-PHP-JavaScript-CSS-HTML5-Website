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
  <title><?php echo $company; ?> — Pilot Application</title>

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

  <!-- Opens the main content container -->
  <main class="container">
    <!-- Creates a card section for the application form -->
    <section class="card">
      <!-- Displays the heading for the application page -->
      <h1>Pilot Application</h1>

      <!-- Provides instructions for completing the form -->
      <p class="lead">Please complete every required field.</p>

      <!-- Starts the application form that submits data to confirm.php -->
      <form id="pilotForm" action="confirm.php" method="post" novalidate>
        <!-- Creates a grid layout for form fields -->
        <div class="form-grid">

          <!-- Starts a form field container -->
          <div>
            <!-- Label for the full name input -->
            <label for="fullName">Full Name</label>
            <!-- Text input for the applicant's full name -->
            <input id="fullName" name="fullName" type="text" required minlength="2" placeholder="John Doe" autocomplete="name">
            <!-- Placeholder for error message for full name -->
            <small class="error" id="err-fullName"></small>
          </div>
          <!-- Ends the full name field -->

          <div>
            <!-- Label for the email input -->
            <label for="email">Email</label>
            <!-- Input field for applicant’s email address -->
            <input id="email" name="email" type="email" required placeholder="john@example.com" autocomplete="email">
            <!-- Placeholder for error message for email -->
            <small class="error" id="err-email"></small>
          </div>

          <div>
            <!-- Label for the age input -->
            <label for="age">Age</label>
            <!-- Number input for age with limits -->
            <input id="age" name="age" type="number" required min="21" max="65" placeholder="25" inputmode="numeric">
            <!-- Placeholder for error message for age -->
            <small class="error" id="err-age"></small>
          </div>

          <div>
            <!-- Label for flight hours input -->
            <label for="hours">Total Flight Hours</label>
            <!-- Number input for total flight hours -->
            <input id="hours" name="hours" type="number" required min="500" max="20000" step="1" placeholder="1200" inputmode="numeric">
            <!-- Placeholder for error message for flight hours -->
            <small class="error" id="err-hours"></small>
          </div>

          <div>
            <!-- Label for pilot license input -->
            <label for="licenseId">Pilot License ID</label>
            <!-- Text input with a pattern requiring 'MP' followed by six digits -->
            <input id="licenseId" name="licenseId" type="text" required pattern="^MP\d{6}$" placeholder="MP123456">
            <!-- Placeholder for error message for license ID -->
            <small class="error" id="err-licenseId"></small>
          </div>

          <div>
            <!-- Label for start date input -->
            <label for="startDate">Earliest Start Date</label>
            <!-- Date input for earliest start date -->
            <input id="startDate" name="startDate" type="date" required>
            <!-- Placeholder for error message for start date -->
            <small class="error" id="err-startDate"></small>
          </div>

          <div>
            <!-- Label for favorite planet dropdown -->
            <label for="planet">Favorite Planet</label>
            <!-- Dropdown for selecting favorite planet -->
            <select id="planet" name="planet" required>
              <!-- Default empty option -->
              <option value="">Select One</option>
              <!-- Option for Mars -->
              <option>Mars</option>
              <!-- Option for Earth -->
              <option>Earth</option>
              <!-- Option for Jupiter -->
              <option>Jupiter</option>
              <!-- Option for Saturn -->
              <option>Saturn</option>
              <!-- Option for Venus -->
              <option>Venus</option>
              <!-- Option for Neptune -->
              <option>Neptune</option>
            </select>
            <!-- Placeholder for error message for planet selection -->
            <small class="error" id="err-planet"></small>
          </div>

          <!-- Creates a fieldset for mission role selection -->
          <fieldset class="card radio-group">
            <!-- Title for the radio button group -->
            <legend>Preferred Mission Role</legend>
            <!-- Radio button for Commander -->
            <label class="radio-item"><input type="radio" name="role" value="Commander" required> <span>Commander</span></label>
            <!-- Radio button for Pilot -->
            <label class="radio-item"><input type="radio" name="role" value="Pilot"> <span>Pilot</span></label>
            <!-- Radio button for Flight Engineer -->
            <label class="radio-item"><input type="radio" name="role" value="Flight Engineer"> <span>Flight Engineer</span></label>
            <!-- Placeholder for error message for role -->
            <small class="error" id="err-role"></small>
          </fieldset>

          <div>
            <!-- Label for trivia textarea -->
            <label for="trivia">Tell Us Why You Like Mars</label>
            <!-- Text area for applicants to describe their interest in Mars -->
            <textarea id="trivia" name="trivia" rows="4" required placeholder="Share at least fifty words about why Mars inspires you."></textarea>
            <!-- Placeholder for error message for trivia -->
            <small class="error" id="err-trivia"></small>
          </div>

          <!-- Section for confirmation checkbox -->
          <div class="consent">
            <!-- Checkbox confirming that the applicant’s answers are true -->
            <label><input id="agree" name="agree" type="checkbox" required> I Confirm That All Answers Are True</label>
            <!-- Placeholder for error message for checkbox -->
            <small class="error" id="err-agree"></small>
          </div>

          <div>
            <!-- Submit button for the application form -->
            <button class="button" type="submit">Apply</button>
          </div>
        </div>
        <!-- Ends the form-grid div -->
      </form>
      <!-- Ends the form -->
    </section>
    <!-- Ends the card section -->
  </main>
  <!-- Ends the main content section -->

  <!-- Links the JavaScript file with deferred loading -->
  <script src="script.js" defer></script>
</body>
<!-- Closes the body section -->

<!-- Closes the HTML document -->
</html>