<x-admin.modal
    :title="isset($subcategory) ? 'Update subcategory' : 'Add New subcategory'"
    :action="isset($subcategory) ? route('admin.subcategory.update', $subcategory->id) : route('admin.subcategory.store')"
    :button="isset($subcategory) ? 'Update' : 'Submit'"
>
    @isset($subCategory)
        @method('PUT')
    @endisset

    <x-admin.form-group label="category" :required="false" isType="select" class="select2" column="">
        <option value="">Select Category</option>
        @foreach ($categories as $category)
        <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </x-admin.form-group>
   <x-admin.form-group label="name" placeholder="Enter subcategory name" :value="$subcategory->name ?? ''" />

</x-admin.modal>
