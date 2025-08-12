<x-admin.modal
    enctype="multipart/form-data"
    :title="isset($category) ? 'Update category' : 'Add New category'"
    :action="isset($category) ? route('admin.category.update', $category->id) : route('admin.category.store')"
    :button="isset($category) ? 'Update' : 'Submit'"
>
    @isset($category)
        @method('PUT')
    @endisset

    <x-admin.form-group label="name" placeholder="Enter color name" :value="$category->name ?? ''" />
    <x-admin.form-group label="image" for="image" :required="false" type="file"
    data-show-image="show_category_image" />


</x-admin.modal>
