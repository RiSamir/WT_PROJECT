<?php
// app/models/Database.php
class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    private $admin_dbname = ADMIN_DB_NAME;
    
    public $student_conn;
    public $admin_conn;
    
    public function __construct() {
        // Student database connection
        $this->student_conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        
        if ($this->student_conn->connect_error) {
            die("Student DB Connection failed: " . $this->student_conn->connect_error);
        }
        
        // Admin database connection
        $this->admin_conn = new mysqli($this->host, $this->user, $this->pass, $this->admin_dbname);
        
        if ($this->admin_conn->connect_error) {
            die("Admin DB Connection failed: " . $this->admin_conn->connect_error);
        }
    }
}
?>