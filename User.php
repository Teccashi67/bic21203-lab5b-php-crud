<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Insert a new user with a hashed password
    public function createUser($matric, $name, $password, $role) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ssss", $matric, $name, $hashedPassword, $role);
            $result = $stmt->execute();
            $error = $stmt->error;
            $stmt->close();

            return $result ? true : "Error: " . $error;
        }

        return "Error: " . $this->conn->error;
    }

    // Get all users
    public function getUsers() {
        $sql = "SELECT matric, name, role FROM users";
        return $this->conn->query($sql);
    }

    // Get one user by matric
    public function getUser($matric) {
        $sql = "SELECT * FROM users WHERE matric = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("s", $matric);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
            return $user;
        }

        return null;
    }

    // Update user's name and role
    public function updateUser($matric, $name, $role) {
        $sql = "UPDATE users SET name = ?, role = ? WHERE matric = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("sss", $name, $role, $matric);
            $result = $stmt->execute();
            $error = $stmt->error;
            $stmt->close();

            return $result ? true : "Error: " . $error;
        }

        return "Error: " . $this->conn->error;
    }

    // Delete user by matric
    public function deleteUser($matric) {
        $sql = "DELETE FROM users WHERE matric = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("s", $matric);
            $result = $stmt->execute();
            $error = $stmt->error;
            $stmt->close();

            return $result ? true : "Error: " . $error;
        }

        return "Error: " . $this->conn->error;
    }
}
?>
