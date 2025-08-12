//  import * as bootstrap from 'bootstrap'

 import { csrf_token, convertAmount, handleError, handleSuccess } from '../helper';

// Import our custom CSS
// import "../../scss/icons.scss";
// import "../../scss/app.scss";
// import "../../css/app.css";


    $(document).ready(function(){
        $(document).on('click', '.page-link', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            getProducts(url)
        });
        function getProducts(url, formData = {}) {
            $.ajax({
                type: 'get',
                url: url,
                data: formData,
                dataType: 'HTML',
                success: (response) => {
                    console.log(response);
                    $('#product_paginate').html(response);
                    document.body.scrollTop = 0;
                    document.documentElement.scrollTop = 0;
                },
                error: function(err) {
                    console.log(err);
                }
            });
            // window.history.pushState("data", "Title", formData != null ? `${location.href}?${formData}` : url);
        }

// Add To Cart
        $(document).on('click', '#addToCart', function(e) {
            e.preventDefault();
            let product_id = $('#product_id').val();
            let qty = $('#qty').val();
            let category = $('#category').val();
            let size = $('#size').val();

            const url = $(this).attr('href');

            $.ajax({
                url: "{{ route('cart.add') }}",
                method: 'post',
                data: {
                    product_id: product_id,
                    qty:qty,
                    category:category,
                    size:size,
                },
                success: function(response) {
                    // $('main').append(response)
                    // $('#bookDetailsModal').modal('show');
                }
            });
        });
        $(document).on('click', '#addToWishlist', function(e) {
            e.preventDefault();
            let product_id = $('#product_id').val();
            let qty = $('#qty').val();
            let category = $('#category').val();
            let size = $('#size').val();

            const url = $(this).attr('href');

            $.ajax({
                url: "{{ route('wish.add') }}",
                method: 'post',
                data: {
                    product_id: product_id,
                    qty:qty,
                    category:category,
                    size:size,
                },
                success: function(response) {
                    // $('main').append(response)
                    // $('#bookDetailsModal').modal('show');
                }
            });
        });

    })


