<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students'; // ✅ match your table name

    protected $primaryKey = 'id';

    protected $fillable = [
        'studentID',
        'firstName',
        'lastName',
        'middleName',
        'suffix',
        'gender',
        'schoolYearTitle',
        'courseID',
        'courseTitle',
        'yearLevel',
    ];
}
