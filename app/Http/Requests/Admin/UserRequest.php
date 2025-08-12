<?php

namespace App\Http\Requests\Admin;

use App\Models\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $emailRule = $this->isMethod('POST') ? 'unique:admins,email' : 'unique:admins,email,'.$this->route('user')->id;
        return [
            'role'     => ['required','integer','exists:roles,id'],
            'name'     => ['required','string','max:255'],
            'email'    => ['required','string','email','max:50',$emailRule],
            'phone'    => ['nullable','string','max:50'],
            'password' => [$this->isMethod('POST') ? 'required':'nullable','confirmed',Rules\Password::defaults()],
            'avatar'   => ['nullable','image',image_allowed_extensions()]
        ];
    }

    /**
     * Update or store current requested data
     *
     */
    public function saved(?Admin $admin = null) : bool
    {
        $input = $this->validated();
        $input['role_id'] = $this->role;
        $avatar           = $this->isMethod('PUT') ? $admin->avatar : null;
        $input['avatar']  = $this->hasFile('avatar') ? file_upload($this->avatar, 'admin', $avatar) : $avatar;

        $this->isMethod('POST') ? Admin::query()->create($input) : $admin->update($input);

        return true;
    }
}
