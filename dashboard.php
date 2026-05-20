<?php
session_start();
require_once "config/db.php";

// Session Protection
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit();
}

$user = $_SESSION['user'];

// Pagination & Search Logic
$limit = 5; // 5 records per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Build Query
$query_condition = "";
if (!empty($search)) {
    $query_condition = "WHERE name LIKE '%$search%' OR department LIKE '%$search%'";
}

$total_results_query = mysqli_query($conn, "SELECT id FROM employees $query_condition");
$total_rows = mysqli_num_rows($total_results_query);
$total_pages = ceil($total_rows / $limit);

$query = "SELECT * FROM employees $query_condition ORDER BY id DESC LIMIT $start, $limit";
$result = mysqli_query($conn, $query);

?>

<?php include("includes/header.php"); ?>
<?php include("includes/navbar.php"); ?>

<div class="container">
    <div class="flex-between mb-2">
        <h2>Employee Dashboard</h2>
        <a href="employee/add.php" class="btn btn-primary">+ Add Employee</a>
    </div>

    <div class="card">
        <form method="GET" action="" class="flex-between mb-2">
            <div style="flex: 1; margin-right: 1rem;">
                <input type="text" name="search" placeholder="Search by name or department..." value="<?php echo htmlspecialchars($search); ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #ccc; border-radius: 8px;">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if(!empty($search)): ?>
                <a href="dashboard.php" class="btn" style="margin-left: 0.5rem; background-color: #e5e7eb; color: #374151;">Clear</a>
            <?php endif; ?>
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Salary</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <?php if(!empty($row['image']) && file_exists("uploads/" . $row['image'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Profile" class="emp-img">
                                    <?php else: ?>
                                        <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #d1d5db; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #4b5563;">
                                            <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['department']); ?></td>
                                <td>$<?php echo number_format($row['salary']); ?></td>
                                <td>
                                    <div class="action-links">
                                        <a href="employee/view.php?id=<?php echo $row['id']; ?>" class="btn" style="background-color: #3b82f6; color: white; padding: 0.25rem 0.5rem; font-size: 0.875rem;">View</a>
                                        <a href="employee/edit.php?id=<?php echo $row['id']; ?>" class="btn" style="background-color: #f59e0b; color: white; padding: 0.25rem 0.5rem; font-size: 0.875rem;">Edit</a>
                                        
                                        <?php if(isset($user['role']) && $user['role'] === 'admin'): ?>
                                            <a href="employee/delete.php?id=<?php echo $row['id']; ?>" class="btn" style="background-color: #ef4444; color: white; padding: 0.25rem 0.5rem; font-size: 0.875rem;" onclick="return confirm('Are you sure you want to delete this employee?');">Delete</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted" style="padding: 2rem;">No employees found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div style="display: flex; justify-content: center; margin-top: 2rem; gap: 0.5rem;">
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>" 
                       style="padding: 0.5rem 1rem; border-radius: 4px; <?php echo $i == $page ? 'background-color: var(--primary-color); color: white;' : 'background-color: #e5e7eb; color: #374151;'; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>
