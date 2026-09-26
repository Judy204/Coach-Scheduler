<?php
require_once __DIR__ . "/../model/model.php";

class Classe {
    public $classID;
    public $className;
    public $classDay;
    public $classTime;
    public $coachID;

    public function __construct($classID, $className, $classDay, $classTime, $coachID = null) {
        $this->classID   = $classID;
        $this->className = $className;
        $this->classDay  = $classDay;
        $this->classTime = $classTime;
        $this->coachID   = $coachID;
    }

    public function hasCoach() {
        return !empty($this->coachID);
    }
}

class Coach {
    public $coachID;
    public $coachName;
    public $coachPhone;
    public $coachEmail;

    public function __construct($coachID, $coachName, $coachPhone, $coachEmail) {
        $this->coachID    = $coachID;
        $this->coachName  = $coachName;
        $this->coachPhone = $coachPhone;
        $this->coachEmail = $coachEmail;
    }
}

/**
 * Controller: every method is a thin wrapper around a model function.
 * Views never call model functions directly.
 */
class Controller {

    public function addCoach($post) {
        addCoach($post);
    }

    public function getAllCoaches() {
        return getAllCoaches();
    }

    public function getCoachById($coachID) {
        return getCoachById($coachID);
    }

    public function addClass($post) {
        addClass($post);
    }

    public function getAllClasses() {
        return getAllClasses();
    }

    public function getClassById($classID) {
        return getClassById($classID);
    }

    public function deleteClass($classID) {
        deleteClass($classID);
    }

    public function getUnassignedClasses() {
        return getUnassignedClasses();
    }

    public function assignCoachToClass($coachID, $classID) {
        assignCoachToClass($coachID, $classID);
    }

    public function unassignCoachFromClass($classID) {
        unassignCoachFromClass($classID);
    }

    public function getClassesByCoach($coachID) {
        return getClassesByCoach($coachID);
    }
}
