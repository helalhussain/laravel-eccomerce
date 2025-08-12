<header class="header header-intro-clearance header-4">
    <div class="header-top">
        <div class="container py-2">
            <div class="header-left">
                <a href="tel:#"><i class="icon-phone"></i>Call: +0123 456 789</a>
            </div><!-- End .header-left -->

            <div class="header-right">
                <ul class="top-menu">
                    <li>
                        <a href="#">Links</a>
                        <ul>
                            <li>
                                <a href="#signin-modal" data-toggle="modal">Sign in / Sign up</a>
                            </li>
                        </ul>
                    </li>
                </ul><!-- End .top-menu -->
            </div><!-- End .header-right -->

        </div><!-- End .container -->
    </div><!-- End .header-top -->

    <div class="header-middle">
        <div class="container">
            <div class="header-left">
                <button class="mobile-menu-toggler">
                    <span class="sr-only">Toggle mobile menu</span>
                    <i class="icon-bars"></i>
                </button>

                <a href="{{route('home.page')}}" class="logo">
                    <img src="{{ uploaded_file($setting->logo)}}" alt="Mobee Logo" width="225" height="25">
                </a>
            </div><!-- End .header-left -->

            <div class="header-center">
                <div class="header-search header-search-extended header-search-visible d-none d-lg-block">
                    <a href="#" class="search-toggle" role="button"><i class="icon-search"></i></a>
                    <form action="#" method="get">
                        <div class="header-search-wrapper search-wrapper-wide">
                            <label for="q" class="sr-only">Search</label>
                            <button class="btn btn-primary" type="submit"><i class="icon-search"></i></button>
                            <input type="search" class="form-control" name="q" id="q" placeholder="Search product ..." required>
                        </div><!-- End .header-search-wrapper -->
                    </form>
                </div><!-- End .header-search -->
            </div>

            <div class="header-right">
                <div class="dropdown compare-dropdown">
                    <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static" title="Compare Products" aria-label="Compare Products">
                        <div class="icon">
                            <i class="icon-random"></i>
                        </div>
                        <p>Compare</p>
                    </a>

                    <div class="dropdown-menu dropdown-menu-right">
                        <ul class="compare-products">
                            <li class="compare-product">
                                <a href="#" class="btn-remove" title="Remove Product"><i class="icon-close"></i></a>
                                <h4 class="compare-product-title"><a href="product.html">Blue Night Dress</a></h4>
                            </li>
                            <li class="compare-product">
                                <a href="#" class="btn-remove" title="Remove Product"><i class="icon-close"></i></a>
                                <h4 class="compare-product-title"><a href="product.html">White Long Skirt</a></h4>
                            </li>
                        </ul>

                        <div class="compare-actions">
                            <a href="#" class="action-link">Clear All</a>
                            <a href="#" class="btn btn-outline-primary-2"><span>Compare</span><i class="icon-long-arrow-right"></i></a>
                        </div>
                    </div><!-- End .dropdown-menu -->
                </div><!-- End .compare-dropdown -->
@php
    $totalCarts = session()->has('cart') ? session()->get('cart') : [];
    $totalWishs = session()->has('wish') ? session()->get('wish') : [];
@endphp
                <div class="wishlist">
                    <a href="{{ route('wish.index')}}" title="Wishlist">
                        <div class="icon">
                            <i class="icon-heart-o"></i>
                            <span class="wishlist-count badge">{{ count($totalWishs) }}</span>
                        </div>
                        <p>Wishlist</p>
                    </a>
                </div><!-- End .compare-dropdown -->

                <div class="dropdown cart-dropdown">
                    <a href="{{ route('cart.index')}}" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static">
                        <div class="icon">
                            <i class="icon-shopping-cart"></i>
                            <span class="cart-count">{{ count($totalCarts) }}</span>
                        </div>
                        <p>Cart</p>
                    </a>

                    <div class="dropdown-menu dropdown-menu-right">
                        <div class="dropdown-cart-products">

                                @foreach ($totalCarts as $cart)
                                @php
                                $product_query = DB::table('products')->where('id',$cart->id)->first();
                            @endphp
                                <div class="product">
                                    <div class="product-cart-details">
                                        <h4 class="product-title">
                                            <a href="{{ route('cart.index') }}">{{ $product_query->title }}</a>
                                        </h4>

                                        <span class="cart-product-info">
                                            <span class="cart-product-qty">{{ $cart->qty }}</span>
                                            x {{ $product_query->price }}
                                        </span>
                                    </div><!-- End .product-cart-details -->

                                    <figure class="product-image-container">
                                        <a href="#" class="product-image">
                                         <img src="{{ asset('assets/images/products/cart/product-1.jpg') }}" alt="product">
                                            {{-- <img src="{{ uploaded_file($cart->product->images[0]) }}" alt="product"> --}}
                                        </a>
                                    </figure>
                                    <form action="" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">
                                            <a href="#" class="btn-remove" title="Remove Product"><i class="icon-close"></i></a>
                                        </button>
                                    </form>
                                </div><!-- End .product -->

                                @endforeach
                            {{-- <div class="product">
                                <div class="product-cart-details">
                                    <h4 class="product-title">
                                        <a href="product.html">Blue utility pinafore denim dress</a>
                                    </h4>

                                    <span class="cart-product-info">
                                        <span class="cart-product-qty">1</span>
                                        x $76.00
                                    </span>
                                </div><!-- End .product-cart-details -->

                                <figure class="product-image-container">
                                    <a href="product.html" class="product-image">
                                        <img src="{{ asset('assets/images/products/cart/product-2.jpg') }}" alt="product">
                                    </a>
                                </figure>
                                <a href="#" class="btn-remove" title="Remove Product"><i class="icon-close"></i></a>
                            </div><!-- End .product --> --}}
                        </div><!-- End .cart-product -->

                        <div class="dropdown-cart-total">
                            <span>Total</span>

                            <span class="cart-total-price">$160.00</span>
                        </div><!-- End .dropdown-cart-total -->

                        <div class="dropdown-cart-action">
                            <a href="{{ route('cart.index')}}" class="btn btn-primary">View Cart</a>
                            <a href="checkout.html" class="btn btn-outline-primary-2"><span>Checkout</span><i class="icon-long-arrow-right"></i></a>
                        </div><!-- End .dropdown-cart-total -->
                    </div><!-- End .dropdown-menu -->
                </div><!-- End .cart-dropdown -->
            </div><!-- End .header-right -->
        </div><!-- End .container -->
    </div><!-- End .header-middle -->

    <div class="header-bottom sticky-header">
        <div class="container">
            <div class="header-left">
                <div class="dropdown category-dropdown">
                    <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static" title="Browse Categories">
                        Shop by occasion <i class="icon-angle-down"></i>
                    </a>
                    <div class="dropdown-menu">
                        <nav class="side-nav">
                            <ul class="menu-vertical sf-arrows">
                                @foreach ($categories as $category)
                                <li><a href="{{ route('product.product.index',['category'=>$category->slug])}}">{{ $category->name }}</a></li>
                                {{-- <li><a href="{{ route('product.index',$category->id) }}">{{$category->name }}</a></li> --}}
                                @endforeach
                                {{-- <li><a href="category-list.html">Christmas Gifts</a></li>
                                <li><a href="category-2cols.html">Everything Wedding</a></li>
                                <li><a href="category.html">Birthday Gifts</a></li>
                                <li><a href="category-4cols.html">Teacher Gifts</a></li>
                                <li><a href="category-4cols.html">Gift for Dad/Him</a></li>
                                <li><a href="category-boxed.html">Gift for Mom/Her</a></li>
                                <li><a href="category-fullwidth.html">Anniversary Gifts</a></li>
                                <li><a href="category-fullwidth.html">Housewarming Gifts</a></li>
                                <li><a href="category-fullwidth.html">Kid's Gifts</a></li>
                                <li><a href="category-fullwidth.html">Get well soon</a></li> --}}

                                <!-- <li class="item-lead"><a href="#">New Year</a></li> -->
                                {{-- <li><a href="#">New Year</a></li>
                                <li><a href="#">Well Done</a></li>
                                <li><a href="#">Congratulations</a></li>
                                <li><a href="#">Eid</a></li>
                                <li><a href="#">Hannukah</a></li>
                                <li><a href="#">Christmas</a></li>
                                <li><a href="#">Wedding</a></li>
                                <li><a href="#">Birthday</a></li>
                                <li><a href="#">Graduation</a></li>
                                <li><a href="#">Anniversary</a></li>
                                <li><a href="#">For Dad</a></li>
                                <li><a href="#">For Mum</a></li>
                                <li><a href="#">For Baby</a></li>
                                <li><a href="#">Housewarming</a></li>
                                <li><a href="#">Get Well</a></li>
                                <li><a href="#">Other</a></li> --}}
                            </ul><!-- End .menu-vertical -->
                        </nav><!-- End .side-nav -->
                    </div><!-- End .dropdown-menu -->
                </div><!-- End .category-dropdown -->
            </div><!-- End .header-left -->

            <div class="header-center">
                <nav class="main-nav">
                    <ul class="menu sf-arrows">

                        <li>
                            <a href="" class="sf-with-ul">Shop by product</a>
                            <div class="megamenu megamenu-md">
                                <div class="row no-gutters">
                                    <div class="col-md-8">
                                        <div class="menu-col">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <ul>
                                                        <li><a href="product.html">Glassware</a></li>
                                                        <li><a href="product-centered.html">Aprons</a></li>
                                                        <li><a href="product-gallery.html">Baby Grows</a></li>
                                                        <li><a href="product-sticky.html">Calendars</a></li>
                                                        <li><a href="product-sidebar.html">Candles</a></li>
                                                   </ul>

                                                </div><!-- End .col-md-6 -->

                                                <div class="col-md-6">
                                                    <ul>
                                                        <li><a href="cart.html">Canvas Prins</a></li>
                                                        <li><a href="checkout.html">Chocolates</a></li>
                                                        <li><a href="wishlist.html">Coasters</a></li>
                                                        <li><a href="dashboard.html">Cushions</a></li>
                                                        <li><a href="#">Diaries</a></li>
                                                    </ul>
                                                </div><!-- End .col-md-6 -->
                                            </div><!-- End .row -->
                                        </div><!-- End .menu-col -->
                                    </div><!-- End .col-md-8 -->

                                    <div class="col-md-4">
                                        <div class="banner banner-overlay">
                                            <a href="category.html" class="banner banner-menu">
                                                <img src="{{ asset('assets/images/menu/banner-1.jpg') }}" alt="Banner">

                                                <div class="banner-content banner-content-top">
                                                    <div class="banner-title text-white">Last <br>Chance<br><span><strong>Sale</strong></span></div><!-- End .banner-title -->
                                                </div><!-- End .banner-content -->
                                            </a>
                                        </div><!-- End .banner banner-overlay -->
                                    </div><!-- End .col-md-4 -->
                                </div><!-- End .row -->
                            </div><!-- End .megamenu megamenu-md -->
                        </li>
                        <li>
                            <a href="product.html">Corporate Gifts</a>
                        </li>
                        <li>
                            <a href="blog.html" >Gift Boxes</a>
                        </li>

                    </ul><!-- End .menu -->
                </nav><!-- End .main-nav -->
            </div><!-- End .header-center -->

            <div class="header-right">
                <i class="la la-lightbulb-o"></i><p>Clearance<span class="highlight">&nbsp;Up to 30% Off</span></p>
            </div>
        </div><!-- End .container -->
    </div><!-- End .header-bottom -->
</header><!-- End .header -->
