<x-admin.modal :title="isset($user) ? 'Update user' : 'Add New user'"
    action="{{ isset($user) ? route('admin.user.update', $user->id) : route('admin.user.store') }}"
    :button="isset($user) ? 'Update' : 'Submit'" enctype="multipart/form-data" size="lg">
    @isset($user)
        @method('PUT')
    @endisset

    <x-admin.form-group label="role" isType="select" class="select2">
        @foreach ($roles as $role)
            <option value="{{ $role->id }}">{{ $role->name }}</option>
        @endforeach
    </x-admin.form-group>
    <x-admin.form-group label="name" placeholder="Enter user name" :value="$user->name ?? ''" />
    <x-admin.form-group label="email" type="email" placeholder="Enter user email" :value="$user->email ?? ''" />
    <x-admin.form-group label="phone" placeholder="Enter user phone" :value="$user->phone ?? ''" />

    @if (!isset($user))
        <x-admin.form-group label="password" placeholder="Enter password" />
        <x-admin.form-group label="confirm_password" for="password_confirmation" placeholder="Enter confirm password" />
    @endif

    <x-admin.form-group label="avatar" type="file" accept="image/*" data-show-image="show_user_image" />
    <div class="">
        <img src="{{ isset($user) ? uploaded_file($user->image) : '' }}" id="show_user_image" class="img-fluid" />
    </div>


</x-admin.modal>
