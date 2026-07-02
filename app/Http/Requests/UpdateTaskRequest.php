<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class UpdateTaskRequest extends FormRequest
{


public function authorize(): bool
{

return true;

}



public function rules(): array
{

return [

'titulo'=>'required|string|max:255',

'descripcion'=>'nullable|string',

'estado'=>'required|string',

'prioridad'=>'required|string',

'due_date'=>'nullable|date',

'assignee_id'=>'nullable|exists:users,id'

];

}


}