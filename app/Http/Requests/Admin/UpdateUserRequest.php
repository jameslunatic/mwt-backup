<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $this->route('user')->id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $this->route('user')->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,editor,viewer'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'A user with this email already exists.',
            'username.unique' => 'A user with this username already exists.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        if (!$this->expectsJson() && !$this->wantsJson()) {
            parent::failedValidation($validator);
            return;
        }

        $errors = (new ValidationException($validator))->errors();
        $failed = $validator->failed();
        $status = 422;
        $message = 'Please correct the highlighted fields.';

        if ($this->hasDuplicateError($failed, 'email')) {
            $status = 409;
            $message = 'A user with this email already exists.';
        } elseif ($this->hasDuplicateError($failed, 'username')) {
            $status = 409;
            $message = 'A user with this username already exists.';
        } elseif ($this->hasMissingRequiredFields($failed)) {
            $status = 400;
            $message = 'Required input is missing or malformed.';
        }

        throw new ValidationException($validator, response()->json([
            'message' => $message,
            'errors' => $errors,
        ], $status));
    }

    private function hasDuplicateError(array $failed, string $field): bool
    {
        return isset($failed[$field]['Unique']);
    }

    private function hasMissingRequiredFields(array $failed): bool
    {
        return isset($failed['name']['Required'])
            || isset($failed['username']['Required'])
            || isset($failed['email']['Required'])
            || isset($failed['role']['Required']);
    }
}
