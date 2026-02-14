<?php
/**
 * SECURE DATABASE HELPER FUNCTIONS
 * 
 * These functions make it easier to use prepared statements throughout your application.
 * They handle the repetitive parts of prepared statements and provide a cleaner API.
 * 
 * Usage examples are provided for each function.
 */

/**
 * Execute a prepared SELECT query and return all results
 * 
 * @param mysqli $mysqli Database connection
 * @param string $query SQL query with ? placeholders
 * @param string $types Parameter types (e.g., "sis" for string, int, string)
 * @param array $params Array of parameters
 * @return array|false Array of results or false on error
 * 
 * Example:
 * $results = db_select($mysqli, "SELECT * FROM players WHERE username=?", "s", [$username]);
 */
function db_select($mysqli, $query, $types = "", $params = []) {
    $stmt = $mysqli->prepare($query);
    if (!$stmt) {
        error_log("Prepare failed: " . $mysqli->error);
        return false;
    }
    
    if ($types && count($params) > 0) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    $stmt->close();
    return $data;
}

/**
 * Execute a prepared SELECT query and return single row
 * 
 * @param mysqli $mysqli Database connection
 * @param string $query SQL query with ? placeholders
 * @param string $types Parameter types
 * @param array $params Array of parameters
 * @return array|null Single row or null if not found
 * 
 * Example:
 * $user = db_select_one($mysqli, "SELECT * FROM players WHERE id=?", "i", [$user_id]);
 */
function db_select_one($mysqli, $query, $types = "", $params = []) {
    $results = db_select($mysqli, $query, $types, $params);
    return $results ? $results[0] ?? null : null;
}

/**
 * Execute a prepared INSERT query
 * 
 * @param mysqli $mysqli Database connection
 * @param string $query SQL query with ? placeholders
 * @param string $types Parameter types
 * @param array $params Array of parameters
 * @return int|false Insert ID on success, false on error
 * 
 * Example:
 * $new_id = db_insert($mysqli, "INSERT INTO players (username, email) VALUES (?, ?)", "ss", [$username, $email]);
 */
function db_insert($mysqli, $query, $types = "", $params = []) {
    $stmt = $mysqli->prepare($query);
    if (!$stmt) {
        error_log("Prepare failed: " . $mysqli->error);
        return false;
    }
    
    if ($types && count($params) > 0) {
        $stmt->bind_param($types, ...$params);
    }
    
    $success = $stmt->execute();
    $insert_id = $mysqli->insert_id;
    $stmt->close();
    
    return $success ? $insert_id : false;
}

/**
 * Execute a prepared UPDATE query
 * 
 * @param mysqli $mysqli Database connection
 * @param string $query SQL query with ? placeholders
 * @param string $types Parameter types
 * @param array $params Array of parameters
 * @return int|false Number of affected rows, or false on error
 * 
 * Example:
 * $affected = db_update($mysqli, "UPDATE players SET money=money+? WHERE id=?", "ii", [$amount, $player_id]);
 */
function db_update($mysqli, $query, $types = "", $params = []) {
    $stmt = $mysqli->prepare($query);
    if (!$stmt) {
        error_log("Prepare failed: " . $mysqli->error);
        return false;
    }
    
    if ($types && count($params) > 0) {
        $stmt->bind_param($types, ...$params);
    }
    
    $success = $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();
    
    return $success ? $affected : false;
}

/**
 * Execute a prepared DELETE query
 * 
 * @param mysqli $mysqli Database connection
 * @param string $query SQL query with ? placeholders
 * @param string $types Parameter types
 * @param array $params Array of parameters
 * @return int|false Number of affected rows, or false on error
 * 
 * Example:
 * $deleted = db_delete($mysqli, "DELETE FROM global_chat WHERE id=?", "i", [$chat_id]);
 */
function db_delete($mysqli, $query, $types = "", $params = []) {
    return db_update($mysqli, $query, $types, $params);
}

/**
 * Check if a record exists
 * 
 * @param mysqli $mysqli Database connection
 * @param string $query SQL query with ? placeholders
 * @param string $types Parameter types
 * @param array $params Array of parameters
 * @return bool True if exists, false otherwise
 * 
 * Example:
 * $exists = db_exists($mysqli, "SELECT id FROM players WHERE username=?", "s", [$username]);
 */
function db_exists($mysqli, $query, $types = "", $params = []) {
    $results = db_select($mysqli, $query, $types, $params);
    return count($results) > 0;
}

/**
 * Count records
 * 
 * @param mysqli $mysqli Database connection
 * @param string $query SQL query with ? placeholders
 * @param string $types Parameter types
 * @param array $params Array of parameters
 * @return int Number of records
 * 
 * Example:
 * $count = db_count($mysqli, "SELECT id FROM players WHERE level>?", "i", [10]);
 */
function db_count($mysqli, $query, $types = "", $params = []) {
    $results = db_select($mysqli, $query, $types, $params);
    return count($results);
}

/**
 * Get user by username (common operation)
 * 
 * @param mysqli $mysqli Database connection
 * @param string $username Username to lookup
 * @return array|null User data or null
 */
function get_user_by_username($mysqli, $username) {
    return db_select_one($mysqli, "SELECT * FROM `players` WHERE username=?", "s", [$username]);
}

/**
 * Get user by ID (common operation)
 * 
 * @param mysqli $mysqli Database connection
 * @param int $user_id User ID to lookup
 * @return array|null User data or null
 */
function get_user_by_id($mysqli, $user_id) {
    return db_select_one($mysqli, "SELECT * FROM `players` WHERE id=?", "i", [$user_id]);
}

/**
 * Check if username is taken
 * 
 * @param mysqli $mysqli Database connection
 * @param string $username Username to check
 * @return bool True if taken, false if available
 */
function is_username_taken($mysqli, $username) {
    return db_exists($mysqli, "SELECT id FROM `players` WHERE username=?", "s", [$username]);
}

/**
 * Check if email is taken
 * 
 * @param mysqli $mysqli Database connection
 * @param string $email Email to check
 * @return bool True if taken, false if available
 */
function is_email_taken($mysqli, $email) {
    return db_exists($mysqli, "SELECT id FROM `players` WHERE email=?", "s", [$email]);
}

?>
