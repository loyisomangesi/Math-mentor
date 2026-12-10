<?php
// config.php - Database connection and core functions

// Database configuration for AMPPS
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'mysql');
define('DB_NAME', 'mathmentor');

// Create connection function
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Function to add a tutoring program
function addProgram($program_name, $description, $tutor_name, $tutor_contact, $duration_weeks, $level) {
    $conn = getConnection();
    
    if (empty($program_name) || empty($tutor_name) || empty($duration_weeks) || empty($level)) {
        return "Error: All required fields must be filled!";
    }
    
    if (!is_numeric($duration_weeks) || $duration_weeks <= 0) {
        return "Error: Duration must be a positive number!";
    }
    
    $stmt = $conn->prepare("INSERT INTO programs (program_name, description, tutor_name, tutor_contact, duration_weeks, level) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssis", $program_name, $description, $tutor_name, $tutor_contact, $duration_weeks, $level);
    
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return "success";
    } else {
        $stmt->close();
        $conn->close();
        return "Error: " . $conn->error;
    }
}

// Function to edit a program
function editProgram($id, $program_name, $description, $tutor_name, $tutor_contact, $duration_weeks, $level) {
    $conn = getConnection();
    
    if (!is_numeric($id) || $id <= 0) {
        return "Error: Invalid program ID!";
    }
    
    $stmt = $conn->prepare("UPDATE programs SET program_name=?, description=?, tutor_name=?, tutor_contact=?, duration_weeks=?, level=? WHERE id=?");
    $stmt->bind_param("ssssisi", $program_name, $description, $tutor_name, $tutor_contact, $duration_weeks, $level, $id);
    
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return "success";
    } else {
        $stmt->close();
        $conn->close();
        return "Error: " . $conn->error;
    }
}

// Function to delete a program
function deleteProgram($id) {
    $conn = getConnection();
    
    if (!is_numeric($id) || $id <= 0) {
        return "Error: Invalid program ID!";
    }
    
    $stmt = $conn->prepare("DELETE FROM programs WHERE id=?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return "success";
    } else {
        $stmt->close();
        $conn->close();
        return "Error: " . $conn->error;
    }
}

// Function to get all programs
function getAllPrograms() {
    $conn = getConnection();
    $result = $conn->query("SELECT * FROM programs ORDER BY program_name");
    $programs = [];
    
    while ($row = $result->fetch_assoc()) {
        $programs[] = $row;
    }
    
    $conn->close();
    return $programs;
}

// Function to get a single program by ID
function getProgramById($id) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM programs WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $program = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    return $program;
}

// Function to enrol a student
function enrolStudent($program_id, $student_name, $grade_level, $learning_goal) {
    $conn = getConnection();
    
    if (empty($student_name) || empty($grade_level)) {
        return "Error: Student name and grade level are required!";
    }
    
    $enrolment_date = date('Y-m-d');
    
    $stmt = $conn->prepare("INSERT INTO enrolments (program_id, student_name, grade_level, learning_goal, enrolment_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $program_id, $student_name, $grade_level, $learning_goal, $enrolment_date);
    
    if ($stmt->execute()) {
        $enrolment_id = $stmt->insert_id;
        $stmt->close();
        
        $conn2 = getConnection();
        $stmt2 = $conn2->prepare("INSERT INTO progress (enrolment_id, progress_percentage) VALUES (?, 0)");
        $stmt2->bind_param("i", $enrolment_id);
        $stmt2->execute();
        $stmt2->close();
        $conn2->close();
        
        $conn->close();
        return "success";
    } else {
        $stmt->close();
        $conn->close();
        return "Error: " . $conn->error;
    }
}

// Function to get enrolled students for a program
function getEnrolledStudents($program_id) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT e.*, p.progress_percentage FROM enrolments e LEFT JOIN progress p ON e.id = p.enrolment_id WHERE e.program_id=?");
    $stmt->bind_param("i", $program_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $students = [];
    
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    
    $stmt->close();
    $conn->close();
    return $students;
}

// Function to mark attendance and update progress
function updateProgress($enrolment_id, $is_present, $test_score, $feedback) {
    $conn = getConnection();
    
    $attendance_date = date('Y-m-d');
    
    $stmt = $conn->prepare("INSERT INTO progress (enrolment_id, attendance_date, is_present, test_score, feedback) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isiss", $enrolment_id, $attendance_date, $is_present, $test_score, $feedback);
    
    if ($stmt->execute()) {
        $stmt->close();
        
        $conn2 = getConnection();
        $stmt2 = $conn2->prepare("SELECT AVG(test_score) as avg_score FROM progress WHERE enrolment_id=? AND test_score IS NOT NULL");
        $stmt2->bind_param("i", $enrolment_id);
        $stmt2->execute();
        $result = $stmt2->get_result();
        $row = $result->fetch_assoc();
        $progress_percentage = $row['avg_score'] ? round($row['avg_score'] * 10) : 0;
        
        $stmt3 = $conn2->prepare("UPDATE progress SET progress_percentage=? WHERE enrolment_id=? ORDER BY id DESC LIMIT 1");
        $stmt3->bind_param("ii", $progress_percentage, $enrolment_id);
        $stmt3->execute();
        
        $stmt2->close();
        $stmt3->close();
        $conn2->close();
        
        $conn->close();
        return "success";
    } else {
        $stmt->close();
        $conn->close();
        return "Error: " . $conn->error;
    }
}

// Function to get enrolment count for a program
function getEnrolmentCount($program_id) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM enrolments WHERE program_id=?");
    $stmt->bind_param("i", $program_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    return $row['count'];
}
?>