<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visitor Registration</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      color: #1a1f36;
      font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica Neue, Ubuntu, sans-serif;
    }

    body {
      background-color: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      position: relative;
    }

    .registration-form {
      min-height: 44px;
      margin: 10px 0;
      width: 100%;
      line-height: 28px;
      max-width: 448px;
      padding: 50px;
      background-color: white;
      border-radius: 8px;
      box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
      
    }

    .logo {
      text-align: center;
      margin-bottom: 20px;
    }

    .logo img {
      max-width: 100px;
    }

    h2 {
      text-align: center;
      margin-bottom: 10px;
    }

    input {
      width: 100%;
      font-size: 16px;
      padding: 8px 10px;
      margin: 8px 0;
      border: 1px solid #ddd;
      border-radius: 6px;
      outline: none;
      transition: border-color 0.2s;
      
    }

    input:focus {
      border-color: #5469d4;
      box-shadow: 0 0 0 2px rgba(84, 105, 212, 0.2);
    }

    .checkbox-container {
      display: flex;
      align-items: center;
      margin: 2px 0;
      font-size: 12px;
    }

    .checkbox-container {
  display: flex;
  align-items: center;
}

.checkbox-container input[type="checkbox"] {
  width: 12px;
  height: 12px;
  margin-right: 8px;
  border: 1px solid #ccc;
  border-radius: 3px;
  outline: none;
  cursor: pointer;
  appearance: none;
  transition: all 0.2s ease;
  background-color: #fff;
  position: relative;
}

.checkbox-container input[type="checkbox"]:checked {
  background-color: #5469d4;
  border-color: #5469d4;
}

.checkbox-container input[type="checkbox"]:checked::after {
  content: "✔"; /* Unicode or custom symbol for checkmark */
  font-size: 10px;
  color: #fff;
  position: absolute;
  top: 1px;
  left: 1px;
  right: 1px;
  bottom: 1px;
  display: flex;
  justify-content: center;
  align-items: center;
}

.checkbox-container label a {
  color: #5469d4;
  text-decoration: none;
  font-size: 12px;
}

    button {
      width: 100%;
      padding: 10px;
      background-color: #5469d4;
      color: #fff;
      font-weight: 600;
      border: none;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #3b57a5;
    }

    .action-buttons {
      text-align: center;
      margin-top: 10px;
    }

    .action-buttons a {
      text-decoration: none;
      font-size: 12px;
      color: white;
      background-color: #5469d4;
      padding: 6px 10px;
      border-radius: 6px;
      font-weight: 600;
      display: inline-block;
      width: 48%;
      text-align: center;
    }

    .action-buttons a:hover {
      background-color: #3b57a5;
    }
   

    .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.8);
    justify-content: center;
    align-items: center;
    z-index: 1001;
    font-family: 'Arial', sans-serif;
    animation: fadeIn 0.3s ease-out;
  }

  .modal-content {
    background-color: #ffffff;
    padding: 40px;
    border-radius: 12px;
    width: 90%;
    max-width: 450px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    font-size: 16px;
    line-height: 1.6;
    color: #333;
    animation: slideUp 0.4s ease-out;
    max-height: 80vh;  /* Set max height for the modal */
    overflow-y: auto;  /* Enable scrolling when content overflows */
  }

  /* Modal title */
  .modal-content h3 {
    text-align: center;
    font-size: 26px;
    color: #2c3e50;
    margin-bottom: 20px;
    font-weight: 600;
  }

  /* Section Title */
  .modal-content h4 {
    font-size: 18px;
    color: #5469d4;
    margin-bottom: 15px;
    border-bottom: 2px solid #5469d4;
    padding-bottom: 5px;
    margin-top: 15px;
  }

  /* Section content */
  .modal-content p,
  .modal-content ul {
    font-size: 16px;
    color: #555;
    margin-bottom: 15px;
  }

  .modal-content ul {
    margin-left: 20px;
    list-style: disc;
  }

  .modal-content ul li {
    margin-bottom: 10px;
  }

  /* Button styling */
  .close-btn {
    display: inline-block;
    padding: 12px 25px;
    background-color: #5469d4;
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    text-align: center;
    margin-top: 20px;
    transition: background-color 0.3s ease;
  }

  .close-btn:hover {
    background-color: #3b57a5;
  }

  /* Modal fadeIn animation */
  @keyframes fadeIn {
    0% {
      opacity: 0;
    }
    100% {
      opacity: 1;
    }
  }

  /* Modal slideUp animation */
  @keyframes slideUp {
    0% {
      transform: translateY(20px);
    }
    100% {
      transform: translateY(0);
    }
  }

  /* Enhanced Section Icon */
  .section-icon {
    margin-right: 8px;
    font-size: 18px;
  }


  </style>
</head>
<body>
  <!-- Modal for User Agreement -->
  <div id="userAgreementModal" class="modal">
    <div class="modal-content">
      <h3>User Agreement</h3>
      <p>
      By submitting your full name and email address, you consent to being contacted by us in the event of any emergencies or incidents during your visit. Your personal information will be handled with the utmost care and will not be shared with any third parties, except in situations where it is necessary for safety or legal reasons. This information will be used exclusively for communication related to your visit, including incident response, emergency notifications, and any follow-up actions required. By agreeing to this, you confirm that you will adhere to all safety protocols and guidelines during your visit to ensure a secure and efficient experience.
      </p>
      <button class="close-btn" id="closeUserAgreement">Close</button>
    </div>
  </div>

  <!-- Modal for Privacy Policy -->
  <div id="privacyPolicyModal" class="modal">
    <div class="modal-content">
    <h3>Privacy Policy<h3>
      <p><strong>     Effective Date:</strong> 12/17/2024</p>

      <h4><span class="section-icon">🔒</span> 1. Information We Collect</h4>
      <p>When you register as a visitor, we collect the following personal information:</p>
      <ul>
        <li><strong>Full Name:</strong> This allows us to identify you during your visit and for communication purposes.</li>
        <li><strong>Email Address:</strong> This is used for contacting you in case of any incidents, emergencies, or necessary follow-up actions during your visit.</li>
      </ul>

      <h4><span class="section-icon">📬</span> 2. How We Use Your Information</h4>
      <p>We use the information we collect for the following purposes:</p>
      <ul>
        <li><strong>Incident Contact:</strong> In the event of an emergency or incident during your visit, we may use your email and full name to contact you.</li>
        <li><strong>Communication:</strong> We may contact you regarding important updates related to your visit, including any safety protocols or emergency instructions.</li>
        <li><strong>Improvement of Services:</strong> We may use aggregated data to improve our services, ensuring a safe and secure environment for all visitors.</li>
      </ul>

      <h4><span class="section-icon">🔐</span> 3. Data Security</h4>
      <p>We take the security of your personal information seriously and implement reasonable measures to protect it from unauthorized access, disclosure, alteration, or destruction. This includes using secure connections and encryption when processing your data.</p>

      <h4><span class="section-icon">⏳</span> 4. Data Retention</h4>
      <p>We retain visit records for a period of three (3) months from the date of your visit. Personal information will be securely deleted after six (6) months of inactivity since last visit.</p>


      <h4><span class="section-icon">🚫</span> 5. Third-Party Disclosure</h4>
      <p>We do not sell, trade, or otherwise share your personal information with third parties, except when necessary to comply with legal obligations, protect our rights, or in the event of an emergency where your contact details are required to ensure your safety.</p>

      <h4><span class="section-icon">⚖️</span> 6. Your Rights</h4>
      <p>You have the right to access, correct, or delete your personal information. If you wish to exercise any of these rights or have any concerns about how your data is being handled, we may contact you using the contact information you provided in Section 8.</p>

      <h4><span class="section-icon">🔄</span> 7. Changes to This Privacy Policy</h4>
      <p>We may update this Privacy Policy from time to time. Any changes will be reflected on this page, and we will update the "Effective Date" at the top of the policy. We encourage you to review this policy periodically to stay informed about how we are protecting your information.</p>

      <h4><span class="section-icon">📞</span> 8. Contact Us</h4>
      <p>If you have any questions or concerns about this Privacy Policy, please contact us at:</p>
      <ul>
        <li><strong>Visit.Place</strong></li>
        <li>Email: <a href="mailto:Visit.Place@gmail.com">Visit.Place@gmail.com</a></li>
        <li>Phone: sample number</li>
        <li>Address: Barangay City Sample Place</li>
      </ul>
      <button class="close-btn" id="closePrivacyPolicy">Close</button>
    </div>
  </div>
   <!-- Registration Error -->
  <div id="emailUsernameExistModal" class="modal">
    <div class="modal-content">
      <h3><span class="section-icon">⚠️</span> Error</h3>
      <p>The email or username you entered is already in use. Please try again with a different email or username.</p>
      <button class="close-btn" id="closeEmailUsernameExist">Close</button>
    </div>
  </div>

  <!-- Registration Successful -->
<div id="registrationSuccessModal" class="modal">
  <div class="modal-content">
    <h3><span class="section-icon">✅</span> Registration Successful</h3>
    <p>Your registration was completed successfully! You can now log in.</p>
    <button class="close-btn" id="closeRegistrationSuccess">Close</button>
  </div>
</div>


 <!-- Registration Form -->
 <div class="registration-form">
    <div class="logo">
      <img src="https://upload.wikimedia.org/wikipedia/commons/5/51/IBM_logo.svg" alt="IBM Logo">
    </div>
    <h2>Visitor Registration</h2>
    <form method="POST" action="register.php">
      <input type="text" name="fullName" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirmPassword" placeholder="Confirm Password" required>

   <!-- Terms and Conditions Checkbox -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p id="modalMessage"></p>
        </div>
    </div> 

      <!-- Terms and Conditions Checkbox -->
      <div class="checkbox-container">
        <input type="checkbox" id="termsCheckbox" required>
        <label for="termsCheckbox">
          I agree to the <a href="#" id="openUserAgreement">User Agreement</a> and the <a href="#" id="openPrivacyPolicy">Privacy Policy</a>.
        </label>
      </div>

      <div id="passwordMismatchModal" class="modal">
    <div class="modal-content">
      <h3><span class="section-icon">⚠️</span> Error</h3>
      <p>The passwords you entered do not match. Please check and try again.</p>
      <button class="close-btn" id="closePasswordMismatch">Close</button>
    </div>
  </div>

      <button type="submit">Register</button>
    </form>
    <div class="action-buttons">
      <a href="login.php">Login here</a>
    </div>
  </div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    // Modal handling functions
    const openUserAgreement = document.getElementById('openUserAgreement');
    const openPrivacyPolicy = document.getElementById('openPrivacyPolicy');
    const userAgreementModal = document.getElementById('userAgreementModal');
    const privacyPolicyModal = document.getElementById('privacyPolicyModal');
    const emailUsernameExistModal = document.getElementById('emailUsernameExistModal');
    const closeUserAgreement = document.getElementById('closeUserAgreement');
    const closePrivacyPolicy = document.getElementById('closePrivacyPolicy');
    const closeEmailUsernameExist = document.getElementById('closeEmailUsernameExist');

    // Open modals
    openUserAgreement.addEventListener('click', (event) => {
      event.preventDefault();
      userAgreementModal.style.display = 'flex';
    });

    openPrivacyPolicy.addEventListener('click', (event) => {
      event.preventDefault();
      privacyPolicyModal.style.display = 'flex';
    });

    // Close modals
    closeUserAgreement.addEventListener('click', () => {
      userAgreementModal.style.display = 'none';
    });

    closePrivacyPolicy.addEventListener('click', () => {
      privacyPolicyModal.style.display = 'none';
    });

    closeEmailUsernameExist.addEventListener('click', () => {
      event.preventDefault();
      emailUsernameExistModal.style.display = 'none';
    });

    // Close modal when clicking outside of the modal content
    window.addEventListener('click', (event) => {
      if (event.target === userAgreementModal) {
        event.preventDefault();
        userAgreementModal.style.display = 'none';
      }
      if (event.target === privacyPolicyModal) {
        event.preventDefault();
        privacyPolicyModal.style.display = 'none';
      }
      if (event.target === emailUsernameExistModal) {
        event.preventDefault();
        emailUsernameExistModal.style.display = 'none';
      }
    });

    // Registration Successful Modal Handling
const registrationSuccessModal = document.getElementById('registrationSuccessModal');
const closeRegistrationSuccess = document.getElementById('closeRegistrationSuccess');

// Function to show the success modal
function showRegistrationSuccessModal() {
    registrationSuccessModal.style.display = 'flex';
}

// Close the modal when the button is clicked
closeRegistrationSuccess.addEventListener('click', () => {
    registrationSuccessModal.style.display = 'none';
});

// Close the modal when clicking outside the modal content
window.addEventListener('click', (event) => {
    if (event.target === registrationSuccessModal) {
        registrationSuccessModal.style.display = 'none';
    }
});

    const passwordMismatchModal = document.getElementById('passwordMismatchModal');
    const closePasswordMismatch = document.getElementById('closePasswordMismatch');
    const registrationForm = document.getElementById('registrationForm');

    // Show modal if passwords don't match
    function checkPasswordMatch(event) {
      const password = registrationForm.password.value;
      const confirmPassword = registrationForm.confirmPassword.value;

      if (password !== confirmPassword) {
        event.preventDefault(); // Prevent form submission
        passwordMismatchModal.style.display = 'flex'; // Show the error modal
      }
    }

    // Close modal
    closePasswordMismatch.addEventListener('click', () => {
      passwordMismatchModal.style.display = 'none';
    });

    // Add event listener to form to check passwords before submission
    registrationForm.addEventListener('submit', checkPasswordMatch);

    // Close modal when clicking outside of it
    window.addEventListener('click', (event) => {
      if (event.target === passwordMismatchModal) {
        passwordMismatchModal.style.display = 'none';
      }
    });
</script>

</body>
</html>