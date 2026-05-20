z<?php
session_start();
require_once "../config/db.php";

// Protect route
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    header("Location: ../dashboard.php");
    exit();
}

$query = "SELECT * FROM employees WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    header("Location: ../dashboard.php");
    exit();
}

$employee = mysqli_fetch_assoc($result);
?>

<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="flex-between mb-2">
            <h2>Employee Details</h2>
            <a href="../dashboard.php" class="btn" style="background-color: #e5e7eb; color: #374151;">Back</a>
        </div>
        
        <div style="text-align: center; margin-bottom: 2rem;">
            <?php if(!empty($employee['image']) && file_exists("../uploads/" . $employee['image'])): ?>
                <img src="../uploads/<?php echo htmlspecialchars($employee['image']); ?>" alt="Profile" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid var(--border-color);">
            <?php else: ?>
                <div style="width: 150px; height: 150px; border-radius: 50%; background-color: #d1d5db; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: bold; color: #4b5563; margin: 0 auto; border: 4px solid var(--border-color);">
                    <?php echo strtoupper(substr($employee['name'], 0, 1)); ?>
                </div>
            <?php endif; ?>
            <h3 style="margin-top: 1rem;"><?php echo htmlspecialchars($employee['name']); ?></h3>
            <p style="color: var(--text-muted);"><?php echo htmlspecialchars($employee['department']); ?> Department</p>
        </div>

        <div style="background-color: #f9fafb; padding: 1.5rem; border-radius: 8px;">
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                <strong>Employee ID:</strong>
                <span>#<?php echo $employee['id']; ?></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                <strong>Email Address:</strong>
                <span><?php echo htmlspecialchars($employee['email']); ?></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                <strong>Salary:</strong>
                <span>$<?php echo number_format($employee['salary']); ?></span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem;">
                <strong>Joined Date:</strong>
                <span><?php echo date("F j, Y", strtotime($employee['created_at'])); ?></span>
            </div>
        </div>
        
        <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center;">
            <a href="edit.php?id=<?php echo $employee['id']; ?>" class="btn" style="background-color: #f59e0b; color: white;">Edit Employee</a>
            <?php if(isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin'): ?>
                <a href="delete.php?id=<?php echo $employee['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this employee?');">Delete</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
