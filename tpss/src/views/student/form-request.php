<?php
/*
 * File: src/views/student/form-request.php
 * Description: The form for a student to submit a new defense request.
 *
 * This file is included by dashboard.php, so it already has access to:
 * - $pdo (database connection)
 * - $user_id (current student's ID)
 */

// Fetch all faculty members to populate the dropdowns
try {
    $stmt = $pdo->prepare("SELECT id, name FROM users WHERE role = 'faculty' ORDER BY name ASC");
    $stmt->execute();
    $all_faculty = $stmt->fetchAll();
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Error: Could not retrieve faculty list.</div>';
    // error_log($e->getMessage());
    $all_faculty = []; // Set to empty array to avoid errors
}
?>

<h3>Submit a New Thesis Defense Request</h3>
<p>Fill out the form below to select your panel and submit your request. An administrator will review it and schedule a time.</p>

<form action="../src/logic/handle-defense-request.php" method="POST">
    
    <div class="form-group">
        <label for="title">Thesis Title</label>
        <input type="text" id="title" name="title" required>
    </div>
    
    <div class="form-group">
        <label for="advisor_id">Thesis Advisor (Chairperson)</label>
        <select id="advisor_id" name="advisor_id" required>
            <option value="">-- Select your advisor --</option>
            <?php foreach ($all_faculty as $faculty): ?>
                <option value="<?php echo $faculty['id']; ?>">
                    <?php echo htmlspecialchars($faculty['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="panelist_ids">Panel Members (Select 2 or 3)</label>
        <p style="font-size: 0.9em; color: #555;">Hold Ctrl (Windows) or Cmd (Mac) to select multiple members.</p>
        <select id="panelist_ids" name="panelist_ids[]" required multiple size="8">
            <?php foreach ($all_faculty as $faculty): ?>
                <option value="<?php echo $faculty['id']; ?>">
                    <?php echo htmlspecialchars($faculty['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn">Submit Request</button>
</form>