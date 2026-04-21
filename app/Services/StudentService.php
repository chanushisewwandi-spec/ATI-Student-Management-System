<?php

namespace App\Services;

class StudentService
{
    public function getWelcomeMessage()
    {
        return "Welcome to the Student Management System!";
    }

    public function calculateAverage(array $marks)
    {
        return array_sum($marks) / count($marks);
    }
}
