<div class="container">
    <h2 class="title text-center mb-4">Explore Popular Categories</h2><!-- End .title text-center -->

    <div class="cat-blocks-container">
        <div class="row">
            @foreach ($popular_categories as $popular_category)
                <div class="col-6 col-sm-4 col-lg-2">
                    <a href="category.html" class="cat-block">
                        <figure>
                            <span>
                                <img src="{{ asset('/storage/'.$popular_category->image) }}" alt="Category image" width="60"
                                    height="60">
                            </span>
                        </figure>

                        <h3 class="cat-block-title">{{ $popular_category->name }}</h3><!-- End .cat-block-title -->
                    </a>
                </div><!-- End .col-sm-4 col-lg-2 -->
            @endforeach
            {{--
            <div class="col-6 col-sm-4 col-lg-2">
                <a href="category.html" class="cat-block">
                    <figure>
                        <span>
                            <img src="assets/images/demos/demo-4/cats/2.png" alt="Category image">
                        </span>
                    </figure>

                    <h3 class="cat-block-title">Digital Cameras</h3><!-- End .cat-block-title -->
                </a>
            </div><!-- End .col-sm-4 col-lg-2 -->

            <div class="col-6 col-sm-4 col-lg-2">
                <a href="category.html" class="cat-block">
                    <figure>
                        <span>
                            <img src="assets/images/demos/demo-4/cats/3.png" alt="Category image">
                        </span>
                    </figure>

                    <h3 class="cat-block-title">Smart Phones</h3><!-- End .cat-block-title -->
                </a>
            </div><!-- End .col-sm-4 col-lg-2 -->

            <div class="col-6 col-sm-4 col-lg-2">
                <a href="category.html" class="cat-block">
                    <figure>
                        <span>
                            <img src="assets/images/demos/demo-4/cats/4.png" alt="Category image">
                        </span>
                    </figure>

                    <h3 class="cat-block-title">Televisions</h3><!-- End .cat-block-title -->
                </a>
            </div><!-- End .col-sm-4 col-lg-2 -->

            <div class="col-6 col-sm-4 col-lg-2">
                <a href="category.html" class="cat-block">
                    <figure>
                        <span>
                            <img src="assets/images/demos/demo-4/cats/5.png" alt="Category image">
                        </span>
                    </figure>

                    <h3 class="cat-block-title">Audio</h3><!-- End .cat-block-title -->
                </a>
            </div><!-- End .col-sm-4 col-lg-2 -->

            <div class="col-6 col-sm-4 col-lg-2">
                <a href="category.html" class="cat-block">
                    <figure>
                        <span>
                            <img src="assets/images/demos/demo-4/cats/6.png" alt="Category image">
                        </span>
                    </figure>

                    <h3 class="cat-block-title">Smart Watches</h3><!-- End .cat-block-title -->
                </a>
            </div><!-- End .col-sm-4 col-lg-2 --> --}}
        </div><!-- End .row -->
    </div><!-- End .cat-blocks-container -->
</div><!-- End .container -->
