<?php
session_start();
include("header.php");
include "../db.php";

// Fetch only participants
$sql = "SELECT user_id, email, role, status, created_at, updated_at 
        FROM users 
        WHERE role='participant'
        ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

// Handle role updates, activate or delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int) $_POST['user_id'];

    if (isset($_POST['upgrade'])) {
        mysqli_query($conn, "UPDATE users SET role='organizer' WHERE user_id=$user_id");
    }
    if (isset($_POST['activate'])) {
        mysqli_query($conn, "UPDATE users SET status='active' WHERE user_id=$user_id");
    }
    if (isset($_POST['delete'])) {
        mysqli_query($conn, "DELETE FROM users WHERE user_id=$user_id");
    }

    header("Location: participants.php");
    exit;
}
?>

<div class="participants-dashboard">
    <div class="participants-container">
        <h2 class="participants-title">Registered Participants</h2>

        <div class="participants-grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="participants-card">
                        <div class="participants-avatar"><?= strtoupper(substr($row['email'], 0, 1)); ?></div>
                        <h3 class="participants-name"><?= htmlspecialchars($row['email']); ?></h3>
                        <p class="participants-role">Role: <?= htmlspecialchars($row['role']); ?></p>
                        <p class="participants-status">Status: <?= htmlspecialchars($row['status']); ?></p>
                        <p class="participants-date">Joined: <?= date("M d, Y", strtotime($row['created_at'])); ?></p>

                        <div class="participants-actions">
                            <?php if ($row['status'] === 'active'): ?>
                                <form method="post" class="participants-form">
                                    <input type="hidden" name="user_id" value="<?= $row['user_id']; ?>">
                                    <button type="submit" name="upgrade" class="participants-btn participants-btn-upgrade">Upgrade to Organizer</button>
                                </form>
                            <?php else: ?>
                                <form method="post" class="participants-form">
                                    <input type="hidden" name="user_id" value="<?= $row['user_id']; ?>">
                                    <button type="submit" name="activate" class="participants-btn participants-btn-activate">Activate</button>
                                </form>
                                <form method="post" class="participants-form" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    <input type="hidden" name="user_id" value="<?= $row['user_id']; ?>">
                                    <button type="submit" name="delete" class="participants-btn participants-btn-delete">Suspend</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="participants-empty">
                    <p>No participants found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.participants-dashboard {
    max-width: 1200px;
    margin: 20px auto;
    padding: 0 15px;
}

.participants-container {
    background: #ffffff;
    border: 1px solid #e3e6f0;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}

.participants-title {
    text-align: center;
    color: #5a5c69;
    font-size: 1.75rem;
    font-weight: 600;
    margin-bottom: 30px;
    border-bottom: 1px solid #e3e6f0;
    padding-bottom: 15px;
}

.participants-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}

.participants-card {
    background: #ffffff;
    border: 1px solid #e3e6f0;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    transition: all 0.15s ease-in-out;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.participants-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.1);
}

.participants-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #4e73df;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 600;
    color: white;
    margin: 0 auto 15px auto;
}

.participants-name {
    font-size: 1.125rem;
    margin: 8px 0;
    color: #5a5c69;
    font-weight: 600;
    word-break: break-word;
}

.participants-role, .participants-status, .participants-date {
    font-size: 0.875rem;
    color: #858796;
    margin: 4px 0;
}

.participants-actions {
    margin-top: 15px;
}

.participants-form {
    display: inline-block;
    margin: 3px;
    width: 100%;
}

.participants-btn {
    padding: 8px 16px;
    font-size: 0.875rem;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s ease-in-out;
    color: white;
    font-weight: 600;
    width: 100%;
    margin-bottom: 5px;
}

.participants-btn-upgrade {
    background-color: #1cc88a;
    border: 1px solid #1cc88a;
}

.participants-btn-upgrade:hover {
    background-color: #17a673;
    border-color: #17a673;
}

.participants-btn-activate {
    background-color: #36b9cc;
    border: 1px solid #36b9cc;
}

.participants-btn-activate:hover {
    background-color: #2c9faf;
    border-color: #2c9faf;
}

.participants-btn-delete {
    background-color: #e74a3b;
    border: 1px solid #e74a3b;
}

.participants-btn-delete:hover {
    background-color: #c0392b;
    border-color: #c0392b;
}

.participants-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px;
    color: #858796;
    font-size: 1rem;
}

@media (max-width: 768px) {
    .participants-dashboard {
        padding: 0 10px;
    }
    
    .participants-container {
        padding: 20px 15px;
    }
    
    .participants-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .participants-title {
        font-size: 1.5rem;
    }
    
    .participants-card {
        padding: 15px;
    }
}

@media (max-width: 480px) {
    .participants-avatar {
        width: 50px;
        height: 50px;
        font-size: 1.25rem;
    }
    
    .participants-name {
        font-size: 1rem;
    }
    
    .participants-btn {
        padding: 10px 12px;
        font-size: 0.8rem;
    }
}
</style>
</head>
<body>
    <div class="dashboard">
        <h2>Registered Participants</h2>

        <div class="participants">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card">
                        <div class="avatar"><?= strtoupper(substr($row['email'], 0, 1)); ?></div>
                        <h3><?= htmlspecialchars($row['email']); ?></h3>
                        <p class="email">Role: <?= htmlspecialchars($row['role']); ?></p>
                        <p class="meta">Status: <?= htmlspecialchars($row['status']); ?></p>
                        <p class="meta">Joined: <?= date("M d, Y", strtotime($row['created_at'])); ?></p>

                        <div class="actions">
                            <?php if ($row['status'] === 'active'): ?>
                                <form method="post">
                                    <input type="hidden" name="user_id" value="<?= $row['user_id']; ?>">
                                    <button type="submit" name="upgrade" class="btn btn-upgrade">Upgrade to Organizer</button>
                                </form>
                            <?php else: ?>
                                <form method="post">
                                    <input type="hidden" name="user_id" value="<?= $row['user_id']; ?>">
                                    <button type="submit" name="activate" class="btn btn-activate">Activate</button>
                                </form>
                                <form method="post" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    <input type="hidden" name="user_id" value="<?= $row['user_id']; ?>">
                                    <button type="submit" name="delete" class="btn btn-delete">Suspend</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center; font-size:16px; color:#555;">No participants found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
