    // Dark mode toggle script
    const toggleBtn = document.querySelector('.dark-mode-toggle');
    toggleBtn.addEventListener('click', () => {
      document.body.classList.toggle('dark-mode');
      
      // Optional: change icon based on mode
      if(document.body.classList.contains('dark-mode')){
        toggleBtn.textContent = '☀️'; // Sun icon for light mode toggle
      } else {
        toggleBtn.textContent = '🌙'; // Moon icon for dark mode toggle
      }
    });


  // Authentication popup
    // Elements
const modal = document.getElementById("authModal");
const userIcon = document.querySelector(".user-icon-button");
const closeModal = document.getElementById("closeModal");
const loginTab = document.getElementById("loginTab");
const signupTab = document.getElementById("signupTab");
const loginForm = document.getElementById("loginForm");
const signupForm = document.getElementById("signupForm");

// Show modal on icon click
userIcon.addEventListener("click", () => {
  modal.style.display = "block";
  showLogin(); // Always open on login first
});

// Close modal
closeModal.addEventListener("click", () => {
  modal.style.display = "none";
});

// Close modal if clicking outside
window.addEventListener("click", (e) => {
  if (e.target === modal) {
    modal.style.display = "none";
  }
});

// Tab switching
loginTab.addEventListener("click", showLogin);
signupTab.addEventListener("click", showSignup);

function showLogin() {
  loginForm.classList.add("active");
  signupForm.classList.remove("active");
  loginTab.classList.add("active");
  signupTab.classList.remove("active");
}

function showSignup() {
  signupForm.classList.add("active");
  loginForm.classList.remove("active");
  signupTab.classList.add("active");
  loginTab.classList.remove("active");
}
  // Authentication popup complted






    // Password visible invisible mode
document.addEventListener("DOMContentLoaded", () => {
  const togglePassword = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('loginPassword');

  togglePassword.addEventListener('click', () => {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);

    // Toggle emoji icon
    togglePassword.textContent = type === 'password' ? '🙈' : '👁️';
  });
});
  // Password visible invisible mode completed















