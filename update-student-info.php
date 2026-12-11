<?php
require_once __DIR__ . '/student-security.php';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') { require_student_csrf(); }
include 'header.php';
if (isset($_GET['id'])) {
    $student_info = $student_obj->view_student_by_student_id($_GET['id']);
    if (isset($_POST['update_student']) && $_GET['id'] === $_POST['id']) {
        $student_obj->update_student_info($_POST);
    }
} else {
    header('Location: index.php');
}
?>
<div class="container " > 
    <div class="row content">
        <a href="index.php"  class="button button-purple mt-12 pull-right">View Student List</a> 
        <h3>Update Student Info</h3>
        <?php
        if (isset($_SESSION['message'])) {
            echo "<p class='custom-alert'>" . $_SESSION['message'] . "</p>";
            unset($_SESSION['message']);
        }
        ?>

        <hr/>
        <form method="post" action="">
            <?php echo student_csrf_field(); ?>
            <input type="hidden" name="id" value="<?php if (isset($student_info['student_id'])) {
            echo htmlspecialchars((string)$student_info['student_id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        } ?>" id=""  >
            <div class="form-group">
                <label for="student_name">Name:</label>
                <input type="text" name="student_name" value="<?php if (isset($student_info['student_name'])) {
                   echo htmlspecialchars((string)$student_info['student_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        } ?>" id="student_name" class="form-control" required maxlength="50">
            </div>
            <div class="form-group">
                <label for="email_address">Email address:</label>
                <input type="email" class="form-control" value="<?php if (isset($student_info['email_address'])) {
            echo htmlspecialchars((string)$student_info['email_address'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        } ?>" name="email_address" id="email_address" required maxlength="50">
            </div>
            <div class="form-group">
                <label for="contact">Contact:</label>
                <input type="text" class="form-control" value="<?php if (isset($student_info['contact'])) {
            echo htmlspecialchars((string)$student_info['contact'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        } ?>" name="contact" id="contact"  maxlength="50">
            </div>
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select class="form-control" name="gender" id="gender">
                    <option value="">Select</option>
                    <option value="Male" <?php if (isset($student_info['gender']) && $student_info['gender'] == 'Male') {
            echo 'selected';
        } ?>>Male</option>
                    <option value="Female" <?php if (isset($student_info['gender']) && $student_info['gender'] == 'Female') {
            echo 'selected';
        } ?>>Female</option>

                </select>

            </div> 
            <div class="form-group">
                <label for="country">Country:</label>
                <input type="text" name="country" value="<?php if (isset($student_info['country'])) {
            echo htmlspecialchars((string)$student_info['country'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        } ?>" id="country" class="form-control"  maxlength="50">
            </div>
            <input type="submit" class="button button-green  pull-right" name="update_student" value="Update"/>
        </form> 
    </div>
</div>
<hr/>
<?php
include 'footer.php';
?>

