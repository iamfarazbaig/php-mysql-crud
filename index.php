<?php
include 'header.php';
$student_list = $student_obj->student_list();
?>
<div class="container " > 
    <div class="row content">
        <a  href="create-student-info.php"  class="button button-purple mt-12 pull-right">Create Student</a> 
        <h3>Student List</h3>
        <?php
        if (isset($_SESSION['message'])) {
            echo "<p class='custom-alert'>" . $_SESSION['message'] . "</p>";
            unset($_SESSION['message']);
        }
        ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Gender</th>
                    <th class="text-right">Action</th>
                </tr>
            </thead>
            <tbody>
<?php
if ($student_list->num_rows > 0) {
  while ($row = $student_list->fetch_assoc()) {
     ?>
             <tr>
                <td><?php echo htmlspecialchars((string)$row["student_name"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                <td><?php echo htmlspecialchars((string)$row["email_address"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                <td><?php echo htmlspecialchars((string)$row["contact"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                <td><?php echo htmlspecialchars((string)$row["gender"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                <td class="text-right">
                    <form method="post" action="delete-student-info.php" style="display:inline">
                        <?php echo student_csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$row['student_id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                        <button type="submit" class="button button-red">Delete</button>
                    </form>  
                    <a  href="<?php echo 'update-student-info.php?id=' . rawurlencode((string)$row["student_id"]) ?>" class="button button-blue">Edit</a>  
                    <a href="<?php echo 'read-student-info.php?id=' . rawurlencode((string)$row["student_id"]) ?>" class="button button-green">View</a>
                </td>
            </tr>
    <?php
    }
}
?>
           </tbody>
        </table>

    </div>
</div>
<?php
include 'footer.php';
?>  

