<?php
 include 'header.php';
 

 if(isset($_GET['id'])){
  $student_info=$student_obj->view_student_by_student_id($_GET['id']);
  


     
 }else{
  header('Location: index.php');
 }
 
 
 ?>
<div class="container " > 
    
  <div class="row content">

       
          
           
             <a  href="index.php"  class="button button-purple mt-12 pull-right">View Student List</a> 
     
 <h3>View Student Info</h3>
       
    
     <hr/>
   
   
 
      
    <label >Name:</label>
   <?php  if(isset($student_info['student_name'])){echo htmlspecialchars((string)$student_info['student_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }?>

<br/>
    <label>Email address:</label>
  <?php  if(isset($student_info['email_address'])){echo htmlspecialchars((string)$student_info['email_address'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');} ?>
    
    <br/>
    <label >Contact:</label>
      <?php  if(isset($student_info['contact'])){echo htmlspecialchars((string)$student_info['contact'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');} ?>
    <br/>

  <label >Gender:</label>
   <?php  if(isset($student_info['gender'])){echo htmlspecialchars((string)$student_info['gender'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');} ?>
  <br/>
    <label >Country:</label>
      <?php  if(isset($student_info['country'])){echo htmlspecialchars((string)$student_info['country'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');} ?>
    <br/>

          

    <a href="<?php echo 'update-student-info.php?id='.rawurlencode((string)$student_info["student_id"]) ?>" class="button button-blue">Edit</a>

   
  
     
   
  </div>
     
</div>
<hr/>
 <?php
 include 'footer.php';
 ?>

