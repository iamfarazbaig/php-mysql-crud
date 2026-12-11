<?php
require_once __DIR__ . '/student-security.php';
require_student_csrf();
require_once __DIR__ . '/class/student.php';
$student_obj = new Student();
$student_obj->delete_student_info_by_id($_POST['id'] ?? null);
exit;
