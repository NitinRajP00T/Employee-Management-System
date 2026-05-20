<?php
session_start();
require_once "../config/db.php";

// Protect route
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $salary = (int)$_POST['salary'];
    
    // File Upload Handling
    $image = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        
        // Create directory if not exists
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            // Allow certain file formats
            if (in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image = $file_name;
                } else {
                    $error = "Sorry, there was an error uploading your file.";
                }
            } else {
                $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            }
        } else {
            $error = "File is not an image.";
        }
    }

    if (empty($error)) {
        if (empty($name) || empty($email) || empty($department) || empty($salary)) {
            $error = "All fields except image are required.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO employees (name, email, department, salary, image) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $department, $salary, $image);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Employee added successfully! <a href='../dashboard.php'>Go to Dashboard</a>";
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
            <h2>Add New Employee</h2>
            <a href="../dashboard.php" class="btn" style="background-color: #e5e7eb; color: #374151;">Back</a>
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
                <input type="text" id="name" name="name" required placeholder="Jane Doe">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="jane@example.com">
            </div>
            
            <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department" required>
                    <option1 value="">Select Department</option1>
                    <option value="IT">IT</option>
                    <option value="HR">HR</option>
                    <option value="Finance">Finance</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Sales">Sales</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="salary">Salary ($)</label>
                <input type="number" id="salary" name="salary" required placeholder="60000" min="0">
            </div>
            
            <div class="form-group">
                <label for="image">Profile Image</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small style="color: var(--text-muted);">Optional. Max 2MB (JPG, PNG, GIF)</small>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Add Employee</button>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
