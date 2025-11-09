document.addEventListener('DOMContentLoaded', () => { // Waits until the DOM is fully loaded, then runs this function
  const form = document.getElementById('pilotForm'); // Gets the form element by its ID
  if (!form) return; // Stops if the form is not on the page

  const show = (id, msg) => { // Defines a helper to show or hide an error message
    const el = document.getElementById(id); // Gets the target error element by its ID
    if (el) { // Checks that the element exists
      el.textContent = msg; // Sets the error text
      el.style.display = msg ? 'block' : 'none'; // Shows it if there is a message, hides it if not
    } // Ends the existence check
  }; // Ends the show helper

  const clear = () => { // Defines a helper to clear all error messages
    document.querySelectorAll('small.error').forEach(n => { // Selects all error elements and loops through them
      n.textContent = ''; // Clears the text content
      n.style.display = 'none'; // Hides the element
    }); // Ends the loop
  }; // Ends the clear helper

  const toTitleCase = s => { // Converts a string to title case while keeping spaces
    return s // Returns the transformed string
      .split(' ') // Splits the string into words by spaces
      .map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()) // Capitalizes the first letter and lowers the rest
      .join(' '); // Joins the words back with spaces
  }; // Ends the toTitleCase function

  const countWords = s => s.trim().split(/\s+/).filter(Boolean).length; // Counts words by trimming and splitting on whitespace

  const validate = () => { // Starts the form validation function
    clear(); // Clears any previous errors
    let ok = true; // Assumes the form is valid at the start

    const fullName = document.getElementById('fullName'); // Gets the full name input
    if (!fullName.value.trim() || fullName.value.trim().length < 2) { // Checks that the name is present and long enough
      show('err-fullName', 'Please enter your full name.'); // Shows an error for full name
      ok = false; // Marks the form as invalid
    } // Ends the full name check

    const email = document.getElementById('email'); // Gets the email input
    if (!email.value.trim() || !email.checkValidity()) { // Checks that the email is present and valid
      show('err-email', 'Please enter a valid email address.'); // Shows an error for email
      ok = false; // Marks the form as invalid
    } // Ends the email check

    const age = document.getElementById('age'); // Gets the age input
    const ageNum = Number(age.value); // Converts the age to a number
    if (!age.value || isNaN(ageNum) || ageNum < 21 || ageNum > 65) { // Validates the age range and number
      show('err-age', 'Age must be between 21 and 65.'); // Shows an error for age
      ok = false; // Marks the form as invalid
    } // Ends the age check

    const hours = document.getElementById('hours'); // Gets the flight hours input
    const hoursNum = Number(hours.value); // Converts the hours to a number
    if (!hours.value || isNaN(hoursNum) || hoursNum < 500) { // Validates the minimum flight hours
      show('err-hours', 'You must have at least 500 flight hours.'); // Shows an error for hours
      ok = false; // Marks the form as invalid
    } // Ends the hours check

    const license = document.getElementById('licenseId'); // Gets the license ID input
    if (!/^MP\d{6}$/.test(license.value.trim())) { // Validates the license format MP followed by six digits
      show('err-licenseId', 'License format should be MP followed by six digits.'); // Shows an error for license
      ok = false; // Marks the form as invalid
    } // Ends the license check

    const start = document.getElementById('startDate'); // Gets the start date input
    if (!start.value) { // Checks that a date was chosen
      show('err-startDate', 'Please choose a start date.'); // Shows an error for start date
      ok = false; // Marks the form as invalid
    } else { // If a date exists, validate it is not in the past
      const today = new Date(); // Gets the current date
      today.setHours(0, 0, 0, 0); // Sets time to midnight for a fair comparison
      const picked = new Date(start.value); // Converts the chosen date to a Date object
      if (picked < today) { // Checks if the chosen date is earlier than today
        show('err-startDate', 'Start date cannot be in the past.'); // Shows an error if the date is past
        ok = false; // Marks the form as invalid
      } // Ends the past date check
    } // Ends the start date validation

    const planet = document.getElementById('planet'); // Gets the planet select input
    if (!planet.value) { // Checks that a planet was selected
      show('err-planet', 'Please select your favorite planet.'); // Shows an error for planet
      ok = false; // Marks the form as invalid
    } // Ends the planet check

    const role = document.querySelector('input[name="role"]:checked'); // Gets the selected mission role radio
    if (!role) { // Checks that a role was chosen
      show('err-role', 'Please choose a mission role.'); // Shows an error for role
      ok = false; // Marks the form as invalid
    } // Ends the role check

    const trivia = document.getElementById('trivia'); // Gets the trivia textarea
    if (countWords(trivia.value) < 50) { // Ensures at least fifty words were written
      show('err-trivia', 'Please write at least fifty words about why you like Mars.'); // Shows an error for trivia
      ok = false; // Marks the form as invalid
    } // Ends the trivia check

    const agree = document.getElementById('agree'); // Gets the agreement checkbox
    if (!agree.checked) { // Checks that the user confirmed the answers
      show('err-agree', 'You must confirm your answers are true.'); // Shows an error for agreement
      ok = false; // Marks the form as invalid
    } // Ends the agreement check

    return ok; // Returns the final validation result
  }; // Ends the validate function

  const nameInput = document.getElementById('fullName'); // Gets the full name input for formatting
  if (nameInput) { // Checks that the input exists
    nameInput.addEventListener('blur', () => { // Runs when the input loses focus
      nameInput.value = toTitleCase(nameInput.value); // Formats the name to title case
    }); // Ends the blur handler
  } // Ends the existence check for the name input

  form.addEventListener('submit', e => { // Listens for the form submit event
    if (!validate()) e.preventDefault(); // Prevents submission if validation fails
  }); // Ends the submit handler
}); // Ends the DOMContentLoaded listener
