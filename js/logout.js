// Elements
const logoutBtn = document.querySelector('.user-icon-button');
const logoutPopup = document.getElementById('logoutPopup');
const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
const cancelLogoutBtn = document.getElementById('cancelLogoutBtn');

// Show popup
logoutBtn.addEventListener('click', () => {
  logoutPopup.style.display = 'flex';
});

// Confirm logout
confirmLogoutBtn.addEventListener('click', () => {
  // Redirect to logout page or run logout logic
  window.location.href = '../index.php';
});

// Cancel logout
cancelLogoutBtn.addEventListener('click', () => {
  logoutPopup.style.display = 'none';
});












