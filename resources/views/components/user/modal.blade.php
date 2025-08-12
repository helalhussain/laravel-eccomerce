<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-0 border-0">
            <div class="modal-body">
                <div class="checkout-modal">
                    <div class="card">
                        <div class="mt-5"></div>
                        <div class="bg-grey text-white py-3 text-center">
                            <h4 class="fs-4 fw-bold mb-0">CONTINUE TO CHECKOUT</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-5">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="border-end pe-5 text-primary">
                                        <h5 class="fs-5 fw-semi-bold mb-3 ">Titles in Basket</h5>
                                        <h5 class="fs-5 fw-semi-bold mb-3">Subtotal</h5>
                                        <h5 class="fs-5 fw-semi-bold mb-3">Total No. of Items</h5>
                                    </div>
                                    <div class="ps-5">
                                        <h5 class="fs-5 fw-semi-bold mb-3">{{ count(cart_data()) }}</h5>
                                        <h5 class="fs-5 fw-semi-bold mb-3" id="subtotal_cart_amount">{{ convert_amount(5) }}</h5>
                                        <h5 class="fs-5 fw-semi-bold mb-3" id="total_cart_items">9</h5>
                                    </div>
                                </div>
                            </div>

                            <div class="mx-md-4 mb-5">
                                @guest
                                    <a href="{{ route('checkout.index') }}" class="text-white d-flex">
                                        <div class="bg-primary fs-14 py-2 px-3" style="width: 96%">
                                            CONTINUE AS GUEST
                                        </div>
                                        <div class="bg-grey px-3 d-flex align-items-center">
                                            <i class="uil uil-arrow-right fs-20"></i>
                                        </div>
                                    </a>
                                @endguest

                                <a href="{{ route('register') }}" class="text-white d-flex mt-3">
                                    <div class="bg-primary fs-14 py-2 px-3" style="width: 96%">
                                        CREATE AN ACCOUNT AND CHECKOUT
                                    </div>
                                    <div class="bg-grey px-3 d-flex align-items-center">
                                        <i class="uil uil-arrow-right fs-20"></i>
                                    </div>
                                </a>
                                <a href="{{ route('login') }}" class="text-white d-flex mt-3">
                                    <div class="bg-primary fs-14 py-2 px-3" style="width: 96%">
                                        LOGIN AND CHECKOUT
                                    </div>
                                    <div class="bg-grey px-3 d-flex align-items-center">
                                        <i class="uil uil-arrow-right fs-20"></i>
                                    </div>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
