<?php
require_once 'config.php';

if (isset($_GET['program_id'])) {
    $students = getEnrolledStudents($_GET['program_id']);
    echo json_encode($students);
}
?>