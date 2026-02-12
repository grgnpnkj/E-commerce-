const categoryBtn = document.querySelector("#categoryBtn");
const categoryPopup = document.querySelector("#categoryPopup");
const closeBtn = document.querySelector("#closeCategoryPopup");

categoryBtn.addEventListener("click", () => {
    categoryPopup.style.display = "flex";
});

closeBtn.addEventListener("click", () => {
    categoryPopup.style.display = "none";
});


















document.addEventListener('DOMContentLoaded', function() {
  // Get modal elements
  const editModal = document.getElementById('editModal');
  const deleteModal = document.getElementById('deleteModal');

  // Buttons
  const editButtons = document.querySelectorAll('.edit-btn');
  const deleteButtons = document.querySelectorAll('.delete-btn');

  // Close buttons
  document.getElementById('editClose').onclick = () => editModal.style.display = 'none';
  document.getElementById('deleteClose').onclick = () => deleteModal.style.display = 'none';
  document.getElementById('cancelDelete').onclick = () => deleteModal.style.display = 'none';

  // Edit button click
  editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('editCategoryId').value = btn.dataset.id;
      document.getElementById('editCategoryName').value = btn.dataset.name;
      editModal.style.display = 'block';
    });
  });

  // Delete button click
  deleteButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('deleteCategoryId').value = btn.dataset.id;
      deleteModal.style.display = 'block';
    });
  });

  // Click outside modal to close
  window.addEventListener('click', function(e) {
    if (e.target == editModal) editModal.style.display = 'none';
    if (e.target == deleteModal) deleteModal.style.display = 'none';
  });
});




// Open Edit Modal
document.querySelectorAll('.edit-btn').forEach(button => {
  button.addEventListener('click', () => {
    document.getElementById('editCategoryId').value = button.dataset.id;
    document.getElementById('editCategoryName').value = button.dataset.name;
    document.getElementById('editModal').style.display = 'block';
  });
});

// Close Edit Modal
document.getElementById('editClose').addEventListener('click', () => {
  document.getElementById('editModal').style.display = 'none';
});




// Open Delete Modal
document.querySelectorAll('.delete-btn').forEach(button => {
  button.addEventListener('click', () => {
    document.getElementById('deleteCategoryId').value = button.dataset.id;
    document.getElementById('deleteModal').style.display = 'block';
  });
});

// Close Delete Modal
document.getElementById('deleteClose').addEventListener('click', () => {
  document.getElementById('deleteModal').style.display = 'none';
});

document.getElementById('cancelDelete').addEventListener('click', () => {
  document.getElementById('deleteModal').style.display = 'none';
});
