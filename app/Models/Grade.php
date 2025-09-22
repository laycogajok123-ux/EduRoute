<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $table = 'students'; // 👈 connect to your students table
    protected $primaryKey = 'id'; // default is 'id', so this is optional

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
