<?php
/**
 * Model layer: the only file that talks to the database.
 * Every function returns plain data (arrays / domain objects), never HTML.
 */

function databaseFailure($error) {
    error_log('Coach Scheduler database error: ' . $error->getMessage());
    http_response_code(500);
    exit('A database error occurred.');
}

function dbConnect() {
    $user = getenv('COACH_DB_USER');
    $pass = getenv('COACH_DB_PASSWORD');
    if (!is_string($user) || trim($user) === '' || strtolower(trim($user)) === 'root'
        || !is_string($pass) || $pass === '') {
        http_response_code(500);
        exit('Database configuration is required.');
    }
    $host = getenv('COACH_DB_HOST') ?: 'localhost';
    $port = getenv('COACH_DB_PORT') ?: '3308';
    if (!preg_match('/^[0-9]+$/D', $port) || !preg_match('/^[a-zA-Z0-9_.:-]+$/D', $host)) {
        http_response_code(500);
        exit('Database configuration is invalid.');
    }
    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=coach_scheduler;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        return $pdo;
    } catch (PDOException $e) {
        databaseFailure($e);
    }
}

// ---------- Coaches ----------

function addCoach($post) {
    $pdo = dbConnect();
    try {
        $sql = "INSERT INTO coach (coachID, coachName, coachPhone, coachEmail)
                VALUES (:coachID, :coachName, :coachPhone, :coachEmail)";
        $stm = $pdo->prepare($sql);
        $stm->bindParam(":coachID", $post['coachID']);
        $stm->bindParam(":coachName", $post['coachName']);
        $stm->bindParam(":coachPhone", $post['coachPhone']);
        $stm->bindParam(":coachEmail", $post['coachEmail']);
        $stm->execute();
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
}

function getAllCoaches() {
    $pdo = dbConnect();
    $result = [];
    try {
        $stm = $pdo->query("SELECT * FROM coach ORDER BY coachName");
        while ($row = $stm->fetch()) {
            $result[] = new Coach($row['coachID'], $row['coachName'], $row['coachPhone'], $row['coachEmail']);
        }
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
    return $result;
}

function getCoachById($coachID) {
    $pdo = dbConnect();
    $coach = null;
    try {
        $stm = $pdo->prepare("SELECT * FROM coach WHERE coachID = :coachID");
        $stm->bindParam(":coachID", $coachID);
        $stm->execute();
        $row = $stm->fetch();
        if ($row) {
            $coach = new Coach($row['coachID'], $row['coachName'], $row['coachPhone'], $row['coachEmail']);
        }
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
    return $coach;
}

// ---------- Classes ----------

function addClass($post) {
    $pdo = dbConnect();
    try {
        $sql = "INSERT INTO class (classID, className, classDay, classTime, coachID)
                VALUES (:classID, :className, :classDay, :classTime, NULL)";
        $stm = $pdo->prepare($sql);
        $stm->bindParam(":classID", $post['classID']);
        $stm->bindParam(":className", $post['className']);
        $stm->bindParam(":classDay", $post['classDay']);
        $stm->bindParam(":classTime", $post['classTime']);
        $stm->execute();
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
}

function getAllClasses() {
    $pdo = dbConnect();
    $result = [];
    try {
        $stm = $pdo->query("SELECT * FROM class ORDER BY classDay, classTime");
        while ($row = $stm->fetch()) {
            $result[] = new Classe($row['classID'], $row['className'], $row['classDay'], $row['classTime'], $row['coachID']);
        }
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
    return $result;
}

function getClassById($classID) {
    $pdo = dbConnect();
    $class = null;
    try {
        $stm = $pdo->prepare("SELECT * FROM class WHERE classID = :classID");
        $stm->bindParam(":classID", $classID);
        $stm->execute();
        $row = $stm->fetch();
        if ($row) {
            $class = new Classe($row['classID'], $row['className'], $row['classDay'], $row['classTime'], $row['coachID']);
        }
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
    return $class;
}

function deleteClass($classID) {
    $pdo = dbConnect();
    try {
        $stm = $pdo->prepare("DELETE FROM class WHERE classID = :classID");
        $stm->bindParam(":classID", $classID);
        $stm->execute();
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
}

function getUnassignedClasses() {
    $pdo = dbConnect();
    $result = [];
    try {
        $stm = $pdo->query("SELECT * FROM class WHERE coachID IS NULL ORDER BY classDay, classTime");
        while ($row = $stm->fetch()) {
            $result[] = new Classe($row['classID'], $row['className'], $row['classDay'], $row['classTime'], $row['coachID']);
        }
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
    return $result;
}

// ---------- Coach <-> Class assignment ----------

function assignCoachToClass($coachID, $classID) {
    $pdo = dbConnect();
    try {
        $stm = $pdo->prepare("UPDATE class SET coachID = :coachID WHERE classID = :classID");
        $stm->bindParam(":coachID", $coachID);
        $stm->bindParam(":classID", $classID);
        $stm->execute();
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
}

function unassignCoachFromClass($classID) {
    $pdo = dbConnect();
    try {
        $stm = $pdo->prepare("UPDATE class SET coachID = NULL WHERE classID = :classID");
        $stm->bindParam(":classID", $classID);
        $stm->execute();
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
}

function getClassesByCoach($coachID) {
    $pdo = dbConnect();
    $result = [];
    try {
        $stm = $pdo->prepare("SELECT * FROM class WHERE coachID = :coachID ORDER BY classDay, classTime");
        $stm->bindParam(":coachID", $coachID);
        $stm->execute();
        while ($row = $stm->fetch()) {
            $result[] = new Classe($row['classID'], $row['className'], $row['classDay'], $row['classTime'], $row['coachID']);
        }
    } catch (PDOException $e) {
        databaseFailure($e);
    }
    $pdo = null;
    return $result;
}
