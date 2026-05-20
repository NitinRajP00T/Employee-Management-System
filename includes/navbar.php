<nav class="navbar">
    <div class="brand">
        <a href="<?php echo $base_url; ?>dashboard.php">EMS</a>
    </div>
    <div class="nav-links">
        <?php if(isset($_SESSION['user'])): ?>
            <a href="<?php echo $base_url; ?>dashboard.php">Dashboard</a>
            <a href="<?php echo $base_url; ?>employee/add.php">Add Employee</a>
            <a href="<?php echo $base_url; ?>auth/logout.php" class="btn btn-danger">Logout</a>
        <?php else: ?>
            <a href="<?php echo $base_url; ?>auth/login.php">Login</a>
            <a href="<?php echo $base_url; ?>auth/register.php" class="btn btn-primary">Register</a>
        <?php endif; ?>
    </div>
</nav>
