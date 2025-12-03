// CONTACT FORM VALIDATION
const contactForm = document.getElementById('contactForm');

if (contactForm) {
  const nameInput = document.getElementById('name');
  const emailInput = document.getElementById('email');
  const messageInput = document.getElementById('message');

  contactForm.addEventListener('submit', (e) => {
    let valid = true;

    // Reset previous errors
    document.querySelectorAll('.error').forEach(el => el.textContent = '');

    // Validate name
    if (nameInput.value.trim().length < 2) {
      document.getElementById('nameError').textContent = 'Please enter your full name.';
      valid = false;
    }

    // Validate email
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!emailPattern.test(emailInput.value.trim())) {
      document.getElementById('emailError').textContent = 'Please enter a valid email.';
      valid = false;
    }

    // Validate message
    if (messageInput.value.trim().length < 10) {
      document.getElementById('messageError').textContent = 'Message must be at least 10 characters.';
      valid = false;
    }

    if (!valid) {
      e.preventDefault();
    } else {
      alert('Form submitted successfully!');
      contactForm.reset();
    }
  });
}

// REGISTRATION FORM VALIDATION
const registrationForm = document.getElementById('registrationForm');

if (registrationForm) {
  registrationForm.addEventListener('submit', (e) => {
    e.preventDefault(); 

    
    document.querySelectorAll('.error').forEach(err => err.textContent = '');

    
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    let valid = true;

    
    if (username.length < 3) {
      document.getElementById('usernameError').textContent = 'Username must be at least 3 characters long.';
      valid = false;
    }

    
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;
    if (!emailPattern.test(email)) {
      document.getElementById('emailError').textContent = 'Please enter a valid email.';
      valid = false;
    }

    
    if (password.length < 6) {
      document.getElementById('passwordError').textContent = 'Password must be at least 6 characters.';
      valid = false;
    }

    
    if (password !== confirmPassword) {
      document.getElementById('confirmPasswordError').textContent = 'Passwords do not match.';
      valid = false;
    }

    if (valid) {
      alert('✅ Registration successful!');
      registrationForm.reset();
    }
  });
}
