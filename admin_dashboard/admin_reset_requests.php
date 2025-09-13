<?php
include("header.php");
include("../db.php");

// Approve request and generate token
if (isset($_GET['approve'])) {
    $req_id = intval($_GET['approve']);
    $token = bin2hex(random_bytes(5)); // short token
    mysqli_query($conn, "UPDATE password_reset_requests SET status='approved', token='$token' WHERE id=$req_id");
    $_SESSION['token_approved'] = "Your Requested Token is '$token'";
    //header("Location: password_reset_requests.php"); 
    exit;
}

// Reject request
if (isset($_GET['reject'])) {
    $req_id = intval($_GET['reject']);
    mysqli_query($conn, "UPDATE password_reset_requests SET status='rejected' WHERE id=$req_id");
    $_SESSION['token_approved'] = "Your Request for restet password is rejected.";
    //header("Location: password_reset_requests.php");
    exit;
}

// Show pending & approved requests
$requests = mysqli_query($conn, "SELECT r.id, u.email, r.token, r.status 
    FROM password_reset_requests r 
    JOIN users u ON r.user_id=u.user_id 
    WHERE r.status='pending' OR r.status='approved'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Requests</title>
    <style>
        /* Scoped styles for password reset page only */
        .reset-container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }

        .reset-title {
            text-align: center;
            color: #333;
            font-size: 26px;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .reset-table-wrapper {
            overflow-x: auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #e1e5e9;
        }

        .reset-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .reset-table th,
        .reset-table td {
            padding: 14px 12px;
            text-align: left;
            font-size: 14px;
        }

        .reset-table th {
            background: #f8f9fa;
            color: #495057;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }

        .reset-table td {
            border-bottom: 1px solid #e9ecef;
        }

        .reset-table tbody tr:hover {
            background: #f5f5f5;
        }

        .reset-table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .reset-table tbody tr:nth-child(even):hover {
            background: #f5f5f5;
        }

        /* Status styling */
        .reset-status-pending {
            color: #ffc107;
            font-weight: 600;
            background: rgba(255, 193, 7, 0.1);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            text-transform: uppercase;
        }

        .reset-status-approved {
            color: #28a745;
            font-weight: 600;
            background: rgba(40, 167, 69, 0.1);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            text-transform: uppercase;
        }

        .reset-status-rejected {
            color: #dc3545;
            font-weight: 600;
            background: rgba(220, 53, 69, 0.1);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            text-transform: uppercase;
        }

        /* Token styling */
        .reset-token {
            font-family: 'Courier New', monospace;
            background: #f8f9fa;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 13px;
            color: #495057;
            border: 1px solid #dee2e6;
        }

        /* Email styling */
        .reset-email {
            font-weight: 500;
            color: #495057;
        }

        /* Button styling */
        .reset-btn {
            display: inline-block;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 4px;
            color: white;
            font-size: 13px;
            font-weight: 500;
            margin-right: 8px;
            transition: background-color 0.2s;
        }

        .reset-btn-approve {
            background: #28a745;
        }

        .reset-btn-approve:hover {
            background: #218838;
        }

        .reset-btn-reject {
            background: #dc3545;
        }

        .reset-btn-reject:hover {
            background: #c82333;
        }

        .reset-no-action {
            color: #6c757d;
            font-style: italic;
            font-weight: 500;
        }

        /* No requests message */
        .reset-no-requests {
            text-align: center;
            color: #6c757d;
            font-size: 16px;
            padding: 40px;
            font-style: italic;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .reset-container {
                padding: 15px;
                margin: 10px;
            }
            
            .reset-title {
                font-size: 22px;
                margin-bottom: 20px;
            }
            
            .reset-table th,
            .reset-table td {
                padding: 10px 8px;
                font-size: 12px;
            }
            
            .reset-btn {
                padding: 5px 8px;
                font-size: 11px;
                margin: 2px;
                display: block;
                text-align: center;
                margin-bottom: 4px;
            }
            
            .reset-token {
                font-size: 11px;
                padding: 2px 6px;
            }
        }

        @media (max-width: 480px) {
            .reset-table th:nth-child(3),
            .reset-table td:nth-child(3) {
                display: none;
            }
            
            .reset-table th,
            .reset-table td {
                padding: 8px 4px;
                font-size: 11px;
            }
        }
    </style>
</head>

<body>
    <div class="reset-container">
        <h2 class="reset-title">Password Reset Requests</h2>

        <div class="reset-table-wrapper">
            <?php if (mysqli_num_rows($requests) > 0): ?>
                <table class="reset-table">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Token</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($requests)): ?>
                        <tr>
                            <td class="reset-email"><?= htmlspecialchars($row['email']) ?></td>
                            <td>
                                <span class="reset-status-<?= $row['status'] ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if($row['token']): ?>
                                    <span class="reset-token"><?= htmlspecialchars($row['token']) ?></span>
                                <?php else: ?>
                                    <span class="reset-no-action">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['status']=='pending'): ?>
                                    <a href="?approve=<?= $row['id'] ?>" class="reset-btn reset-btn-approve">Approve</a>
                                    <a href="?reject=<?= $row['id'] ?>" class="reset-btn reset-btn-reject">Reject</a>
                                <?php else: ?>
                                    <span class="reset-no-action">N/A</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="reset-no-requests">
                    No password reset requests found.
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>