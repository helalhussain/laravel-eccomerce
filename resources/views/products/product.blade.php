<div class="products mb-3">
    <div class="row justify-content-center">
        @foreach ($products as $product)
        <div class="col-6 col-md-4 col-lg-4">
            <div class="product product-7 text-center">
                <figure class="product-media">
                    <span class="product-label label-new">New</span>
                    <a href="{{ route('product.product.view',$product->id)}}">
                        {{-- <img src="{{ asset('assets/images/products/product-4.jpg') }}"
                            alt="Product image" class="product-image"> --}}
                            <img src="{{ $product->images==null ? : uploaded_file($product->images[0])}}"
                            alt="Product image" class="product-image">
                    </a>

                    <div class="product-action-vertical">
                        <a href="#"
                            class="btn-product-icon btn-wishlist btn-expandable"><span>add to
                                wishlist</span></a>
                        <a href="popup/quickView.html" class="btn-product-icon btn-quickview"
                            title="Quick view"><span>Quick view</span></a>
                        <a href="#" class="btn-product-icon btn-compare"
                            title="Compare"><span>Compare</span></a>
                    </div><!-- End .product-action-vertical -->

                    {{-- <div class="product-action">
                        <a href="#" class="btn-product btn-cart"><span>add to
                                cart</span></a>
                    </div><!-- End .product-action --> --}}
                </figure><!-- End .product-media -->

                <div class="product-body">
                    <div class="product-cat">
                        <a href="#">{{ $product->categories[0]->name }}</a>
                    </div><!-- End .product-cat -->
                    <h3 class="product-title"><a href="#">{{ $product->title }}</a></h3><!-- End .product-title -->
                    <div class="product-price">
                        $60.00
                    </div><!-- End .product-price -->
                    {{-- <div class="ratings-container">
                        <div class="ratings">
                            <div class="ratings-val" style="width: 20%;"></div>
                            <!-- End .ratings-val -->
                        </div><!-- End .ratings -->
                        <span class="ratings-text">( 2 Reviews )</span>
                    </div><!-- End .rating-container --> --}}

                    {{-- <div class="product-nav product-nav-thumbs">
                        <a href="#" class="active">
                            <img src="{{ asset('assets/images/products/product-4-thumb.jpg') }}"
                                alt="product desc">
                        </a>
                        <a href="#">
                            <img src="{{ asset('assets/images/products/product-4-2-thumb.jpg') }}"
                                alt="product desc">
                        </a>

                        <a href="#">
                            <img src="{{ asset('assets/images/products/product-4-3-thumb.jpg') }}"
                                alt="product desc">
                        </a>
                    </div><!-- End .product-nav --> --}}
                </div><!-- End .product-body -->
            </div><!-- End .product -->
        </div><!-- End .col-sm-6 col-lg-4 -->
        @endforeach
    </div><!-- End .row -->
</div><!-- End .products -->

{{ $products->withQueryString()->links() }}

