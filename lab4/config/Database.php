<?php
class database {
    private string $host = "localhost";
    private string $username = "root";
    private string $password = "";
    private string $database = "lab4";
    public function getConnection()
    {
        $conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
            );
        if ($conn->connect_error) {
            die("Kết nối thất bại: " . $conn->connect_error);
        }
        $conn->set_charset("utf8mb4");
        return $conn;
    }
}
?>