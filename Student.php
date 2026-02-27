<?php
    class Student{
        private $id;
        private $firstname;
        private $lastname;
        private $course;
        private $grade;

        public function __construct($id, $firstname, $lastname, $course, $grade){
            $this->id = $id;
            $this->firstname = $firstname;
            $this->lastname = $lastname;
            $this->course = $course;
            $this->grade = $grade;
        }
        
        public function getId(){
            return $this->id;
        }

        public function getFirstname(){
            return $this->firstname;
        }

        public function getLastname(){
            return $this->lastname;
        }

        public function getCourse(){
            return $this->course;
        }

        public function getGrade(){
            return $this->grade;
        }

        public function display() {
        return "
        <tr>
            <td>{$this->id}</td>
            <td>{$this->firstname}</td>
            <td>{$this->lastname}</td>
            <td>{$this->course}</td>
            <td>{$this->grade}</td>
            <td>
                <a href='process.php?delete={$this->id}'>Delete</a>
            </td>
        </tr>
        ";
    }
    }
?>