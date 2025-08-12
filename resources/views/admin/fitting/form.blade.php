<x-admin.modal
    :title="isset($fitting) ? 'Update fitting' : 'Add New fitting'"
    :action="isset($fitting) ? route('admin.fitting.update', $fitting->id) : route('admin.fitting.store')"
    :button="isset($fitting) ? 'Update' : 'Submit'">
    @isset($fitting)
        @method('PUT')
    @endisset
    <x-admin.form-group label="name" placeholder="Enter fitting name" :value="$fitting->name ?? ''" />
</x-admin.modal>

