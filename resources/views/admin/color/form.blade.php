<x-admin.modal
    :title="isset($color) ? 'Update color' : 'Add New color'"
    :action="isset($color) ? route('admin.color.update', $color->id) : route('admin.color.store')"
    :button="isset($color) ? 'Update' : 'Submit'"
>
    @isset($color)
        @method('PUT')
    @endisset

    <x-admin.form-group label="name" placeholder="Enter color name" :value="$color->name ?? ''" />
    <x-admin.form-group label="code" placeholder="Enter color code" :value="$color->code ?? ''" />



</x-admin.modal>
