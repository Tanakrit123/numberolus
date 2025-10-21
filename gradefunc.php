<?php // Function to calculate the grade based on a score
function calculateGrade($score)
{
    if ($score >= 80 && $score <= 100) {
        return 'A';
    } elseif ($score >= 75 && $score <= 79) {
        return 'B+';
    } elseif ($score >= 70 && $score <= 74) {
        return 'B';
    } elseif ($score >= 65 && $score <= 69) {
        return 'C+';
    } elseif ($score >= 60 && $score <= 64) {
        return 'C';
    } elseif ($score >= 55 && $score <= 59) {
        return 'D+';
    } elseif ($score >= 50 && $score <= 54) {
        return 'D';
    } else {
        return 'F';
    }
}