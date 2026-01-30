<?php include "admin_nav.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users - Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', 'Poppins', sans-serif;}
body {background: #1f2937; color: #fff;}
.container {max-width: 1200px; margin: 30px auto; padding: 0 20px;}

/* Header */
.header {display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;}
.header h1 {font-size: 28px; display: flex; align-items: center; gap: 10px;}
.header h1 i {color: #3b82f6;}
.breadcrumb {font-size: 14px; color: #9ca3af; margin-top: 5px;}

/* Search */
.search-container {margin-bottom: 15px; display: flex; gap:10px; flex-wrap: wrap;}
.search-container input {padding: 8px 12px; border-radius: 6px; border: none; outline: none; font-size: 14px; width: 250px;}

/* Users Table */
.users-table {width: 100%; border-collapse: collapse; background: #111827; border-radius: 8px; overflow: hidden;}
.users-table th, .users-table td {padding: 12px 15px; text-align: left;}
.users-table th {background: #1f2937; font-weight: 600;}
.users-table tr {border-bottom: 1px solid #374151; transition: background 0.3s;}
.users-table tr:hover {background: #1e40af33;}

/* Badges */
.badge {padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 500; display: inline-block;}
.status-active {background: #22c55e; color: #fff;}
.status-inactive {background: #ef4444; color: #fff;}

/* Action Buttons */
.action-btn {background: #374151; color: #fff; border: none; padding: 6px 10px; border-radius: 6px; cursor: pointer; transition: 0.3s; margin-right: 5px;}
.action-btn i {margin-right: 4px;}
.delete:hover {background:red;}
.Update:hover {background:greenyellow;}

/* Modal styling */
.modal {display:none; position:fixed; z-index:1001; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.7); justify-content:center; align-items:center;}
.modal-content {background:#111827; padding:20px; border-radius:10px; width:90%; max-width:500px; position:relative;}
.modal-content h2 {margin-bottom:15px; color:#3b82f6;}
.modal-content label {display:block; margin-top:10px; font-size:14px;}
.modal-content input, .modal-content select {width:100%; padding:8px; margin-top:5px; border-radius:6px; border:none; outline:none; background:#1f2937; color:#fff;}
.modal-content button {margin-top:15px; width:100%;}
.modal .close {position:absolute; top:10px; right:15px; font-size:24px; cursor:pointer; color:#f87171;}

/* Responsive */
@media(max-width:768px){
  .search-container {flex-direction: column; align-items: flex-start;}
  .search-container input {width: 100%;}
  .users-table th, .users-table td {font-size: 14px; padding: 10px;}
}
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <div>
      <h1><i class="fas fa-users-cog"></i>Manage Users</h1>
      <div class="breadcrumb">Dashboard > Users > Manage Users</div>
    </div>
  </div>

  <!-- Search by Tracking ID or Name -->
  <div class="search-container">
    <input type="text" id="searchInput" placeholder="Search by Tracking ID or Name">
  </div>

  <!-- Users Table -->
  <table class="users-table">
    <thead>
      <tr>
        <th>Tracking ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <!-- Sample Data (non-admin users) -->
      <tr>
        <td>101</td>
        <td>John Doe</td>
        <td>john@example.com</td>
        <td>+92 300 1234567</td>
        <td><span class="badge status-active">Active</span></td>
        <td>
          <button class="action-btn Update"><i class="fas fa-edit"></i>Edit</button>
          <button class="action-btn delete" ><i class="fas fa-trash-alt"></i>Delete</button>
        </td>
      </tr>
      <tr>
        <td>102</td>
        <td>Jane Smith</td>
        <td>jane@example.com</td>
        <td>+92 300 7654321</td>
        <td><span class="badge status-inactive">Inactive</span></td>
        <td>
          <button class="action-btn Update"><i class="fas fa-edit"></i>Edit</button>
          <button class="action-btn delete"><i class="fas fa-trash-alt"></i>Delete</button>
        </td>
      </tr>
      <tr>
        <td>103</td>
        <td>Ali Khan</td>
        <td>ali@example.com</td>
        <td>+92 300 9876543</td>
        <td><span class="badge status-active">Active</span></td>
        <td>
          <button class="action-btn Update"><i class="fas fa-edit"></i>Edit</button>
          <button class="action-btn delete"><i class="fas fa-trash-alt"></i>Delete</button>
        </td>
      </tr>
      <!-- Add more rows as needed -->
    </tbody>
  </table>
</div>

<!-- Edit User Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close" id="editClose">&times;</span>
    <h2>Edit User</h2>
    <form id="editUserForm">
      <label>Tracking ID</label>
      <input type="text" id="editId" disabled>
      
      <label>Name</label>
      <input type="text" id="editName" required>
      
      <label>Email</label>
      <input type="email" id="editEmail" required>
      
      <label>Phone</label>
      <input type="text" id="editPhone" required>
      
      <label>Status</label>
      <select id="editStatus">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
      
      <button type="submit" class="action-btn">Update User</button>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <span class="close" id="deleteClose">&times;</span>
    <h2>Delete User</h2>
    <p>Are you sure you want to delete this user?</p>
    <button id="confirmDelete" class="action-btn">Yes, Delete</button>
    <button id="cancelDelete" class="action-btn" style="background:#ef4444;">Cancel</button>
  </div>
</div>

<script>
// Dual Search: Tracking ID or Name
const searchInput = document.getElementById("searchInput");
const tableBody = document.querySelector(".users-table tbody");

searchInput.addEventListener("input", () => {
  const value = searchInput.value.trim().toLowerCase();

  tableBody.querySelectorAll("tr").forEach(row => {
    const rowId = row.cells[0].innerText.toLowerCase();
    const rowName = row.cells[1].innerText.toLowerCase();
    const isAdmin = row.cells[1].innerText.toLowerCase().includes("admin");

    if (isAdmin) { 
      row.style.display = "none"; 
    } else if (value === "" || rowId.includes(value) || rowName.includes(value)) {
      row.style.display = "";
    } else {
      row.style.display = "none";
    }
  });
});

// Edit Modal
const editModal = document.getElementById("editModal");
const editClose = document.getElementById("editClose");
let currentEditRow = null;

document.querySelectorAll(".users-table .action-btn .fa-edit").forEach((btn)=>{
  btn.parentElement.addEventListener("click",()=>{
    currentEditRow = btn.closest("tr");
    document.getElementById("editId").value = currentEditRow.cells[0].innerText;
    document.getElementById("editName").value = currentEditRow.cells[1].innerText;
    document.getElementById("editEmail").value = currentEditRow.cells[2].innerText;
    document.getElementById("editPhone").value = currentEditRow.cells[3].innerText;
    document.getElementById("editStatus").value = currentEditRow.cells[4].innerText.toLowerCase();
    editModal.style.display = "flex";
  });
});

editClose.onclick = ()=>{ editModal.style.display="none"; }
window.onclick = (e)=>{ if(e.target==editModal) editModal.style.display="none"; }

document.getElementById("editUserForm").addEventListener("submit",(e)=>{
  e.preventDefault();
  currentEditRow.cells[1].innerText = document.getElementById("editName").value;
  currentEditRow.cells[2].innerText = document.getElementById("editEmail").value;
  currentEditRow.cells[3].innerText = document.getElementById("editPhone").value;
  currentEditRow.cells[4].innerHTML = `<span class="badge status-${document.getElementById("editStatus").value}">${document.getElementById("editStatus").value.charAt(0).toUpperCase() + document.getElementById("editStatus").value.slice(1)}</span>`;
  editModal.style.display = "none";
});

// Delete Modal
const deleteModal = document.getElementById("deleteModal");
const deleteClose = document.getElementById("deleteClose");
const cancelDelete = document.getElementById("cancelDelete");
let currentDeleteRow = null;

document.querySelectorAll(".users-table .action-btn .fa-trash-alt").forEach((btn)=>{
  btn.parentElement.addEventListener("click",()=>{
    currentDeleteRow = btn.closest("tr");
    deleteModal.style.display = "flex";
  });
});

deleteClose.onclick = cancelDelete.onclick = ()=>{ deleteModal.style.display="none"; }

document.getElementById("confirmDelete").addEventListener("click",()=>{
  currentDeleteRow.remove();
  deleteModal.style.display = "none";
});
</script>
</body>
</html>
