<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Task extends Model
{

use HasFactory, SoftDeletes;


protected $fillable=[

'project_id',
'assignee_id',
'titulo',
'descripcion',
'estado',
'prioridad',
'due_date'

];



public function project()
{

return $this->belongsTo(Project::class);

}



public function assignee()
{

return $this->belongsTo(User::class,'assignee_id');

}



public function comments()
{

return $this->hasMany(Comment::class);

}


}