<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
   use HasFactory;


    protected $fillable = [
         'task_id',
         'name',
         'google_drive_id',
         'google_drive_url',
         'mime_type',
         'file_size',
         'ai_description',
    ];

    public function task() 
    {
        return $this->belongsTo(Task::class);
    }
}
