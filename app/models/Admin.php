<?php
// app/models/Admin.php
class Admin {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function getTeachers() {
        // For simplicity, we'll use session storage for teachers
        if (!isset($_SESSION['teachers'])) {
            $_SESSION['teachers'] = [];
        }
        return $_SESSION['teachers'];
    }
    
    public function addTeacher($teacherName) {
        if (!isset($_SESSION['teachers'])) {
            $_SESSION['teachers'] = [];
        }
        $_SESSION['teachers'][] = $teacherName;
        return true;
    }
    
    public function updateTeacher($index, $newName) {
        if (isset($_SESSION['teachers'][$index])) {
            $_SESSION['teachers'][$index] = $newName;
            return true;
        }
        return false;
    }
    
    public function deleteTeacher($index) {
        if (isset($_SESSION['teachers'][$index])) {
            unset($_SESSION['teachers'][$index]);
            $_SESSION['teachers'] = array_values($_SESSION['teachers']); // Reindex array
            return true;
        }
        return false;
    }
    
    public function getAllStudents() {
        $result = $this->db->student_conn->query(
            "SELECT id, fullname, username, email FROM student_registration_db"
        );
        
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        
        return $students;
    }
    
    public function getStudent($studentId) {
        $stmt = $this->db->student_conn->prepare(
            "SELECT * FROM student_registration_db WHERE id = ?"
        );
        
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }
    
    public function updateStudent($studentId, $data) {
        $name = $data['name'] ?? '';
        $username = $data['username'] ?? '';
        $email = $data['email'] ?? '';
        
        // Get current values if fields are empty
        if (empty($name) || empty($username) || empty($email)) {
            $current = $this->getStudent($studentId);
            if (empty($name)) $name = $current['fullname'];
            if (empty($username)) $username = $current['username'];
            if (empty($email)) $email = $current['email'];
        }
        
        $stmt = $this->db->student_conn->prepare(
            "UPDATE student_registration_db 
             SET fullname = ?, username = ?, email = ? 
             WHERE id = ?"
        );
        
        $stmt->bind_param("sssi", $name, $username, $email, $studentId);
        
        return $stmt->execute();
    }
    
    public function deleteStudent($studentId) {
        $stmt = $this->db->student_conn->prepare(
            "DELETE FROM student_registration_db WHERE id = ?"
        );
        
        $stmt->bind_param("i", $studentId);
        
        return $stmt->execute();
    }

    // Add to app/models/Admin.php
public function getStudentCount() {
    $result = $this->db->student_conn->query(
        "SELECT COUNT(*) as count FROM student_registration_db"
    );
    
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['count'];
    }
    
    return 0;
}
}
?>