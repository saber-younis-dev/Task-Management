<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $taskId = $this->route('task')->id ?? null;

        $rules = [];
        
        // Only validate fields that are present
        if ($this->has('title')) {
            $rules['title'] = [
                'required',
                'string',
                'max:255',
                Rule::unique('tasks')->ignore($taskId),
            ];
        }
        
        if ($this->has('description')) {
            $rules['description'] = 'required|string';
        }
        
        if ($this->has('status')) {
            $rules['status'] = 'in:Pending,In Progress,Completed';
        }
        
        if ($this->has('assigned_to')) {
            $rules['assigned_to'] = 'required|exists:users,id';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'title.required' => 'Task title is required.',
            'title.unique' => 'A task with this title already exists.',
            'description.required' => 'Task description is required.',
            'assigned_to.required' => 'Please assign this task to a user.',
            'assigned_to.exists' => 'The selected user does not exist.',
        ];
    }
}
