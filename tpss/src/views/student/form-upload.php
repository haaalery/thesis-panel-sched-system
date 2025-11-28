<?php
/*
 * File: src/views/student/form-upload.php
 * Description: The form for a student to upload their thesis PDF.
 *
 * This file is included by view-status.php, so it has access to:
 * - $defense (array of defense details)
 */
?>

<form action="../src/logic/handle-document-upload.php" method="POST" enctype="multipart/form-data">
    
    <input type="hidden" name="defense_id" value="<?php echo htmlspecialchars($defense['id']); ?>">
    
    <div class="form-group">
        <label for="thesis_document" style="font-weight: bold; margin-top: 1rem;">Upload Thesis (PDF Only, Max 10MB)</label>
        <input type="file" id="thesis_document" name="thesis_document" accept=".pdf" required style="margin-top: 0.5rem;">
    </div>
    
    <button type="submit" class="btn" style="margin-top: 1rem;">Upload Document</button>
</form>