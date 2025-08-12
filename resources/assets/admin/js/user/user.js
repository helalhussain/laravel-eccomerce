import './bootstrap';
import './design';
import './helper';

$(function () {

    const csrf_token = $('meta[name="csrf-token"').attr('content');
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': csrf_token }
    });

    // Logout
    $(document).on('click', '#logout', function(e) {
        e.preventDefault();

        let btn = $(this);
        let url = $(this).attr('href');
        $.ajax({
            type: 'POST',
            url: url,
            data: {
                _token: csrf_token
            },
            dataType: 'JSON',
            beforeSend: () => $(btn).addClass('disabled'),
            success: (response) => location.replace('/'),
            complete: () => $(btn).addClass('disabled'),
            error: (err) => handleError(err)
        });
    });

    /* Submit post request in server without file upload */
    $(document).on('submit', 'form#submit', function (e) {
        e.preventDefault();

        const url      = $(this).attr('action');
        const file     = $(this).attr('enctype');
        const redirect = $(this).data('redirect');
        const btn      = $(this).find('button[type="submit"]')[0];

        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        if (typeof file == 'undefined') {
            const data = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: url,
                data: data,
                dataType: 'JSON',
                beforeSend: () => $(btn).addClass('disabled'),
                success: (response) => handleSuccess(response, redirect),
                complete: () => $(btn).removeClass('disabled'),
                error: (e) => handleError(e)
            });
        }
        else {
            const data = new FormData($(this)[0]);
            $.ajax({
                type: 'POST',
                url: url,
                data: data,
                dataType: 'JSON',
                contentType: false,
                enctype: file,
                processData: false,
                beforeSend: () => $(btn).addClass('disabled'),
                success: (response) => handleSuccess(response, redirect),
                complete: () => $(btn).removeClass('disabled'),
                error: (e) => handleError(e)
            });
        }

    });

    $(document).on('click', '.filter-area input[type=checkbox]', function() {
        callGetTherapists()
    });

    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        getTherapists(url)
    });

    $(document).on('submit', 'form#filterTherapist', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        const url      = $(this).attr('action');
        getTherapists(url, formData)
    });

    $(':input[name="distance"]').bind('keyup mouseup', function () {
        callGetTherapists()
    });

    const callGetTherapists = () => {
        const form     = $('form#filterTherapist');
        const formData = form.serialize();
        const url      = form.attr('action');
        getTherapists(url, formData)
    }

    // Get therapist data
    const getTherapists = (url, formData = null) => {
        $.ajax({
            type: 'get',
            url: url,
            data: formData,
            dataType: 'HTML',
            success: (response) => {
                $('#therapists').html(response);
                document.body.scrollTop = 0;
                document.documentElement.scrollTop = 0;
            },
            error: (e) => handleError(e)
        });
        // window.history.pushState("data", "Title", formData != null ? `${location.href}?${formData}` : url);
    }

    if (location.pathname == '/directory') {
        $('#distance-slider').slider({
            orientation: "horizontal",
            min: 5,
            max: 30,
            slide: function (event, ui) {
                console.log(event);
                $('input#distance').val(ui.value)
                callGetTherapists()
            }
        });
    }

    // Apply coupon code for checkout membership plan
    $(document).on('submit', 'form#applyCoupon', function (e) {
        e.preventDefault();

        const form     = $(this);
        const formData = $(this).serialize();
        const url      = $(this).attr('action');
        const type     = $(this).attr('method');
        const btn      = $(this).find('button[type="submit"]')[0];

        $.ajax({
            type: type,
            url: url,
            data: formData,
            dataType: 'JSON',
            beforeSend: () => $(btn).addClass('disabled'),
            success: (response) => {

                const { code, discount } = response.coupon;

                $('#applied_coupon_code').text(`(${code})`)
                $('#coupon_discount_amount').text(`-${convertAmount(discount)}`)
                const total_amount = $('input[name="total_amount"]').val();
                $('p#total_amount').text(convertAmount(total_amount - discount));

                $(form).trigger('reset');
                handleSuccess(response);
                $('input[name="code"]').attr('readonly', true);
            },
            error: (err) => {
                $(btn).removeClass('disabled')
                handleError(err)
            }
        });
    });

    // Saved bookmark
    $(document).on('click', '#save-bookmark', function(e) {
        e.preventDefault();
        const btn    = $(this);
        const url    = $(this).attr('href');
        const saved  = $(this).data('saved');
        const btnTxt = $(btn).find('span')[0];

        $.ajax({
            type: 'GET',
            url: url,
            dataType: 'JSON',
            beforeSend: () => $(btn).addClass('disabled'),
            success: (response) => {
                let bookmarks = JSON.parse(localStorage.getItem('bookmarks'));
                console.log(bookmarks);
                if(bookmarks == null) bookmarks = [];

                if(saved) {
                    bookmarks.forEach((element, key) => element == response ? bookmarks.splice(key, 1) : '');
                    $(btnTxt).text('Save Profile')
                }
                else {
                    let findBookmark = bookmarks.find(bookmark => bookmark == response)
                    if(typeof findBookmark === 'undefined') bookmarks.push(response)
                    $(btnTxt).text('Saved')
                }
                localStorage.setItem('bookmarks', JSON.stringify(bookmarks));
                countBookmark()

            },
            complete: () => $(btn).removeClass('disabled'),
            error: (err) => handleError(err)
        });
    });

    const countBookmark = () => {
        const bookmarks = JSON.parse(localStorage.getItem('bookmarks'));
        $('span.data-count').text(bookmarks != null ? bookmarks.length : 0);

        $.ajax({
            type: 'POST',
            url: '/neurologist/bookmark',
            data: {
                bookmarks: JSON.stringify(bookmarks)
            },
            dataType: 'JSON',
            success: (response) => console.log(response)
        });
    }
    countBookmark();

    /* Membership Checkout Start */

    const steps = document.querySelectorAll('.stepper-item');
    const MAX_STEPS = 2;
    let currentStep = 1;

    $(document).on('click', '#nextBtn', function (e) {
        e.preventDefault();

        let next = checkInputValidation();
        if(next) {
            $(steps[currentStep - 1]).addClass('completed').removeClass('active');
            $(steps[currentStep]).addClass('active');

            currentStep += 1;

            $('.tab-pane').removeClass('active show');
            $(`#pills-${currentStep}`).addClass('active show');

            if(currentStep === MAX_STEPS) {
                $(this).attr('type', 'submit').attr('id', 'continue-btn').text('Submit');
            }

            $('#previousBtn').removeClass('disabled');

            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
            checkInputValidation();
        }
    });

    // $(document).on('click', '#previousBtn', function (e) {
    //     e.preventDefault();

    //     if(currentStep > 1) {
    //         $(steps[currentStep - 1]).removeClass('active');
    //         $(steps[currentStep - 2]).removeClass('completed').addClass('active');

    //         currentStep -= 1;

    //         $('#continue-btn').attr('type', 'submit').attr('id', 'nextBtn').text('Continue');

    //         $('.tab-pane').removeClass('active show');
    //         $(`#pills-${currentStep}`).addClass('active show');

    //         if (currentStep === 1)  {
    //             $(this).addClass('disabled');
    //         }

    //         checkInputValidation();

    //         document.body.scrollTop = 0;
    //         document.documentElement.scrollTop = 0;
    //     }
    // });

    $(document).on('keyup change', '.tab-pane input, .tab-pane textarea, .tab-pane select', function(e) {
        checkInputValidation();
    });

    const checkInputValidation = () => {
        let next = true;
        if(currentStep !== 3) {
            const fields = $(`#pills-${currentStep} input, #pills-${currentStep} select, #pills-${currentStep} textarea`);
            $.each(fields, function (key, field) {
                if($(field).val() == '') next = false;
            });
        }
        if(currentStep == 2 && $('table#socials tbody tr').length<= 0) {
            next = false;
        }
        if(!next) {
            $('#nextBtn, #continue-btn').addClass('disabled');
        }
        else {
            $('#nextBtn, #continue-btn').removeClass('disabled');
        }

        return next;
    }

    $(document).on('click', '#choiceMembership', function(){
        const url = $(this).data('url');

        $.ajax({
            type: 'GET',
            url: url,
            dataType: 'JSON',
            success: (response) => applyCoupon(response),
            error: (err) => handleError(err)
        });

        $('#membersip_type').text($(this).text())
        $('input#membership_plan').val($(this).data('slug'))
        $('.membership-plan').removeClass('active')
        $(this).addClass('active');

        checkInputValidation();
    });

    // Add social media
    // $(document).on('click', '#addPlatform', function() {
    //     const url = $(this).data('url');
    //     $.ajax({
    //         type: 'GET',
    //         url: url,
    //         dataType: 'JSON',
    //         success: function(response) {
    //             let html = `<tr>
    //                                 <td>
    //                                     <select name="socials[]" id="socials" class="form-control">
    //                                         <option value="">Select online platform</option>`;
    //             $.each(response, function(key, value) {
    //                 html +=
    //                     `<option value="${value.id}">${value.name}</option>`;
    //             });

    //             html += `</select>
    //                                 </td>
    //                                 <td>
    //                                     <input type="url" class="form-control" name="urls[]" id="urls" placeholder="Enter URL" />
    //                                 </td>
    //                                 <td>
    //                                     <button type="button" class="btn bg-primary-500 py-1 px-3 text-white" id="removePlatform">
    //                                         <svg width="15" height="15" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
    //                                             <path d="M5 2C5 0.89543 5.89543 0 7 0H13C14.1046 0 15 0.895431 15 2V4H16.9897C16.9959 3.99994 17.0021 3.99994 17.0083 4H19C19.5523 4 20 4.44772 20 5C20 5.55228 19.5523 6 19 6H17.9311L17.0638 18.1425C16.989 19.1891 16.1182 20 15.0689 20H4.93112C3.88184 20 3.01096 19.1891 2.9362 18.1425L2.06888 6H1C0.447715 6 0 5.55228 0 5C0 4.44772 0.447715 4 1 4H2.99174C2.99795 3.99994 3.00414 3.99994 3.01032 4H5V2ZM7 4H13V2H7V4ZM4.07398 6L4.93112 18H15.0689L15.926 6H4.07398ZM8 8C8.55228 8 9 8.44772 9 9V15C9 15.5523 8.55228 16 8 16C7.44772 16 7 15.5523 7 15V9C7 8.44772 7.44772 8 8 8ZM12 8C12.5523 8 13 8.44772 13 9V15C13 15.5523 12.5523 16 12 16C11.4477 16 11 15.5523 11 15V9C11 8.44772 11.4477 8 12 8Z" fill="#fff"/>
    //                                         </svg>
    //                                     </button>
    //                                 </td>
    //                             </tr>`;
    //             $('table#socials tbody').append(html);
    //         }
    //     });
    // });

    $(document).on('click', '#removePlatform', function() {
        $(this).parent().parent().remove();
        checkInputValidation();
    });

    // Apply Coupon Code
    $(document).on('click', 'button#applyCoupon', function(e) {
        e.preventDefault();

        const btn  = $(this);
        const url  = $(this).data('url');
        const code = $('input#code').val();
        const membership_plan = $('input#membership_plan').val();
        const membership_type = $('input#membership_type').val();

        if(code != '' && membership_plan != '') {
            $.ajax({
                type: 'POST',
                url: url,
                data: {
                    _token: csrf_token,
                    'from': 'membership',
                    code: code,
                    membership_plan: membership_plan,
                    membership_type: membership_type,
                },
                dataType: 'JSON',
                beforeSend: () => $(btn).addClass('disabled'),
                success: function (response) {
                    applyCoupon(response)
                    handleSuccess(response);
                },
                error: (err) => {
                    $(btn).removeClass('disabled')
                    handleError(err)
                }
            });
        }
    });

    const applyCoupon = (response) => {
        const { price, code, discount } = response.coupon;
        $('#membership_price').text(convertAmount(price))
        $('#subtotal_price').text(convertAmount(price))
        $('#coupon_discount_amount').text(`-${convertAmount(discount || 0)}`)
        $('p#total_amount').text(convertAmount(price - discount || 0));

        if(code != null) {
            $('#applied_coupon_code').text(`(${code})`)
            $('input#code').val('').attr('readonly', true);
        }
    }


    $('.course-details-section').on('click', '#previewLecture', function() {
        const videoId = $(this).data('id');

        $('#previewModal iframe').attr('src', `https://player.vimeo.com/video/${videoId}`)
        $('#previewModal').modal('show')
    })
    /* Membership Checkout End */

    /* Handle success request response */
    const handleSuccess = (response, redirect) => {
        if(typeof response.message !== 'undefined') {
            Lobibox.notify('success', {
                pauseDelayOnHover: true,
                size: 'mini',
                rounded: true,
                icon: 'bx bx-check-circle',
                delayIndicator: false,
                continueDelayOnInactiveTab: false,
                position: 'top right',
                msg: response.message
            });
        }

        if (typeof redirect !== "undefined" && redirect !== null) {
            location.replace(redirect);
        }
        else {
            $('#modal, .modal').modal('hide');
            $('form').trigger('reset');
        }
    }


    /* Handle error request response */
    const handleError = (e) => {

        let msg;
        if (e.status === 0) msg = 'Not connected Please verify your network connection.';
        else if (e.status === 404) msg = 'The requested data not found.';
        else if (e.status === 403) msg = 'You are not allowed this action.';
        else if (e.status === 500) msg = 'Internal Server Error.';
        else if (e === 'parsererror') msg = 'Requested JSON parse failed.';
        else if (e === 'timeout') msg = 'Requested Time out.';
        else if (e === 'abort') msg = 'Request aborted.';
        else if ([300, 301, 302].includes(e.status)) msg = e.responseJSON.message;
        else if (e.status === 422) {
            $.each(e.responseJSON.errors, function (index, error) {
                $("#invalid_" + index).text(error[0]);
                $("#" + index).addClass("is-invalid");
            });
            msg = 'Please fillup all required field';
        }
        else msg = e.statusText;

        Lobibox.notify('error', {
            pauseDelayOnHover: true,
            size: 'mini',
            rounded: true,
            delayIndicator: false,
            icon: 'bx bx-x-circle',
            continueDelayOnInactiveTab: false,
            position: 'top right',
            msg: msg
        });

        return true;
    }

});
