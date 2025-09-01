<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GradeRule;
use App\Models\GradingSystem;
use App\Models\User;

class FinalMark extends Model
{
    use HasFactory;

    protected $fillable = [
        'calculated_marks',
        'final_marks',
        'note',
        'student_id',
        'class_id',
        'section_id',
        'course_id',
        'semester_id',
        'session_id',
    ];

    /**
     * Relationship: FinalMark belongs to a Student (User)
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the related grading system for this student's class, semester, and session
     */
    public function gradingSystem()
    {
        return GradingSystem::where('class_id', $this->class_id)
            ->where('semester_id', $this->semester_id)
            ->where('session_id', $this->session_id)
            ->first();
    }

    /**
     * Get the matching grade rule for this student's calculated_marks
     */
    public function gradeRule()
    {
        $gradingSystem = $this->gradingSystem();

        if (!$gradingSystem) {
            return null;
        }

        return GradeRule::where('grading_system_id', $gradingSystem->id)
            ->where('start_at', '<=', $this->calculated_marks)
            ->where('end_at', '>=', $this->calculated_marks)
            ->first();
    }

    /**
     * Accessor for 'point' (based on calculated_marks and GradeRule)
     */
    public function getPointAttribute()
    {
        $rule = $this->gradeRule();
        return $rule ? $rule->point : null;
    }

    /**
     * Accessor for 'grade' (based on calculated_marks and GradeRule)
     */
    public function getGradeAttribute()
    {
        $rule = $this->gradeRule();
        return $rule ? $rule->grade : null;
    }

    /**
     * Optionally include point and grade in JSON output
     */
    protected $appends = ['point', 'grade'];
}
