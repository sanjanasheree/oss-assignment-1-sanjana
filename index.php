<?php
// index.php
require_once "db_connect.php";

$name = $location = $urgency = $needs = "";
$name_err = $location_err = $needs_err = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_request'])) {
    
    // Validate Name
    $input_name = trim($_POST["requester_name"]);
    if (empty($input_name)) { $name_err = "Please enter a name."; } 
    else { $name = htmlspecialchars($input_name); }

   
    $input_location = trim($_POST["location"]);
    if (empty($input_location)) { $location_err = "Please enter a location."; } 
    else { $location = htmlspecialchars($input_location); }

    $urgency = $_POST["urgency_level"];

    $input_needs = trim($_POST["needs"]);
    if (empty($input_needs)) { $needs_err = "Please specify the needs."; } 
    else { $needs = htmlspecialchars($input_needs); }

    if (empty($name_err) && empty($location_err) && empty($needs_err)) {
        $sql = "INSERT INTO requests (requester_name, location, urgency_level, needs) VALUES (?, ?, ?, ?)";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $name, $location, $urgency, $needs);
            if ($stmt->execute()) {
                $stmt->close();
                // Refresh page with a query param for success indicator
                header("location: index.php?status=success");
                exit();
            } else {
                echo "<div class='alert-banner alert-error'>Query Error: Something went wrong.</div>";
            }
            $stmt->close();
        }
    }
}

$requests = [];
$total_requests = 0;
$critical_count = 0;
$high_count = 0;
$unique_locations = [];

$sql = "SELECT * FROM requests ORDER BY created_at DESC";
if ($result = $conn->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $requests[] = $row;
        $total_requests++;
        if ($row['urgency_level'] == 'Critical') {
            $critical_count++;
        } elseif ($row['urgency_level'] == 'High') {
            $high_count++;
        }
        $loc = trim(strtolower($row['location']));
        if (!empty($loc)) {
            $unique_locations[$loc] = true;
        }
    }
    $result->free();
}
$location_count = count($unique_locations);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disaster Relief Management Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
      
        <header>
            <div>
                <h1>Disaster Relief Management Dashboard</h1>
                <p>Real-time coordination and tracking of critical resources, volunteers, and rescue needs</p>
            </div>
        </header>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert-banner alert-success">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Relief request logged successfully!
            </div>
        <?php endif; ?>

        <div class="stats-row">
            <div class="stat-card">
                <span class="stat-title">Total Requests</span>
                <span class="stat-value"><?php echo $total_requests; ?></span>
            </div>
            <div class="stat-card stats-critical">
                <span class="stat-title">Critical Urgency</span>
                <span class="stat-value"><?php echo $critical_count; ?></span>
            </div>
            <div class="stat-card stats-warning">
                <span class="stat-title">High Urgency</span>
                <span class="stat-value"><?php echo $high_count; ?></span>
            </div>
            <div class="stat-card stats-success">
                <span class="stat-title">Locations Active</span>
                <span class="stat-value"><?php echo $location_count; ?></span>
            </div>
        </div>

        <div class="dashboard-grid">
            
            <div class="glass-panel">
                <h3 class="panel-title">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Log New Request
                </h3>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group">
                        <label>Requester Name</label>
                        <input type="text" name="requester_name" value="<?php echo htmlspecialchars($name); ?>" placeholder="e.g. Community Center Admin">
                        <?php if (!empty($name_err)): ?>
                            <span class="error-text"><?php echo $name_err; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Location / Area</label>
                        <input type="text" name="location" value="<?php echo htmlspecialchars($location); ?>" placeholder="e.g. Thudiyalur, Coimbatore">
                        <?php if (!empty($location_err)): ?>
                            <span class="error-text"><?php echo $location_err; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Urgency Level</label>
                        <select name="urgency_level">
                            <option value="Low" <?php if ($urgency == "Low") echo "selected"; ?>>Low</option>
                            <option value="Medium" <?php if ($urgency == "Medium" || empty($urgency)) echo "selected"; ?>>Medium</option>
                            <option value="High" <?php if ($urgency == "High") echo "selected"; ?>>High</option>
                            <option value="Critical" <?php if ($urgency == "Critical") echo "selected"; ?>>Critical</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Specific Needs & Resources</label>
                        <textarea name="needs" rows="4" placeholder="Describe resources required (e.g. Drinking water, medical kit, non-perishable food, shelter)..."><?php echo htmlspecialchars($needs); ?></textarea>
                        <?php if (!empty($needs_err)): ?>
                            <span class="error-text"><?php echo $needs_err; ?></span>
                        <?php endif; ?>
                    </div>

                    <button type="submit" name="add_request" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                        Submit Request
                    </button>
                </form>
            </div>

            <!-- Right Side: Active Requests Table -->
            <div class="glass-panel">
                <h3 class="panel-title">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    Current Active Requests
                </h3>

                <!-- Search and Filter Bar -->
                <div class="search-filter-bar">
                    <div class="search-input-wrapper">
                        <input type="text" id="searchInput" placeholder="Search by name, location, or needs..." onkeyup="filterRequests()">
                    </div>
                    <div class="filter-select-wrapper">
                        <select id="urgencyFilter" onchange="filterRequests()">
                            <option value="">All Urgencies</option>
                            <option value="Low">Low</option>
                            <option value="Medium">Medium</option>
                            <option value="High">High</option>
                            <option value="Critical">Critical</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="requestsTable">
                        <thead>
                            <tr>
                                <th style="width: 60px;">ID</th>
                                <th>Requester Details</th>
                                <th>Needs & Resources</th>
                                <th style="width: 110px;">Urgency</th>
                                <th style="width: 140px; text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($requests)): ?>
                                <tr class="no-records-row">
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <p class="empty-state-title">No relief requests logged</p>
                                            <p>Click "Submit Request" on the left to log the first record.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($requests as $row): ?>
                                    <tr class="request-row" 
                                        data-name="<?php echo htmlspecialchars(strtolower($row['requester_name'])); ?>" 
                                        data-location="<?php echo htmlspecialchars(strtolower($row['location'])); ?>" 
                                        data-needs="<?php echo htmlspecialchars(strtolower($row['needs'])); ?>" 
                                        data-urgency="<?php echo htmlspecialchars($row['urgency_level']); ?>">
                                        <td><strong>#<?php echo $row['id']; ?></strong></td>
                                        <td>
                                            <div style="font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($row['requester_name']); ?></div>
                                            <div style="font-size: 0.85rem; color: var(--text-secondary); display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                <?php echo htmlspecialchars($row['location']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="max-width: 320px; word-wrap: break-word; color: var(--text-primary); font-size: 0.9rem; white-space: pre-line;"><?php echo htmlspecialchars($row['needs']); ?></div>
                                        </td>
                                        <td>
                                            <?php 
                                            $badge_class = "badge-low";
                                            if ($row['urgency_level'] == "Medium") $badge_class = "badge-medium";
                                            elseif ($row['urgency_level'] == "High") $badge_class = "badge-high";
                                            elseif ($row['urgency_level'] == "Critical") $badge_class = "badge-critical";
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($row['urgency_level']); ?></span>
                                        </td>
                                        <td>
                                            <div class="actions-cell">
                                                <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this request?');">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <tr id="noResultsRow" style="display: none;">
                                <td colspan="5">
                                    <div class="empty-state">
                                        <p class="empty-state-title">No matching requests found</p>
                                        <p>Try matching spelling or clear the filter terms.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Client-side Interactive Search & Filter Javascript -->
    <script>
    function filterRequests() {
        const searchQuery = document.getElementById('searchInput').value.toLowerCase().trim();
        const urgencyFilter = document.getElementById('urgencyFilter').value;
        const rows = document.querySelectorAll('.request-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const name = row.getAttribute('data-name');
            const location = row.getAttribute('data-location');
            const needs = row.getAttribute('data-needs');
            const urgency = row.getAttribute('data-urgency');

            const matchesSearch = !searchQuery || 
                                  name.includes(searchQuery) || 
                                  location.includes(searchQuery) || 
                                  needs.includes(searchQuery);

            const matchesFilter = !urgencyFilter || urgency === urgencyFilter;

            if (matchesSearch && matchesFilter) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Toggle "no results" row
        const noResultsRow = document.getElementById('noResultsRow');
        const noRecordsRow = document.querySelector('.no-records-row');
        
        if (noResultsRow) {
            if (visibleCount === 0 && !noRecordsRow) {
                noResultsRow.style.display = '';
            } else {
                noResultsRow.style.display = 'none';
            }
        }
    }
    </script>
</body>
</html>