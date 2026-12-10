<?php
require_once 'config.php';

if (isset($_GET['id'])) {
    $program = getProgramById($_GET['id']);
    echo json_encode($program);
}
?>