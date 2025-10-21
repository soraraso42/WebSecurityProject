<?php
class Student {
    private $studentId;
    private $name;
    private $phoneNumber;
    
    private $messages;
    
    public function __construct($studentId, $name, $phoneNumber)
    {
        $this->studentId = $studentId;
        $this->name = $name;
        $this->phoneNumber = $phoneNumber;
        
        $this->messages = array();
    }
    
    public function getstudentId() {
        return $this->studentId;
    }

    public function getName() {
        return $this->name;
    }

    public function getPhoneNumber() {
        return $this->phoneNumber;
    }
}

