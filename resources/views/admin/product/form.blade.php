@extends('layouts.admin.app')
@section('content')
    <x-admin.top pageName="Product">
        <a href="{{ route('admin.product.index') }}" class="btn btn-success">Product</a>
    </x-admin.top>

    <!-- end page title -->


    <div class="col-xl-7 mx-auto">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Add a new Product</h4>

                <form id="submit" class="custom-validation" action="{{ route('admin.product.store') }}" method="post" enctype="multipart/form-data" data-redirect="{{ route('admin.product.index') }}">
                    @csrf
                    <div class="row gy-3">
                        <x-admin.form-group label="title" :value="$product->title ?? ''" placeholder="Enter color name" column="col-lg-12" />
                        <x-admin.form-group label="category" :required="false" isType="select"
                            class="select2 form-control select2-multiple" multiple="multiple"
                            data-placeholder="Select category ..." column="col-lg-6">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </x-admin.form-group>

                        <x-admin.form-group label="subcategory" :required="false" isType="select"
                            class="select2 form-control select2-multiple" multiple="multiple"
                            data-placeholder="Select sub category ..." column="col-lg-6">
                            @foreach ($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                            @endforeach
                        </x-admin.form-group>
                        <x-admin.form-group label="size" :required="false" isType="select"
                            class="select2 form-control select2-multiple" multiple="multiple"
                            data-placeholder="Select size ..." column="col-lg-6">
                            @foreach ($sizes as $size)
                                <option value="{{ $size->id }}">{{ $size->name }}</option>
                            @endforeach
                        </x-admin.form-group>
                        <x-admin.form-group label="color" :required="false" isType="select"
                        class="select2 form-control select2-multiple" multiple="multiple"
                        data-placeholder="Select color ..." column="col-lg-6">
                        @foreach ($colors as $color)
                            <option value="{{ $color->id }}">{{ $color->name }}</option>
                        @endforeach
                    </x-admin.form-group>

                        <x-admin.form-group label="fitting" :required="false" isType="select"
                            class="select2 form-control select2-multiple" multiple="multiple"
                            data-placeholder="Select sub category ..." column="col-lg-6">
                            @foreach ($fittings as $fitting)
                                <option value="{{ $fitting->id }}">{{ $fitting->name }}</option>
                            @endforeach
                        </x-admin.form-group>


                        <x-admin.form-group label="price" :value="$product->price ?? ''" placeholder="Enter price" column="col-lg-6" />
                        <x-admin.form-group label="short_description" :value="$product->short_description ?? ''" placeholder="Enter short description"
                            column="col-lg-12" />
                        <x-admin.form-group label="artwork_guide" :value="$product->artwork_guide ?? ''" placeholder="Enter artwork guide" column="col-lg-12" />


                        <x-admin.form-group label="epoxy" :value="$product->epoxy ?? ''" placeholder="Enter epoxy" column="col-lg-12" />

                        <x-admin.form-group label="weight" :value="$product->weight ?? ''" placeholder="Enter weight" column="col-lg-6" />

                        <x-admin.form-group label="height" :value="$product->height ?? ''" placeholder="Enter height" column="col-lg-6" />

                        <x-admin.form-group label="width" :value="$product->width ?? ''" placeholder="Enter width" column="col-lg-6" />

                        <x-admin.form-group label="length" :value="$product->length ?? ''" placeholder="Enter length" column="col-lg-6" />

                        <x-admin.form-group label="description" placeholder="Description" :required="false" isType="textarea" column="col-lg-12">
                           {{ $product->description ?? ''}}
                        </x-admin.form-group>

                        <x-admin.form-group label="images" for="images[]" :required="false" type="file" multiple
                            column="col-lg-12" />

                        <div class="mb-0">
                            <div>
                                {{-- <button type="submit" class="btn btn-primary waves-effect waves-light me-1">
                                    Add
                                </button> --}}
                                <x-admin.submit-button :text="isset($product) ? 'Update':'Submit'" />
                                <a href="{{ route('admin.product.index') }}" class="btn btn-secondary waves-effect">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- end form -->
            </div>
        </div>
    </div> <!-- end col -->
@endsection

