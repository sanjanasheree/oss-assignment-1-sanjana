<?php
// update.php
require_once "db_connect.php";

$name = $location = $urgency = $needs = "";
$name_err = $location_err = $needs_err = "";

// Check if form is submitted to update data
if (isset($_POST["id"]) && !empty($_POST["id"])) {
    $id = $_POST["id"];

    // Validation
    $input_name = trim($_POST["requester_name"]);
    if (empty($input_name)) { $name_err = "Please enter a name."; } else { $name = htmlspecialchars($input_name); }

    $input_location = trim($_POST["location"]);
    if (empty($input_location)) { $location_err = "Please enter a location."; } else { $location = htmlspecialchars($input_location); }

    $urgency = $_POST["urgency_level"];

    $input_needs = trim($_POST["needs"]);
    if (empty($input_needs)) { $needs_err = "Please specify the needs."; } else { $needs = htmlspecialchars($input_needs); }

    if (empty($name_err) && empty($location_err) && empty($needs_err)) {
        $sql = "UPDATE requests SET requester_name=?, location=?, urgency_level=?, needs=? WHERE id=?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssssi", $name, $location, $urgency, $needs, $id);
            if ($stmt->execute()) {
                $stmt->close();
                header("location: index.php?status=success");
                exit();
            } else { 
                echo "<div class='alert-banner alert-error'>Something went wrong. Please try again later.</div>"; 
            }
            $stmt->close();
        }
    }
} else {
    // If just loading the page, fetch the existing data
    if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
        $id = trim($_GET["id"]);
        $sql = "SELECT * FROM requests WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $result = $stmt->get_result();
                if ($result->num_rows == 1) {
                    $row = $result->fetch_assoc();
                    $name = $row["requester_name"];
                    $location = $row["location"];
                    $urgency = $row["urgency_level"];
                    $needs = $row["needs"];
                } else {
                    header("location: index.php");
                    exit();
                }
            }
            $stmt->close();
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Relief Request</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 600px; margin-top: 50px;">
        
        <!-- HEADER -->
        <header style="border-bottom: none; margin-bottom: 20px; justify-content: center; text-align: center;">
            <div>
                <h1>Update Relief Request</h1>
                <p>Modify logged information for request #<?php echo htmlspecialchars($id); ?></p>
            </div>
        </header>

        <!-- Form Panel -->
        <div class="glass-panel">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>"/>
                
                <div class="form-group">
                    <label>Requester Name</label>
                    <input type="text" name="requester_name" value="<?php echo htmlspecialchars($name); ?>">
                    <?php if (!empty($name_err)): ?>
                        <span class="error-text"><?php echo $name_err; ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" value="<?php echo htmlspecialchars($location); ?>">
                    <?php if (!empty($location_err)): ?>
                        <span class="error-text"><?php echo $location_err; ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Urgency Level</label>
                    <select name="urgency_level">
                        <option value="Low" <?php if($urgency=="Low") echo "selected"; ?>>Low</option>
                        <option value="Medium" <?php if($urgency=="Medium") echo "selected"; ?>>Medium</option>
                        <option value="High" <?php if($urgency=="High") echo "selected"; ?>>High</option>
                        <option value="Critical" <?php if($urgency=="Critical") echo "selected"; ?>>Critical</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Specific Needs / Resources Required</label>
                    <textarea name="needs" rows="4"><?php echo htmlspecialchars($needs); ?></textarea>
                    <?php if (!empty($needs_err)): ?>
                        <span class="error-text"><?php echo $needs_err; ?></span>
                    <?php endif; ?>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 25px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Update Request</button>
                    <a href="index.php" class="btn btn-secondary" style="flex: 1;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>