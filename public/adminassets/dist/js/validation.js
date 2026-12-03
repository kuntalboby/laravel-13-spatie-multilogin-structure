$('#passwordForm').validate({
    rules: {
        current_password: {
            required: true,
        },
        password: {
            required: true,
            minlength: 6
        },
        confirm_password: {
            required: true,
            equalTo: "#password"
        }
    },
    messages: {
        current_password: {
            required: "Please enter current password",
        },
        password: {
            required: "Please provide a password",
            minlength: "Your password must be at least 6 characters long"
        },
        confirm_password: {
            required: "Please repeat your password",
            equalTo: "Passwords do not match"
        }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
    }
});

//mamager
$('#createManager').validate({
    rules: {
        first_name: {
            required: true,
            maxlength: 100
        },
        last_name: {
            required: true,
            maxlength: 100
        },
        password: {
            required: true,
            minlength: 6
        },
        confirm_password: {
            required: true,
            equalTo: "#password"
        }
    },
    messages: {
        first_name: {
            required: "Please enter first name",
        },
        last_name: {
            required: "Please enter last name",
        },
        email: {
            required: "Please enter valid email",
        },
        password: {
            required: "Please provide a password",
            minlength: "Your password must be at least 6 characters long"
        },
        confirm_password: {
            required: "Please repeat your password",
            equalTo: "Passwords do not match"
        }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
    }
});

$('#addUpdateCustomerAddress').validate({
    rules: {
        first_name: {
            required: true,
            maxlength: 100
        },
        last_name: {
            required: true,
            maxlength: 100
        },
        email: {
            email: true
        },
        phone_number: {
            required: true,
            number: true,
            maxlength: 10
        },
        alt_phone_number: {
            maxlength: 15
        },
        city: {
            required: true,
            maxlength: 100
        },
        district: {
            required: true,
            maxlength: 100
        },
        state: {
            required: true,
            maxlength: 100
        },
        pin: {
            required: true,
            number: true,
            maxlength: 6
        },
        addressline_1: {
            required: true,
            maxlength: 250
        },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
    },
    submitHandler: function (form, event) {
        // Explicitly prevent default browser submission
        if (event) event.preventDefault();


        const $submitBtn = $(form).find('button[type="submit"]');
        $submitBtn.prop('disabled', true);

        const customer = Object.fromEntries(new FormData(form));

        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const url = '/admin/customer/create-update-address';
        try {
            $('#orderErrors').html('');
            $('#errorContainer').addClass('d-none');


            $.ajax({
                url: url,
                headers: { 'X-XSRF-TOKEN': csrfToken },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', csrfToken);
                },
                type: "POST",
                data: { customer },
                success: function (getData) {
                    console.log(getData);
                    //redirect to list
                    if (getData.status) {

                        window.location.href = "/admin/customer/addresses/" + getData.user_slug;
                    }

                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorList = '';

                        console.log(errors);
                        $.each(errors, function (field, messages) {
                            console.log(field, messages);
                            errorList += `<li class="text text-danger">${messages[0]}</li>`;
                        });
                        $('#orderErrors').html(errorList);
                        $('#errorContainer').removeClass('d-none');
                    } else {
                        console.error('Unexpected error:', xhr.status);
                    }
                }
            });
        } catch (error) {
            console.log('submit error' + error);
        }






        return false; // Actually return false, not just a comment
    }
});
