<?php
// Database settings come from the environment; the defaults suit a local XAMPP/LAMP install.
define("DB_SERVER", getenv('DB_HOST') ?: 'localhost');
define("DB_USERNAME", getenv('DB_USER') ?: 'root');
define("DB_PASSWORD", getenv('DB_PASS') ?: '');
define("DB_NAME", getenv('DB_NAME') ?: 'letter_edu');

mysqli_report(MYSQLI_REPORT_OFF);

class Database
{
    private $conn;

    public function __construct()
    {
        $this->conn = @new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

        if ($this->conn->connect_error) {
            error_log("Database connection error: " . $this->conn->connect_error);
            http_response_code(500);
            die("Database connection error.");
        }

        $this->conn->set_charset('utf8mb4');
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function executeQuery($sql, $params = [], $types = "")
    {
        $result = $this->conn->prepare($sql);

        if (!$result) {
            error_log("SQL error: " . $this->conn->error);
            return "SQL error";
        }

        if ($params) {
            $result->bind_param($types, ...$params);
        }

        if (!$result->execute()) {
            error_log("Execution error: " . $result->error);
            return "Execution error";
        }

        return $result;
    }

    function validate($value)
    {
        return htmlspecialchars(trim(stripslashes($value)), ENT_QUOTES, 'UTF-8');
    }

    public function select($table, $columns = "*", $condition = "", $params = [], $types = "")
    {
        $sql = "SELECT $columns FROM $table" . ($condition ? " WHERE $condition" : "");
        $result = $this->executeQuery($sql, $params, $types);

        if (is_string($result)) {
            return $result;
        }

        return $result->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function insert($table, $data)
    {
        $keys = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $table ($keys) VALUES ($placeholders)";
        $types = str_repeat('s', count($data));

        $result = $this->executeQuery($sql, array_values($data), $types);
        if (is_string($result)) {
            return $result;
        }

        return $this->conn->insert_id;
    }

    public function update($table, $data, $condition = "", $params = [], $types = "")
    {
        $set = implode(", ", array_map(function ($k) {
            return "$k = ?";
        }, array_keys($data)));
        $sql = "UPDATE $table SET $set" . ($condition ? " WHERE $condition" : "");
        $types = str_repeat('s', count($data)) . $types;

        $result = $this->executeQuery($sql, array_merge(array_values($data), $params), $types);
        if (is_string($result)) {
            return $result;
        }

        return $this->conn->affected_rows;
    }

    public function delete($table, $condition = "", $params = [], $types = "")
    {
        $sql = "DELETE FROM $table" . ($condition ? " WHERE $condition" : "");

        $result = $this->executeQuery($sql, $params, $types);
        if (is_string($result)) {
            return $result;
        }

        return $this->conn->affected_rows;
    }

    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Checks a password against a stored hash. Older installs stored an
     * HMAC-SHA256 digest; those still verify and report that a rehash is due.
     */
    public function verifyPassword($password, $hash, &$needsRehash = false)
    {
        if (password_get_info($hash)['algo'] !== null && password_verify($password, $hash)) {
            $needsRehash = password_needs_rehash($hash, PASSWORD_DEFAULT);
            return true;
        }

        if (preg_match('/^[0-9a-f]{64}$/', $hash) && hash_equals($hash, hash_hmac('sha256', $password, 'iqbolshoh'))) {
            $needsRehash = true;
            return true;
        }

        return false;
    }
}

/**
 * Escapes a value for HTML output.
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Starts the admin session with a hardened cookie.
 */
function start_secure_session()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}
