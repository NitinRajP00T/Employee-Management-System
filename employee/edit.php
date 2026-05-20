<?php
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

$error = "";
$success = "";

// Fetch Existing Data
$query = "SELECT * FROM employees WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    header("Location: ../dashboard.php");
    exit();
}
$employee = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $salary = (int)$_POST['salary'];
    
    $image = $employee['image']; // Keep old image by default
    
    // File Upload Handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image = $file_name;
                    // Delete old image
                    if (!empty($employee['image']) && file_exists("../uploads/" . $employee['image'])) {
                        unlink("../uploads/" . $employee['image']);
                    }
                } else {
                    $error = "Error uploading your file.";
                }
            } else {
                $error = "Only JPG, JPEG, PNG & GIF allowed.";
            }
        } else {
            $error = "File is not an image.";
        }
    }

    if (empty($error)) {
        if (empty($name) || empty($email) || empty($department) || empty($salary)) {
            $error = "All fields except image are required.";
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE employees SET name=?, email=?, department=?, salary=?, image=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssssi", $name, $email, $department, $salary, $image, $id);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Employee updated successfully! <a href='view.php?id=$id'>View Profile</a>";
                // Refresh employee data
                $employee['name'] = $name;
                $employee['email'] = $email;
                $employee['department'] = $department;
                $employee['salary'] = $salary;
                $employee['image'] = $image;
            } else {
                $error = "Database Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="flex-between mb-2">
            <h2>Edit Employee</h2>
            <a href="view.php?id=<?php echo $id; ?>" class="btn" style="background-color: #e5e7eb; color: #374151;">Back</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($employee['name']); ?>">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($employee['email']); ?>">
            </div>
            
            <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department" required>
                    <option value="IT" <?php echo $employee['department'] == 'IT' ? 'selected' : ''; ?>>IT</option>
                    <option value="HR" <?php echo $employee['department'] == 'HR' ? 'selected' : ''; ?>>HR</option>
                    <option value="Finance" <?php echo $employee['department'] == 'Finance' ? 'selected' : ''; ?>>Finance</option>
                    <option value="Marketing" <?php echo $employee['department'] == 'Marketing' ? 'selected' : ''; ?>>Marketing</option>
                    <option value="Sales" <?php echo $employee['department'] == 'Sales' ? 'selected' : ''; ?>>Sales</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="salary">Salary ($)</label>
                <input type="number" id="salary" name="salary" required value="<?php echo htmlspecialchars($employee['salary']); ?>" min="0">
            </div>
            
            <div class="form-group">
                <label>Current Image</label><br>
                <?php if(!empty($employee['image']) && file_exists("../uploads/" . $employee['image'])): ?>
                    <img src="../uploads/<?php echo htmlspecialchars($employee['image']); ?>" alt="Profile" style="width: 80px; height: 80px; border-radius: 8px; object-fit: cover; margin-bottom: 0.5rem;">
                <?php else: ?>
                    <span style="color: var(--text-muted);">No image uploaded</span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="image">Upload New Image (Optional)</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small style="color: var(--text-muted);">Leave empty to keep current image</small>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Update Employee</button>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
