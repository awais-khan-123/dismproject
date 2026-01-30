<?php 
session_start();
include "admin_nav.php"; 

$conn = mysqli_connect("localhost","root","","eproject_db");
if(!$conn){ die("DB Connection failed: ".mysqli_connect_error()); }

/* ---------- INSERT QUERY ---------- */
if(isset($_POST['add'])){
  $name = $_POST['agent_name'];
  $email = $_POST['agent_email'];
  $phone = $_POST['agent_phone'];
  $password = $_POST['agent_password'];
  $status = $_POST['agent_status'];

  $sql = "INSERT INTO agents (agent_name, agent_email, agent_phone, agent_password, agent_status) 
          VALUES ('$name','$email','$phone','$password','$status')";
  if(mysqli_query($conn,$sql)){
    $_SESSION['msg'] = ["type"=>"success", "text"=>"Agent added successfully."];
  }else{
    if(strpos(mysqli_error($conn), "Duplicate entry") !== false){
        $_SESSION['msg'] = ["type"=>"error", "text"=>"Duplicate entry! This email or password already exists."];
    } else {
        $_SESSION['msg'] = ["type"=>"error", "text"=>"Insert Error: ".mysqli_error($conn)];
    }
  }
  header("Location: agent.php"); exit();
}

/* ---------- DELETE QUERY ---------- */
if(isset($_POST['delete'])){
  $id = $_POST['id'];
  $sql = "DELETE FROM agents WHERE id='$id'";
  if(mysqli_query($conn,$sql)){
    $_SESSION['msg'] = ["type"=>"success", "text"=>"Agent deleted successfully."];
  }else{
    $_SESSION['msg'] = ["type"=>"error", "text"=>"Delete Error: ".mysqli_error($conn)];
  }
  header("Location: agent.php"); exit();
}

/* ---------- UPDATE QUERY ---------- */
if(isset($_POST['update'])){
  $id = $_POST['id'];
  $name = $_POST['agent_name'];
  $email = $_POST['agent_email'];
  $phone = $_POST['agent_phone'];
  $password = $_POST['agent_password'];
  $status = $_POST['agent_status'];

  $sql = "UPDATE agents 
          SET agent_name='$name', agent_email='$email', agent_phone='$phone', agent_password='$password', agent_status='$status' 
          WHERE id='$id'";
  if(mysqli_query($conn,$sql)){
    $_SESSION['msg'] = ["type"=>"success", "text"=>"Agent updated successfully."];
  }else{
    if(strpos(mysqli_error($conn), "Duplicate entry") !== false){
        $_SESSION['msg'] = ["type"=>"error", "text"=>"Duplicate entry! This email or phone already exists."];
    } else {
        $_SESSION['msg'] = ["type"=>"error", "text"=>"Update Error: ".mysqli_error($conn)];
    }
  }
  header("Location: agent.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Agents - Admin Panel</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {margin:0; padding:0; box-sizing:border-box; font-family: 'Inter','Poppins',sans-serif;}
    body {background:#1f2937; color:#fff;}
    .container {max-width:1200px; margin:30px auto; padding:0 20px;}

    .header {display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;}
    .header h1 {font-size:28px; display:flex; align-items:center; gap:10px;}
    .header h1 i {color:#3b82f6;}
    .breadcrumb {font-size:14px; color:#9ca3af; margin-top:5px;}
    .add-btn {background:#3b82f6; border:none; padding:8px 14px; border-radius:6px; color:#fff; cursor:pointer; transition:.3s;}
    .add-btn:hover {background:#2563eb;}

    .msg-box {padding:12px; margin-bottom:15px; border-radius:6px; font-size:14px; animation: fadeIn .5s;}
    .msg-success {background:#065f46; color:#d1fae5; border:1px solid #10b981;}
    .msg-error {background:#7f1d1d; color:#fecaca; border:1px solid #ef4444;}
    @keyframes fadeIn {from{opacity:0;} to{opacity:1;}}

    .agents-table {width:100%; border-collapse:collapse; background:#111827; border-radius:8px; overflow:hidden;}
    .agents-table th, .agents-table td {padding:12px 15px; text-align:left;}
    .agents-table th {background:#1f2937; font-weight:600;}
    .agents-table tr {border-bottom:1px solid #374151; transition:background .3s;}
    .agents-table tr:hover {background:#1e40af33;}

    .action-btn {background:#374151; color:#fff; border:none; padding:6px 10px; border-radius:6px; cursor:pointer; transition:.3s; margin-right:5px;}
    .action-btn:hover {background:#3b82f6;}

    .modal {display:none; position:fixed; z-index:1001; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.7); justify-content:center; align-items:center;}
    .modal-content {background:#111827; padding:20px; border-radius:10px; width:90%; max-width:500px; position:relative;}
    .modal-content h2 {margin-bottom:15px; color:#3b82f6;}
    .modal-content label {display:block; margin-top:10px; font-size:14px;}
    .modal-content input, .modal-content select {
      width:100%; padding:8px; margin-top:5px; border-radius:6px;
      border:none; outline:none; background:#1f2937; color:#fff;
    }
    .modal-content button {margin-top:15px; width:100%;}
    .modal .close {position:absolute; top:10px; right:15px; font-size:24px; cursor:pointer; color:#f87171;}
  </style>
</head>
<body>
<div class="container">

  <!-- Success/Error Message -->
  <?php 
  if(isset($_SESSION['msg'])){
      $type = $_SESSION['msg']['type']=="success" ? "msg-success" : "msg-error";
      echo "<div class='msg-box $type' id='msgBox'>".$_SESSION['msg']['text']."</div>";
      unset($_SESSION['msg']);
  }
  ?>

  <div class="header">
    <div>
      <h1><i class="fas fa-user-tie"></i>Manage Agents</h1>
      <div class="breadcrumb">Dashboard > Agents > Manage Agents</div>
    </div>
    <button class="add-btn" id="openAddModal"><i class="fas fa-plus"></i> Add Agent</button>
  </div>

  <!-- Agents Table -->
  <table class="agents-table">
    <thead>
      <tr>
        <th>Agent ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Password</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = mysqli_query($conn,"SELECT * FROM agents ORDER BY id DESC");
      if(mysqli_num_rows($res)>0){
        while($row=mysqli_fetch_assoc($res)){
          echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['agent_name']}</td>
            <td>{$row['agent_email']}</td>
            <td>{$row['agent_phone']}</td>
            <td>******</td>
            <td>{$row['agent_status']}</td>
            <td>
              <!-- Edit Button -->
              <button class='action-btn' onclick=\"openEditModal('{$row['id']}','{$row['agent_name']}','{$row['agent_email']}','{$row['agent_phone']}','{$row['agent_password']}','{$row['agent_status']}')\">
                <i class='fas fa-edit'></i>Edit
              </button>
              <!-- Delete Form -->
              <form method='POST' style='display:inline;'>
                <input type='hidden' name='id' value='{$row['id']}'>
                <button type='submit' name='delete' class='action-btn' onclick=\"return confirm('Delete this agent?')\"><i class='fas fa-trash-alt'></i>Delete</button>
              </form>
            </td>
          </tr>";
        }
      }
      ?>
    </tbody>
  </table>
</div>

<!-- Add Agent Modal -->
<div id="addAgentModal" class="modal">
  <div class="modal-content">
    <span class="close" id="closeAddModal">&times;</span>
    <h2>Add New Agent</h2>
    <form method="POST">
      <label>Name</label>
      <input type="text" name="agent_name" required>
      <label>Email</label>
      <input type="email" name="agent_email" required>
      <label>Phone</label>
      <input type="text" name="agent_phone" required>
      <label>Password</label>
      <input type="password" name="agent_password" required>
      <label>Status</label>
      <select name="agent_status">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
      <button type="submit" class="action-btn" name="add">Save Agent</button>
    </form>
  </div>
</div>

<!-- Edit Agent Modal -->
<div id="editAgentModal" class="modal">
  <div class="modal-content">
    <span class="close" id="closeEditModal">&times;</span>
    <h2>Edit Agent</h2>
    <form method="POST">
      <input type="hidden" name="id" id="edit_id">
      <label>Name</label>
      <input type="text" name="agent_name" id="edit_name" required>
      <label>Email</label>
      <input type="email" name="agent_email" id="edit_email" required>
      <label>Phone</label>
      <input type="text" name="agent_phone" id="edit_phone" required>
      <label>Password</label>
      <input type="text" name="agent_password" id="edit_password" required>
      <label>Status</label>
      <select name="agent_status" id="edit_status">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
      <button type="submit" class="action-btn" name="update">Update Agent</button>
    </form>
  </div>
</div>

<script>
const addModal = document.getElementById("addAgentModal");
const editModal = document.getElementById("editAgentModal");
document.getElementById("openAddModal").onclick = ()=> addModal.style.display="flex";
document.getElementById("closeAddModal").onclick = ()=> addModal.style.display="none";
document.getElementById("closeEditModal").onclick = ()=> editModal.style.display="none";
window.onclick = (e)=>{ if(e.target==addModal) addModal.style.display="none"; if(e.target==editModal) editModal.style.display="none"; }

function openEditModal(id,name,email,phone,password,status){
  document.getElementById("edit_id").value = id;
  document.getElementById("edit_name").value = name;
  document.getElementById("edit_email").value = email;
  document.getElementById("edit_phone").value = phone;
  document.getElementById("edit_password").value = password;
  document.getElementById("edit_status").value = status;
  editModal.style.display="flex";
}

// Auto hide success/error message
setTimeout(()=>{
  let msgBox=document.getElementById("msgBox");
  if(msgBox){ msgBox.style.display="none"; }
},3000);
</script>
<?php mysqli_close($conn); ?>
</body>
</html>
