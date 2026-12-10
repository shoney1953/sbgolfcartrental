<?php

class GolfCartAdmin {
    // DB stuff
    private $conn;
    private $table = 'golfcartadmin';

    public $id;
    public $firstname;
    public $lastname;
    public $email;
    public $role;
    public $username;
    public $password;


  

    // Constructor with DB
    public function __construct($db) {
      $this->conn = $db;
    }

    // Get Users
    public function read() {
      // Create query
      $query = 'SELECT * FROM ' . $this->table . ' ORDER BY lastname, firstname';

      // Prepare statement
      $stmt = $this->conn->prepare($query);

      // Execute query
      $stmt->execute();

      return $stmt;
    } // Get Single Danceclass
    public function read_single($username) {
      
          // Create query
          $query = 'SELECT * FROM ' . $this->table . ' WHERE username = :username or email = :username LIMIT 0,1'; 
  
          // Prepare statement
          $stmt = $this->conn->prepare($query);

          // Bind ID
          $stmt->bindParam('username', $username);

          // Execute query
          $stmt->execute();

          $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
         if ($row) {
         
          $this->id = $row['id'];
          $this->firstname = $row['firstname'];
          $this->lastname = $row['lastname'];
          $this->username = $row['username'];
           $this->password = $row['password'];
          $this->email = $row['email'];
            $this->role = $row['role'];
            return true;
         } else {
          return false;
         }
          // Set properties

         

    }
}
    ?>