<x-admin.modal :title="isset($size) ? 'Update size' : 'Add New size'" :action="isset($size) ? route('admin.size.update', $size->id) : route('admin.size.store')" :button="isset($size) ? 'Update' : 'Submit'">
    @isset($size)
        @method('PUT')
    @endisset

    <x-admin.form-group label="name" placeholder="Enter size name" :value="$size->name ?? ''" />

</x-admin.modal>
