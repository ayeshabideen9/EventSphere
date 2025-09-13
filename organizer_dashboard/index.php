<?php
include('header.php');
session_start();
?>

<?php
if (isset($_SESSION['approved'])) { ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6">
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['approved'];
                    unset($_SESSION['approved']);
                    ?>
                </div>
            </div>
        </div>
    </div>
<?php
}
?>
<?php
if (isset($_SESSION['rejected'])) { ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6">
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['rejected'];
                    unset($_SESSION['rejected']);
                    ?>
                </div>
            </div>
        </div>
    </div>
<?php
}
?>
<div class="dashboard-content">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-card-header">
                <div class="stat-info">
                    <h3>Total Users</h3>
                    <div class="stat-value">12,345</div>
                    <div class="stat-change positive">+12% from last month</div>
                </div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-header">
                <div class="stat-info">
                    <h3>Orders</h3>
                    <div class="stat-value">1,234</div>
                    <div class="stat-change positive">+5% from last month</div>
                </div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1" />
                        <circle cx="20" cy="21" r="1" />
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-header">
                <div class="stat-info">
                    <h3>Revenue</h3>
                    <div class="stat-value">$45,678</div>
                    <div class="stat-change negative">-3% from last month</div>
                </div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-header">
                <div class="stat-info">
                    <h3>Growth</h3>
                    <div class="stat-value">23.5%</div>
                    <div class="stat-change positive">+8% from last month</div>
                </div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="22,7 13.5,15.5 8.5,10.5 2,17" />
                        <polyline points="16,7 22,7 22,13" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="charts-grid">
        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title">Sales Overview</h3>
            </div>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title">Revenue Trend</h3>
            </div>
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="activity-section">
        <div class="activity-header">
            <h3 class="activity-title">Recent Activity</h3>
        </div>
        <ul class="activity-list">
            <li class="activity-item">
                <div class="activity-avatar"></div>
                <div class="activity-content">
                    <div class="activity-user">John Doe placed an order</div>
                    <div class="activity-time">2 minutes ago</div>
                </div>
                <div class="activity-amount">$299</div>
            </li>
            <li class="activity-item">
                <div class="activity-avatar"></div>
                <div class="activity-content">
                    <div class="activity-user">Jane Smith updated profile</div>
                    <div class="activity-time">5 minutes ago</div>
                </div>
            </li>
            <li class="activity-item">
                <div class="activity-avatar"></div>
                <div class="activity-content">
                    <div class="activity-user">Mike Johnson made payment</div>
                    <div class="activity-time">12 minutes ago</div>
                </div>
                <div class="activity-amount">$149</div>
            </li>
            <li class="activity-item">
                <div class="activity-avatar"></div>
                <div class="activity-content">
                    <div class="activity-user">Sarah Wilson left review</div>
                    <div class="activity-time">20 minutes ago</div>
                </div>
            </li>
            <li class="activity-item">
                <div class="activity-avatar"></div>
                <div class="activity-content">
                    <div class="activity-user">Tom Brown placed order</div>
                    <div class="activity-time">35 minutes ago</div>
                </div>
                <div class="activity-amount">$89</div>
            </li>
        </ul>
    </div>
</div>
<?php
include('footer.php');
?>

</body>

</html>