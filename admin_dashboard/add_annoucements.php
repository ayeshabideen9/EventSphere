<?php
include("header.php");
include "../db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role']; 
    $target = $_POST['target']; 
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);

    if ($target == "all") {
        $res = mysqli_query($conn, "SELECT user_id FROM users WHERE role='$role'");
        if (mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                $user_id = (int) $row['user_id'];
                mysqli_query(
                    $conn,
                    "INSERT INTO notifications (user_id, title, message, type, is_read, created_at) 
                     VALUES ($user_id, '$title', '$message', '$type', 0, NOW())"
                );
            }
            echo "<div class='notification-alert notification-success'>✅ Notification sent to ALL $role(s)!</div>";
        } else {
            echo "<div class='notification-alert notification-danger'>⚠️ No $role(s) found!</div>";
        }
    } else {
        $user_id = (int) $_POST['user_id'];
        $check = mysqli_query($conn, "SELECT user_id FROM users WHERE user_id=$user_id AND role='$role' LIMIT 1");

        if (mysqli_num_rows($check) > 0) {
            mysqli_query(
                $conn,
                "INSERT INTO notifications (user_id, title, message, type, is_read, created_at) 
                 VALUES ($user_id, '$title', '$message', '$type', 0, NOW())"
            );
            echo "<div class='notification-alert notification-success'>✅ Notification sent to $role (ID: $user_id)!</div>";
        } else {
            echo "<div class='notification-alert notification-danger'>❌ Invalid user ID ($user_id) for $role. Notification not sent.</div>";
        }
    }
}
?>

<div class="notification-form-container">
  <div class="notification-card">
    <h3 class="notification-title">Send Notification</h3>
    
    <form method="POST" class="notification-form">
      <div class="notification-field">
        <label class="notification-label">Send To Role</label>
        <select name="role" class="notification-input" required>
          <option value="participant">Participants</option>
          <option value="organizer">Organizers</option>
        </select>
      </div>

      <div class="notification-field">
        <label class="notification-label">Target</label>
        <select name="target" class="notification-input" required onchange="toggleUserField(this.value)">
          <option value="all">All</option>
          <option value="single">Specific User</option>
        </select>
      </div>

      <div class="notification-field" id="userField" style="display:none;">
        <label class="notification-label">User ID</label>
        <input type="number" name="user_id" class="notification-input" placeholder="Enter User ID">
      </div>

      <div class="notification-field">
        <label class="notification-label">Notification Title</label>
        <input type="text" name="title" class="notification-input" required placeholder="Enter notification title">
      </div>

      <div class="notification-field">
        <label class="notification-label">Message</label>
        <textarea name="message" class="notification-input notification-textarea" required placeholder="Enter your message here..."></textarea>
      </div>

      <div class="notification-field">
        <label class="notification-label">Type</label>
        <select name="type" class="notification-input" required>
          <option value="event">Event</option>
          <option value="system">System</option>
          <option value="registration">Registration</option>
          <option value="reminder">Reminder</option>
        </select>
      </div>

      <button type="submit" class="notification-btn">Send Notification</button>
    </form>
  </div>
</div>

<style>
.notification-form-container {
  max-width: 500px;
  margin: 20px auto;
  padding: 0 15px;
}

.notification-card {
  background: #ffffff;
  border: 1px solid #e3e6f0;
  border-radius: 8px;
  padding: 30px;
  box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}

.notification-title {
  color: #5a5c69;
  font-size: 1.5rem;
  font-weight: 600;
  text-align: center;
  margin-bottom: 25px;
  border-bottom: 1px solid #e3e6f0;
  padding-bottom: 15px;
}

.notification-form {
  margin: 0;
}

.notification-field {
  margin-bottom: 20px;
}

.notification-label {
  display: block;
  font-weight: 600;
  color: #5a5c69;
  font-size: 0.875rem;
  margin-bottom: 8px;
}

.notification-input {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #d1d3e2;
  border-radius: 6px;
  font-size: 0.875rem;
  background-color: #fff;
  color: #6e707e;
  transition: border-color 0.15s ease-in-out;
}

.notification-input:focus {
  border-color: #4e73df;
  outline: none;
  box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}

.notification-textarea {
  resize: vertical;
  min-height: 80px;
  font-family: inherit;
}

.notification-btn {
  width: 100%;
  background-color: #4e73df;
  border: 1px solid #4e73df;
  color: #fff;
  padding: 12px 20px;
  font-size: 0.875rem;
  font-weight: 600;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.15s ease-in-out;
}

.notification-btn:hover {
  background-color: #2e59d9;
  border-color: #2653d4;
}

.notification-btn:active {
  background-color: #2653d4;
  border-color: #224abe;
}

.notification-alert {
  max-width: 500px;
  margin: 15px auto;
  padding: 12px 20px;
  border-radius: 6px;
  font-size: 0.875rem;
  font-weight: 500;
  text-align: center;
}

.notification-success {
  background-color: #d4edda;
  border: 1px solid #1cc88a;
  color: #155724;
}

.notification-danger {
  background-color: #f8d7da;
  border: 1px solid #e74a3b;
  color: #721c24;
}

@media (max-width: 576px) {
  .notification-form-container {
    padding: 0 10px;
  }
  
  .notification-card {
    padding: 20px;
  }
  
  .notification-title {
    font-size: 1.25rem;
  }
}
</style>

<script>
function toggleUserField(value) {
  const userField = document.getElementById("userField");
  userField.style.display = (value === "single") ? "block" : "none";
}
</script>