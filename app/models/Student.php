<?php
// app/models/Student.php
class Student {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function register($data) {
        $fullname = $data['fullname'];
        $email = $data['email'];
        $dob = $data['dob'];
        $username = $data['username'];
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $stmt = $this->db->student_conn->prepare(
            "INSERT INTO student_registration_db (fullname, email, dob, username, password) 
             VALUES (?, ?, ?, ?, ?)"
        );
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param("sssss", $fullname, $email, $dob, $username, $password);
        
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
    
    public function login($username, $password) {
        $stmt = $this->db->student_conn->prepare(
            "SELECT * FROM student_registration_db WHERE username = ?"
        );
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                return $row;
            }
        }
        
        return false;
    }
    
    public function getProfile($student_id) {
        $stmt = $this->db->student_conn->prepare(
            "SELECT * FROM student_registration_db WHERE id = ?"
        );
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return false;
    }
    
    public function getResumePath($student_id) {
        $stmt = $this->db->student_conn->prepare(
            "SELECT resume FROM student_registration_db WHERE id = ?"
        );
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['resume'] ?? '';
        }
        
        return '';
    }
    
    public function getContactInfo($student_id) {
        $stmt = $this->db->student_conn->prepare(
            "SELECT email, phone, address FROM student_registration_db WHERE id = ?"
        );
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return ['email' => '', 'phone' => '', 'address' => ''];
    }
    
    public function getProjects($student_id) {
        // First check if student_projects table exists
        $tableCheck = $this->db->student_conn->query(
            "SHOW TABLES LIKE 'student_projects'"
        );
        
        if ($tableCheck->num_rows === 0) {
            // Table doesn't exist, return empty array
            return [
                'project1_img' => '',
                'project1_desc' => '',
                'project2_img' => '',
                'project2_desc' => ''
            ];
        }
        
        $stmt = $this->db->student_conn->prepare(
            "SELECT project1_img, project1_desc, project2_img, project2_desc 
             FROM student_projects WHERE student_id = ?"
        );
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        // Return empty array if no projects found
        return [
            'project1_img' => '',
            'project1_desc' => '',
            'project2_img' => '',
            'project2_desc' => ''
        ];
    }
    
    public function updateHomeProfile($student_id, $about_me, $project1, $project2, $profile_img) {
        $stmt = $this->db->student_conn->prepare(
            "UPDATE student_registration_db 
             SET about_me = ?, project1 = ?, project2 = ?, profile_img = ? 
             WHERE id = ?"
        );
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param("ssssi", $about_me, $project1, $project2, $profile_img, $student_id);
        
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
    
    public function updateResume($student_id, $resume_path) {
        $stmt = $this->db->student_conn->prepare(
            "UPDATE student_registration_db SET resume = ? WHERE id = ?"
        );
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param("si", $resume_path, $student_id);
        
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
    
    public function updateProjects($student_id, $project1_desc, $project2_desc, $project1_img, $project2_img) {
        // First check if student_projects table exists, create it if not
        $tableCheck = $this->db->student_conn->query(
            "SHOW TABLES LIKE 'student_projects'"
        );
        
        if ($tableCheck->num_rows === 0) {
            // Create the student_projects table
            $createTable = $this->db->student_conn->query("
                CREATE TABLE student_projects (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    student_id INT NOT NULL,
                    project1_img VARCHAR(255),
                    project1_desc TEXT,
                    project2_img VARCHAR(255),
                    project2_desc TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (student_id) REFERENCES student_registration_db(id) ON DELETE CASCADE
                )
            ");
            
            if (!$createTable) {
                throw new Exception("Failed to create projects table: " . $this->db->student_conn->error);
            }
        }
        
        // Check if projects record exists
        $checkStmt = $this->db->student_conn->prepare(
            "SELECT * FROM student_projects WHERE student_id = ?"
        );
        
        if (!$checkStmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $checkStmt->bind_param("i", $student_id);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $checkStmt->close();
        
        if ($result->num_rows > 0) {
            // Update existing record
            $stmt = $this->db->student_conn->prepare(
                "UPDATE student_projects 
                 SET project1_desc = ?, project2_desc = ?, project1_img = ?, project2_img = ? 
                 WHERE student_id = ?"
            );
            
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->db->student_conn->error);
            }
            
            $stmt->bind_param("ssssi", $project1_desc, $project2_desc, $project1_img, $project2_img, $student_id);
        } else {
            // Insert new record
            $stmt = $this->db->student_conn->prepare(
                "INSERT INTO student_projects 
                 (student_id, project1_desc, project2_desc, project1_img, project2_img) 
                 VALUES (?, ?, ?, ?, ?)"
            );
            
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->db->student_conn->error);
            }
            
            $stmt->bind_param("issss", $student_id, $project1_desc, $project2_desc, $project1_img, $project2_img);
        }
        
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
    
    public function updateContactInfo($student_id, $phone, $address) {
        $stmt = $this->db->student_conn->prepare(
            "UPDATE student_registration_db SET phone = ?, address = ? WHERE id = ?"
        );
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param("ssi", $phone, $address, $student_id);
        
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
    
    public function updateProfileInfo($student_id, $fullname, $email, $username, $dob, $password = null) {
        if ($password) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->student_conn->prepare(
                "UPDATE student_registration_db 
                 SET fullname = ?, email = ?, username = ?, dob = ?, password = ? 
                 WHERE id = ?"
            );
            
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->db->student_conn->error);
            }
            
            $stmt->bind_param("sssssi", $fullname, $email, $username, $dob, $hashedPassword, $student_id);
        } else {
            $stmt = $this->db->student_conn->prepare(
                "UPDATE student_registration_db 
                 SET fullname = ?, email = ?, username = ?, dob = ? 
                 WHERE id = ?"
            );
            
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->db->student_conn->error);
            }
            
            $stmt->bind_param("ssssi", $fullname, $email, $username, $dob, $student_id);
        }
        
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
    
    public function checkUsernameExists($username, $exclude_id = null) {
        $sql = "SELECT id FROM student_registration_db WHERE username = ?";
        $params = [$username];
        $types = "s";
        
        if ($exclude_id) {
            $sql .= " AND id != ?";
            $params[] = $exclude_id;
            $types .= "i";
        }
        
        $stmt = $this->db->student_conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        return $result->num_rows > 0;
    }
    
    public function checkEmailExists($email, $exclude_id = null) {
        $sql = "SELECT id FROM student_registration_db WHERE email = ?";
        $params = [$email];
        $types = "s";
        
        if ($exclude_id) {
            $sql .= " AND id != ?";
            $params[] = $exclude_id;
            $types .= "i";
        }
        
        $stmt = $this->db->student_conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->db->student_conn->error);
        }
        
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        return $result->num_rows > 0;
    }
}
?>