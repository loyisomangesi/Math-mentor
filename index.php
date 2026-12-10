<?php
session_start();
require_once 'config.php';

// Handle form submissions
$message = '';
$message_type = '';

// Add Program
if (isset($_POST['add_program'])) {
    $result = addProgram(
        $_POST['program_name'],
        $_POST['description'],
        $_POST['tutor_name'],
        $_POST['tutor_contact'],
        $_POST['duration_weeks'],
        $_POST['level']
    );
    
    if ($result == 'success') {
        $message = "Program added successfully!";
        $message_type = "success";
    } else {
        $message = $result;
        $message_type = "error";
    }
}

// Edit Program
if (isset($_POST['edit_program'])) {
    $result = editProgram(
        $_POST['program_id'],
        $_POST['program_name'],
        $_POST['description'],
        $_POST['tutor_name'],
        $_POST['tutor_contact'],
        $_POST['duration_weeks'],
        $_POST['level']
    );
    
    if ($result == 'success') {
        $message = "Program updated successfully!";
        $message_type = "success";
    } else {
        $message = $result;
        $message_type = "error";
    }
}

// Delete Program
if (isset($_GET['delete'])) {
    $result = deleteProgram($_GET['delete']);
    
    if ($result == 'success') {
        $message = "Program deleted successfully!";
        $message_type = "success";
    } else {
        $message = $result;
        $message_type = "error";
    }
}

// Enrol Student
if (isset($_POST['enrol_student'])) {
    $result = enrolStudent(
        $_POST['program_id'],
        $_POST['student_name'],
        $_POST['grade_level'],
        $_POST['learning_goal']
    );
    
    if ($result == 'success') {
        $message = "Student enrolled successfully!";
        $message_type = "success";
    } else {
        $message = $result;
        $message_type = "error";
    }
}

// Update Progress
if (isset($_POST['update_progress'])) {
    $result = updateProgress(
        $_POST['enrolment_id'],
        isset($_POST['is_present']) ? 1 : 0,
        $_POST['test_score'],
        $_POST['feedback']
    );
    
    if ($result == 'success') {
        $message = "Progress updated successfully!";
        $message_type = "success";
    } else {
        $message = $result;
        $message_type = "error";
    }
}

// Get all programs
$programs = getAllPrograms();

// Search and Filter
$search_term = isset($_GET['search']) ? $_GET['search'] : '';
$filter_level = isset($_GET['level']) ? $_GET['level'] : '';

$filtered_programs = $programs;
if ($search_term) {
    $filtered_programs = array_filter($programs, function($program) use ($search_term) {
        return stripos($program['program_name'], $search_term) !== false ||
               stripos($program['tutor_name'], $search_term) !== false;
    });
}
if ($filter_level) {
    $filtered_programs = array_filter($programs, function($program) use ($filter_level) {
        return $program['level'] == $filter_level;
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MathMentor - Tutoring Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        nav {
            background: #f8f9fa;
            padding: 15px;
            display: flex;
            gap: 10px;
            border-bottom: 1px solid #e0e0e0;
            flex-wrap: wrap;
        }
        
        .nav-btn {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .nav-btn:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        
        .content {
            padding: 30px;
        }
        
        .section {
            display: none;
            animation: fadeIn 0.5s;
        }
        
        .section.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        button:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        table th {
            background: #667eea;
            color: white;
        }
        
        table tr:hover {
            background: #f8f9fa;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            animation: slideDown 0.3s;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .btn-edit, .btn-delete, .btn-view {
            padding: 5px 10px;
            margin: 0 2px;
            font-size: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .btn-edit {
            background: #ffc107;
            color: #333;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-view {
            background: #28a745;
            color: white;
        }
        
        .search-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .search-filter input, .search-filter select {
            flex: 1;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
        }
        
        .progress-bar {
            width: 100%;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            height: 20px;
        }
        
        .progress-fill {
            background: linear-gradient(90deg, #667eea, #764ba2);
            height: 100%;
            transition: width 0.3s;
            text-align: center;
            color: white;
            font-size: 12px;
            line-height: 20px;
        }
        
        .enrolment-list {
            margin-top: 20px;
        }
        
        .enrolment-item {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
        }
        
        h2, h3 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
            }
            
            table {
                font-size: 12px;
            }
            
            table th, table td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 MathMentor</h1>
            <p>Mathematics Tutoring Management System</p>
        </header>
        
        <nav>
            <button class="nav-btn" onclick="showSection('view')">📋 View Programs</button>
            <button class="nav-btn" onclick="showSection('add')">➕ Add Program</button>
            <button class="nav-btn" onclick="showSection('enrol')">📝 Enrol Student</button>
            <button class="nav-btn" onclick="showSection('progress')">📊 Track Progress</button>
        </nav>
        
        <div class="content">
            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <!-- View Programs Section -->
            <div id="view" class="section active">
                <h2>📋 Available Tutoring Programs</h2>
                
                <div class="search-filter">
                    <form method="GET" style="display: flex; gap: 15px; width: 100%; flex-wrap: wrap;">
                        <input type="text" name="search" placeholder="Search by program or tutor..." value="<?php echo htmlspecialchars($search_term); ?>">
                        <select name="level">
                            <option value="">All Levels</option>
                            <option value="Beginner" <?php echo $filter_level == 'Beginner' ? 'selected' : ''; ?>>Beginner</option>
                            <option value="Intermediate" <?php echo $filter_level == 'Intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                            <option value="Advanced" <?php echo $filter_level == 'Advanced' ? 'selected' : ''; ?>>Advanced</option>
                        </select>
                        <button type="submit">🔍 Search</button>
                    </form>
                </div>
                
                <?php if (count($filtered_programs) > 0): ?>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Program Name</th>
                                <th>Tutor</th>
                                <th>Duration</th>
                                <th>Level</th>
                                <th>Enrolled</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filtered_programs as $program): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($program['program_name']); ?></strong><br><small><?php echo htmlspecialchars($program['description']); ?></small></td>
                                <td><?php echo htmlspecialchars($program['tutor_name']); ?><br><small><?php echo htmlspecialchars($program['tutor_contact']); ?></small></td>
                                <td><?php echo $program['duration_weeks']; ?> weeks</td>
                                <td><?php echo $program['level']; ?></td>
                                <td><?php echo getEnrolmentCount($program['id']); ?></td>
                                <td>
                                    <button class="btn-edit" onclick="editProgram(<?php echo $program['id']; ?>)">Edit</button>
                                    <button class="btn-delete" onclick="deleteProgram(<?php echo $program['id']; ?>)">Delete</button>
                                    <button class="btn-view" onclick="viewStudents(<?php echo $program['id']; ?>, '<?php echo htmlspecialchars($program['program_name']); ?>')">Students</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p style="text-align: center; padding: 40px;">No programs found. Click "Add Program" to get started!</p>
                <?php endif; ?>
            </div>
            
            <!-- Add Program Section -->
            <div id="add" class="section">
                <h2>➕ Add New Tutoring Program</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Program Name *</label>
                        <input type="text" name="program_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3" placeholder="Describe what topics will be covered..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Tutor Name *</label>
                        <input type="text" name="tutor_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Tutor Contact (Email/Phone)</label>
                        <input type="text" name="tutor_contact" placeholder="e.g., tutor@mathmentor.com or (555) 123-4567">
                    </div>
                    
                    <div class="form-group">
                        <label>Duration (weeks) *</label>
                        <input type="number" name="duration_weeks" required min="1">
                    </div>
                    
                    <div class="form-group">
                        <label>Level *</label>
                        <select name="level" required>
                            <option value="">Select Level</option>
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Advanced">Advanced</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="add_program">Add Program</button>
                </form>
            </div>
            
            <!-- Enrol Student Section -->
            <div id="enrol" class="section">
                <h2>📝 Enrol Student</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Select Program *</label>
                        <select name="program_id" required>
                            <option value="">Choose a program...</option>
                            <?php foreach ($programs as $program): ?>
                                <option value="<?php echo $program['id']; ?>"><?php echo htmlspecialchars($program['program_name']); ?> (<?php echo $program['level']; ?>) - <?php echo $program['tutor_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Student Name *</label>
                        <input type="text" name="student_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Grade Level *</label>
                        <input type="text" name="grade_level" placeholder="e.g., Grade 8, Grade 10, College Freshman" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Learning Goal</label>
                        <textarea name="learning_goal" rows="2" placeholder="What does the student want to achieve? (e.g., Master algebra, Prepare for calculus)"></textarea>
                    </div>
                    
                    <button type="submit" name="enrol_student">Enrol Student</button>
                </form>
            </div>
            
            <!-- Track Progress Section -->
            <div id="progress" class="section">
                <h2>📊 Track Student Progress</h2>
                
                <?php
                $programs_with_students = [];
                foreach ($programs as $program) {
                    $students = getEnrolledStudents($program['id']);
                    if (count($students) > 0) {
                        $programs_with_students[] = ['program' => $program, 'students' => $students];
                    }
                }
                ?>
                
                <?php if (count($programs_with_students) > 0): ?>
                    <?php foreach ($programs_with_students as $data): ?>
                        <div class="card">
                            <h3><?php echo htmlspecialchars($data['program']['program_name']); ?></h3>
                            <p><strong>Tutor:</strong> <?php echo htmlspecialchars($data['program']['tutor_name']); ?></p>
                            
                            <div class="enrolment-list">
                                <h4>Enrolled Students:</h4>
                                <?php foreach ($data['students'] as $student): ?>
                                    <div class="enrolment-item">
                                        <strong><?php echo htmlspecialchars($student['student_name']); ?></strong> 
                                        (Grade: <?php echo htmlspecialchars($student['grade_level']); ?>)
                                        
                                        <div class="progress-bar" style="margin: 10px 0;">
                                            <div class="progress-fill" style="width: <?php echo isset($student['progress_percentage']) ? $student['progress_percentage'] : 0; ?>%;">
                                                <?php echo isset($student['progress_percentage']) ? $student['progress_percentage'] : 0; ?>%
                                            </div>
                                        </div>
                                        
                                        <form method="POST" style="margin-top: 15px;">
                                            <input type="hidden" name="enrolment_id" value="<?php echo $student['id']; ?>">
                                            
                                            <div class="form-group" style="margin-bottom: 10px;">
                                                <label style="display: inline-block; margin-right: 10px;">
                                                    <input type="checkbox" name="is_present"> Mark Present Today
                                                </label>
                                            </div>
                                            
                                            <div class="form-group" style="margin-bottom: 10px;">
                                                <label>Test Score (0-10)</label>
                                                <input type="number" name="test_score" min="0" max="10" step="0.5" style="width: 150px;">
                                            </div>
                                            
                                            <div class="form-group" style="margin-bottom: 10px;">
                                                <label>Feedback / Progress Notes</label>
                                                <textarea name="feedback" rows="2" placeholder="Add notes about student's progress, areas for improvement, etc."></textarea>
                                            </div>
                                            
                                            <button type="submit" name="update_progress">Update Progress</button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; padding: 40px;">No students enrolled yet. Go to the Enrol Student section to add students.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Edit Program Modal -->
    <div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;">
        <div style="background:white; max-width:600px; margin:50px auto; padding:30px; border-radius:15px;">
            <h2>✏️ Edit Program</h2>
            <form method="POST" id="editForm">
                <input type="hidden" name="program_id" id="edit_program_id">
                <div class="form-group">
                    <label>Program Name</label>
                    <input type="text" name="program_name" id="edit_program_name" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="edit_description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Tutor Name</label>
                    <input type="text" name="tutor_name" id="edit_tutor_name" required>
                </div>
                <div class="form-group">
                    <label>Tutor Contact</label>
                    <input type="text" name="tutor_contact" id="edit_tutor_contact">
                </div>
                <div class="form-group">
                    <label>Duration (weeks)</label>
                    <input type="number" name="duration_weeks" id="edit_duration_weeks" required>
                </div>
                <div class="form-group">
                    <label>Level</label>
                    <select name="level" id="edit_level">
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>
                <button type="submit" name="edit_program">Update Program</button>
                <button type="button" onclick="closeModal()" style="background:#6c757d;">Cancel</button>
            </form>
        </div>
    </div>
    
    <!-- View Students Modal -->
    <div id="studentsModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;">
        <div style="background:white; max-width:800px; margin:50px auto; padding:30px; border-radius:15px;">
            <h2 id="modal_title">Enrolled Students</h2>
            <div id="students_list"></div>
            <button type="button" onclick="closeStudentsModal()" style="margin-top:20px;">Close</button>
        </div>
    </div>
    
    <script>
        function showSection(sectionId) {
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById(sectionId).classList.add('active');
        }
        
        function editProgram(id) {
            fetch(`get_program.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_program_id').value = data.id;
                    document.getElementById('edit_program_name').value = data.program_name;
                    document.getElementById('edit_description').value = data.description || '';
                    document.getElementById('edit_tutor_name').value = data.tutor_name;
                    document.getElementById('edit_tutor_contact').value = data.tutor_contact || '';
                    document.getElementById('edit_duration_weeks').value = data.duration_weeks;
                    document.getElementById('edit_level').value = data.level;
                    document.getElementById('editModal').style.display = 'block';
                });
        }
        
        function deleteProgram(id) {
            if (confirm('Are you sure you want to delete this program? This will also delete all enrolments!')) {
                window.location.href = `?delete=${id}`;
            }
        }
        
        function viewStudents(programId, programName) {
            fetch(`get_students.php?program_id=${programId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modal_title').innerHTML = `📖 Students in ${programName}`;
                    let html = '<table style="width:100%; border-collapse:collapse;"><thead><tr style="background:#667eea; color:white;"><th style="padding:10px;">Student Name</th><th style="padding:10px;">Grade</th><th style="padding:10px;">Learning Goal</th><th style="padding:10px;">Progress</th></tr></thead><tbody>';
                    data.forEach(student => {
                        html += `<tr style="border-bottom:1px solid #e0e0e0;">
                            <td style="padding:10px;"><strong>${student.student_name}</strong></td>
                            <td style="padding:10px;">${student.grade_level}</td>
                            <td style="padding:10px;">${student.learning_goal || '-'}</td>
                            <td style="padding:10px;">
                                <div class="progress-bar" style="width:100px; height:10px;">
                                    <div class="progress-fill" style="width:${student.progress_percentage || 0}%; height:10px;"></div>
                                </div>
                                ${student.progress_percentage || 0}%
                            </td>
                        </tr>`;
                    });
                    html += '</tbody></table>';
                    document.getElementById('students_list').innerHTML = html;
                    document.getElementById('studentsModal').style.display = 'block';
                });
        }
        
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        function closeStudentsModal() {
            document.getElementById('studentsModal').style.display = 'none';
        }
    </script>
</body>
</html>