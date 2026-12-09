
$(document).ready(function () {
    function ucwords(str) {
        let makeWord = (str + '').toLowerCase();
        return (makeWord + '').replace(/^([a-z])|\s+([a-z])/g, function ($1) {
            return $1.toUpperCase();
        });
    }
});
const cartSessionId = Date.now();
function debounce(func, wait) {
    let timeout;
    return function (...args) {
        const context = this;
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(context, args), wait);
    };
}
function switchTabs(tabId) {
    $('.orderStep').removeClass('show active');
    $('.switchTabs').removeClass('active');
    $('.tab-' + tabId).addClass('active');
    $('#orderStep-' + tabId).addClass('show active').removeClass('d-none');

    tabId == '3' && getFullRecord();
}
function makeCartInfo(cartData) {
    let productItem;
    // console.log(cartData);
    const products = cartData.products;
    const customerData = cartData.customer;
    // alert($('input[name="address_type"]:checked').val());
    customerData.address_type = $('input[name="address_type"]:checked').val();
    let grandTotal = 0;
    $('#itemLoop').html('');
    console.log('after blank loop');
    $('#grand_total').text('₹' + 0).attr('grandTotal', 0);
    $('#final_amount').val(0);

    products.forEach((item) => {
        const subtotal = parseInt(item.quantity) * parseFloat(item.selling_price).toFixed(2);
        // const rawKey = `${item.randomid}-${item.sku}`;
        // const uniqueKey = rawKey.replace(/[^a-zA-Z0-9-_]/g, '_');
        const prodImg = item.imagePath ? item.imagePath : item.defaultImgPath;
        grandTotal += subtotal;
        productItem = `
            <tr class="cart_item_${item.sku}" id="checkout_product_${item.sku}">
                
                <td class="align-middle">

                    `+ prodImg + `
                </td>
                <td class="align-middle">
                <input type="hidden" readonly name="color_id" value="${item.color_id}" id="color_id" />
                <input type="hidden" readonly name="size_id" value="${item.size_id}" id="size_id" />
                    <span class="font-weight-bold d-block">${item.productName} - ${item.size}</span>
                    <small class="text-muted">SKU: ${item.sku},<span class="text text-info text-bold">${item.color}</span></small>
                </td>
                <td class="align-middle">₹${parseFloat(item.selling_price).toFixed(2)}</td>
                <input type="hidden" readonly class="form-control text-center" value="${item.quantity}" min="1">
                <td class="align-middle">
                    <div class="input-group input-group-sm" style="width: 110px;">
                        <input type="number" readonly class="form-control text-center" value="${item.quantity}" min="1">
                    </div>
                </td>
                <td class="align-middle font-weight-bold">₹${subtotal}</td>
                <td class="align-middle text-center">
                    <button  type="button" class="btn btn-sm btn-outline-danger removeItem"
                         title="Remove Item" data-call="checkout" data-slug="${item.sku}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            `;
        $('#itemLoop').append(productItem);
    });
    grandTotal = parseFloat(grandTotal).toFixed(2);
    $('#grand_total').text('₹' + grandTotal).attr('grandTotal', grandTotal);
    $('#grand_total').before(`
        <input type="hidden" name="grand_total" id="final_amount" value="`+ grandTotal + `" />
    `);

    console.log(customerData);

    $.each(customerData, function (key, value) {

        if (key == 'addressline_1') {
            $('#ship_' + key).text(value);
        } else if (key == 'address_type') {
            value == 'H' ? $('#ship_' + key).text('Home') : $('#ship_' + key).text('Office');
        } else if (key == 'is_default') {
            value == '1' ? $('#ship_' + key).text('Yes') : $('#ship_' + key).text('No');;
        } else {
            $('#ship_' + key).val(value);
        }

    });

}
function getFullRecord() {
    // console.log('called');
    const baseUrl = $('meta[name="base-url"]').attr('content');
    const emptyHtml = $('#emptyCart .col-md-12').html();
    $('#response').removeClass('alert-danger').html('');
    // $('#emptyCart .col-md-12')
    //     .html(`<img src="${baseUrl}storage/icons/3-dots-fade.svg" 
    //             style="width:100px" class="" />`);
    // console.log(cartProducts, cartProducts.length); console.log(customerData, customerData.length);

    if (cartProducts.length === 0 || Object.keys(customerData).length === 0) {
        $('#response').addClass('alert-danger').html('<p class="text text-white p-2">Please select products & customer first.</p>');
    } else {
        console.log('before making cart checkout');
        const cartData = {
            products: cartProducts,
            customer: customerData
        }
        makeCartInfo(cartData);
        $('#emptyCart').addClass('d-none');
        // $('#emptyCart .col-md-12').html(emptyHtml);
        $('#showFinalDetails').removeClass('d-none');
    }


}
function findImage(gallery = null, color_id, defaultImage, baseUrl) {
    let file_name = defaultImage;
    if (Array.isArray(gallery)) {
        gallery.forEach((imgItem) => {
            imgItem.color_id == color_id ? file_name = `<img id="" src="${baseUrl}storage/products/colors/thumbs/${imgItem.file_name}" width="30px" />` : file_name;
        });
    }
    return file_name;
}
//global
let productVariationsMap = {};
let cartProducts = [];
let customerData = {};
$('.searchProduct').on('keyup', debounce(function (e) {
    let prodName = $(this).val().trim();
    let csrfToken = $('meta[name="csrf-token"]').attr('content');
    const baseUrl = $('meta[name="base-url"]').attr('content');

    if (prodName !== '') {
        let alreadyAdded = [];
        $('.selectedProductForOrder').each(function () {
            alreadyAdded.push($(this).attr('prod-slug'));
        });

        $('.searchProd').html(`<img src="${baseUrl}storage/icons/3-dots-fade.svg" style="width:40px" class="" />`)
        let url = '/admin/orders/search-product';
        $.ajax({
            url: url,
            headers: { 'X-XSRF-TOKEN': csrfToken },
            beforeSend: function (xhr) {
                xhr.setRequestHeader('X-CSRF-Token', csrfToken);
            },
            type: "POST",
            data: { search: prodName, excluded: alreadyAdded },
            success: function (getData) {
                let list = '';


                if (getData && Array.isArray(getData.searchProducts)) {
                    const products = getData.searchProducts;

                    products.forEach((item) => {
                        const productName = `${item.product.name}-SKU : ${item.sku} , color : ${item.color.name} ; Size: ${item.brand_size.size} ; Brand: ${item.product.brand.name}-SP: ${item.selling_price}`;

                        const defaultImgPath = item.product.image
                            ? `<img src="${baseUrl}storage/products/thumbs/${item.product.image}" width="30px" />`
                            : `<img src="${baseUrl}storage/icons/noimg.png" class="img-thumbnail" />`;
                        const imgPath = findImage(item.product.galleries, item.color.id, defaultImgPath, baseUrl, item.sku);

                        // const sellingPriceStep1 =

                        // Store details in map if not already stored
                        if (!Object.hasOwn(productVariationsMap, item.sku)) {
                            productVariationsMap[item.sku] = {
                                productPriceId: item.id,
                                productName: item.product.name,
                                randomId: item.product.randomid,
                                gst: item.product.gst,
                                slug: item.product.slug,
                                size: item.brand_size.size,
                                size_id: item.brand_size.id,
                                imagePath: imgPath,
                                defaultImgPath: defaultImgPath,
                                max_quantity: item.quantity,
                                sku: item.sku,
                                mrp_price: item.mrp_price,
                                selling_price: item.selling_price,
                                color: item.color.name,
                                color_id: item.color.id,
                                discount_percentage: item.discount_percentage,
                                quantity: 1,
                            };
                        }

                        // Skip showing in suggestion dropdown if ALREADY added to the order list
                        if ($('#cart_item_' + item.sku).length > 0) {
                            return;
                        }



                        list += `
                            <li id="suggest_${item.sku}" class="addToOrder py-2" 
                                data-variation-key="${item.sku}"
                                data-product-name="${productName}" 
                                style="" 
                                data-product-code="${item.product.randomid}" 
                                data-product-quantity="${item.quantity}"
                                data-product-color="${item.color.name}"
                                data-product-color-code="${item.color.color_code}">
                                ${imgPath} ${productName}
                            </li>`;
                    });

                    if (list !== '') {
                        $('#suggestionList').html(list).removeClass('d-none').show();
                    } else {
                        $('#suggestionList').html('').hide();
                    }
                } else {
                    $('#suggestionList').html('').hide();
                }

                $('.searchProd').html('<i class="fas fa-search"></i>');
            }
        });
    } else {
        $('#suggestionList').html('').hide();
    }
}, 300));



$(document).on('click', '.addToOrder', function () {

    const variationKey = $(this).data('variation-key');
    const selectedProductInformation = productVariationsMap[variationKey];
    cartProducts.push(selectedProductInformation)
    $(this).remove();
    console.log(cartProducts);
    const imageURL = $(this).find('img').attr('src');
    const imageBlock = `<div class="col-md-1 text-center">${selectedProductInformation.imagePath}</div>`;
    const prodNameBlock = `<div class="col-md-3">${selectedProductInformation.productName}</div>`;
    const skuBlock = `<div class="col-md-2">${selectedProductInformation.sku}</div>`;
    const prodSize = `<div class="col-md-1 text-uppercase">${selectedProductInformation.size}</div>`;
    const prodColor = `<div class="col-md-1">${selectedProductInformation.color}</div>`;
    const sellingPrice = `<div class="col-md-2">₹${selectedProductInformation.selling_price}</div>`;

    const quantity = `<div class="col-md-1">
    <input type="number" class="form-control item-qty prod_qnt_${selectedProductInformation.sku}" 
        value="1" min="1" max="${selectedProductInformation.max_quantity}"
        data-product-id="${selectedProductInformation.randomId}"
        data-sku="${selectedProductInformation.sku}"
        data-size="${selectedProductInformation.size}"
        data-size-id="${selectedProductInformation.size_id}"
        data-color="${selectedProductInformation.color}"
        data-color-id="${selectedProductInformation.color_id}"
        data-name="${selectedProductInformation.productName}"
        data-mrp="${selectedProductInformation.mrp_price}"
        data-image-url="${imageURL}"
        data-selling-price=${selectedProductInformation.selling_price}
        name="item_qunatity"
        placeholder="Enter Quantity . Available quantity : ${selectedProductInformation.quantity}"
        data-key="${variationKey}"></div>`;
    const deleteIcon = `<div class="col-md-1 removeItem" style="cursor:pointer;" data-slug="${selectedProductInformation.sku}"><i class="fas fa-trash text-danger"></i></div>`;
    const rowBlock = `
        <div prod-slug="${selectedProductInformation.sku}" 
            class="row mt-1 selectedProductForOrder
            cart_item_${variationKey}" id="cart_item_${selectedProductInformation.sku}"
             data-prd-id="${variationKey}">
            ${imageBlock}
            ${prodNameBlock}
            ${skuBlock}
            ${prodSize}
            ${prodColor}
            ${sellingPrice}
            ${quantity}
            ${deleteIcon}
        </div>`;

    $('#allItemList').prepend(rowBlock);

    if ($('.addtforOrder').length === 0) {
        $('#suggestionList').hide();
    }
});


$(document).on('click', '.removeItem', function () {
    const prodSKU = $(this).data('slug');
    if (confirm('Are you sure you want to remove this product?')) {
        cartProducts = cartProducts.filter((item) => {
            return item.sku != prodSKU;
        });
        $('.cart_item_' + prodSKU).remove();
        // console.log(cartProducts);
    } else {
        return false;
    }
});

$(document).on("submit", "#cartProducts", function (event) {
    event.preventDefault();
    $('#response').removeClass('alert-danger').html(' ');
    $('#cartProductsForm').prop('disabled', true).text('Proceding..');
    if (cartProducts.length > 0) {

        cartProducts = cartProducts.map((item) => ({
            ...item,
            quantity: parseInt($('.prod_qnt_' + item.sku).val())
        }));


        // console.log(cartProducts);
        switchTabs(2); //customer form
    } else {
        $('#response').addClass('alert-danger').html('<p class="text text-white">Please select at least one product.</p>');
    }
    $('#cartProductsForm').prop('disabled', false).text('Proceed');

});
let customerMap = {};
$('.searchCustomer').on('change', function (e) {
    const customerSearchInput = $(this).val().trim();
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const customerType = $('#customerType').val();
    $('#customerForm')[0].reset();
    customerMap = {};
    const params = {
        type: customerType,
        query: customerSearchInput
    };
    // console.log(params);
    if (customerSearchInput !== '') {
        let url = '/admin/orders/search-customer';
        $.ajax({
            url: url,
            headers: { 'X-XSRF-TOKEN': csrfToken },
            beforeSend: function (xhr) {
                xhr.setRequestHeader('X-CSRF-Token', csrfToken);
            },
            type: "POST",
            data: { search: params },
            success: function (getData) {
                $('#multiAddressBoxs').html('').addClass('d-none');
                let list = '';
                const customers = getData;
                if (!customers || !Array.isArray(customers.customer_addresses) || customers.customer_addresses.length === 0) {
                    return;
                }
                let addressBox = '';
                let c = 1;
                console.log(customers)
                customers.customer_addresses.forEach((item) => {
                    // console.log(item);
                    const uniqueKey = item.slug;
                    const custmerFName = customers.first_name;
                    const custmerLName = customers.last_name;
                    const customerEmail = customers.email;
                    const gender_id = customers.gender_id;
                    const phone_number = item.phone_number;
                    const alt_phone_number = item.alt_phone_number;
                    const picture = null;
                    const customer_types_id = customers.customer_detail.customer_types_id;
                    const address_type = item.address_type;

                    // console.log(address_type);

                    customerMap[uniqueKey] = {
                        first_name: custmerFName,
                        last_name: custmerLName,
                        email: customerEmail,
                        gender_id: gender_id,
                        phone_number: phone_number,
                        alt_phone_number: alt_phone_number,
                        // addressline_2: item.addressline_2,
                        addressline_1: item.addressline_1,
                        city: item.city,
                        district: item.district,
                        state: item.state,
                        pin: item.pin,
                        landmark: item.landmark,
                        instruction: item.instruction,
                        address_type: address_type,
                        picture: picture,
                        customer_types_id: customer_types_id,
                        is_default: item.is_default
                    };

                    if (item.is_default == '1') {
                        $('#first_name').val(custmerFName);
                        $('#last_name').val(custmerLName);
                        $('#email').val(customerEmail);
                        $('#phone_number').val(phone_number);
                        $('#alt_phone_number').val(alt_phone_number);
                        $('#city').val(item.city);
                        $('#pin').val(item.pin);
                        $('#district').val(item.district);
                        $('#state').val(item.state);
                        $('#landmark').val(item.state);
                        $('#addressline_1').val(item.addressline_1);
                        $('#instruction').val(item.instruction);
                        $('#gender_id').val(gender_id).change();

                        $('#customer_types_id').val(customer_types_id).change();
                        $('#is_default').prop('checked', true).val(1);
                        $('#address_type_' + address_type).prop('checked', true);
                        //  console.log(address_type)
                    }
                    const curretDate = new Date().toISOString().split('T')[0];


                    $('#order_date').val(curretDate);
                    const checked = item.is_default == '1' ? 'checked' : '';

                    addressBox += `
                    <div class="col-md-4 col-lg-4 col-sm-4" id="address_${item.slug}">
                        <label>
                            <input type="radio"
                                id="select_address_${item.slug}"
                                associate-box="cardBox_${item.slug}"
                                user-address-slug="${item.slug}"
                                ${checked}
                                class="card-input-element select_address customerAddress" />

                            <div class="addressOption card card-default card-input `+ checked + `" id="cardBox_${item.slug}">
                                <div class="card-header">
                                    <span class="mr-1">Address - ${c}</span>
                                    ${item.is_default == '1' ? '<span class="badge badge-info p-2">Default</span>' : '&nbsp;'}
                                    <div class="card-tools">
                                        ${item.address_type == 'H' ? '<i class="fas fa-home text-info"></i>' : '<i class="fas fa-building text-warning"></i>'}
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p>Name : ${customers.first_name ?? ''}  ${customers.last_name ?? ''}</p>
                                    <p>Phone : ${item.phone_number ?? ''}, Alt Phone: ${item.alt_phone_number ?? ''}</p>
                                    <p class="text-truncate" style="max-width: 50ch;">Address : ${item.addressline_1 ?? ''}, ${item.city ?? ''}, ${item.district ?? ''},${item.pin ?? ''},${item.state ?? ''}</p>
                                    <p>Landmark: ${item.landmark ?? ''}</p>
                                    <p>Instructions: ${item.instruction ?? ''}</p>
                                </div>
                            </div>
                        </label>
                    </div>
                `;
                    c++;
                });
                // console.log(customerMap);

                $('#multiAddressBoxs').html(addressBox).removeClass('d-none');

            }
        });
    } else {
        $('#customerSuggestionList').html('').hide();
    }


});

$(document).on('click', '.customerAddress', function () {
    const userRandomId = $(this).attr('user-address-slug');
    // console.log(customerMap[userRandomId]);
    const selectOrCheckOrRadio = ['gender_id', 'customer_types_id', 'address_type', 'is_default'];

    Object.entries(customerMap[userRandomId]).forEach(([key, fldVal]) => {
        //  console.log(key, fldVal);
        if (!selectOrCheckOrRadio.includes(key)) {
            $('#' + key).val(fldVal);
        }


    });
    // console.log(customerMap[userRandomId].gender_id);
    $('#gender_id').val(customerMap[userRandomId].gender_id).change();

    $('#customer_types_id').val(customerMap[userRandomId].customer_types_id).change();
    const addressType = customerMap[userRandomId].address_type;
    // alert(addressType);
    $('#address_type_' + addressType).prop('checked', true);
    customerMap[userRandomId].is_default == '1' ? $('#is_default').prop('checked', true) : $('#is_default').prop('checked', false);


    const curretDate = new Date().toISOString().split('T')[0];

    // console.log(customerMap);
    $('#order_date').val(curretDate);



});
$('#customerForm').validate({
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
        order_date: {
            required: function (element) {
                return $(element).is(":visible");
            }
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
    },
    submitHandler: function (form, event) {
        // Explicitly prevent default browser submission
        if (event) event.preventDefault();



        try {
            $('#response').removeClass('alert-danger').html('');
            const $submitBtn = $(form).find('button[type="submit"]');
            $submitBtn.prop('disabled', true);

            const payload = Object.fromEntries(new FormData(form));
            // console.log();
            payload.is_default ? payload.is_default = "1" : payload.is_default = '0';
            // alert($('input[name="address_type"]').val());
            payload.address_type = $('input[name="address_type"]:checked').val();
            // console.log(payload);
            customerData = payload; // Make sure customerData is declared globally!

            switchTabs(3);
            $submitBtn.prop('disabled', false);
        } catch (error) {
            // console.error("Form handler error:", error);
            $(form).find('button[type="submit"]').prop('disabled', false);
        }


        // const $submitBtn = $(form).find('button[type="submit"]');
        // $submitBtn.prop('disabled', true);

        // const customer = Object.fromEntries(new FormData(form));

        // const csrfToken = $('meta[name="csrf-token"]').attr('content');
        // const url = '/admin/customers/store';
        // try {
        //     $.ajax({
        //         url: url,
        //         headers: { 'X-XSRF-TOKEN': csrfToken },
        //         beforeSend: function (xhr) {
        //             xhr.setRequestHeader('X-CSRF-Token', csrfToken);
        //         },
        //         type: "POST",
        //         data: { customer },
        //         success: function (getData) {
        //             console.log(getData);
        //             //redirect to list
        //             if (getData.status) {
        //                 window.location.href = "/admin/customers/index";
        //             }

        //         },
        //         error: function (xhr) {
        //             if (xhr.status === 422) {
        //                 let errors = xhr.responseJSON.errors;
        //                 let errorList = '';
        //                 $.each(errors, function (field, messages) {
        //                     // console.log(field, messages);
        //                     errorList += `< li > ${ messages }</ > `;
        //                 });
        //                 $('#orderErrors').html(errorList);
        //                 $('#errorContainer').removeClass('d-none');
        //             } else {
        //                 console.error('Unexpected error:', xhr.status);
        //             }
        //         }
        //     });
        // } catch (error) {
        //     console.log('submit error' + error);
        // }






        return false; // Actually return false, not just a comment
    }
});
$(document).on('keyup', '#delivery_charges', function () {
    const getCharge = $(this).val();
    const grand_total = parseFloat($('#grand_total').attr('grandTotal'), 2);
    const delivery_charges = parseFloat(getCharge, 2);

    if (getCharge == '') { getCharge = 0; }
    console.log(getCharge);
    const includingCharges = grand_total + delivery_charges;
    $('#final_amount').val(includingCharges);
    $('#grand_total').text('₹' + includingCharges);



});

$(document).on('click', '.select_address', function () {
    const getAddressId = $(this).attr('associate-box');
    console.log(getAddressId);
    $('.addressOption').removeClass('checked');
    $('#' + getAddressId).addClass('checked');

});
// place order
function orderAction(param) {
    let ordrType = '';
    param == 'S' ? ordrType = 'place order ?' : ordrType = 'make a draft';
    if (confirm('Are you sure you want to ' + ordrType)) {

        $('#errorContainer').addClass('d-none');
        $('.submitOrder').prop('disabled', true);
        const getBtnText_S = $('#order_S').html();
        const getBtnText_D = $('#order_D').html();
        $('#order_' + param).text('....');
        const payment_method = $('#payment_method').val();
        const payment_information = $('#payment_information').val();
        const delivery_charges = parseFloat($('#delivery_charges').val()).toFixed(2);

        // alert(delivery_charges);
        const parameters = {
            cartSessionId: cartSessionId,
            payment_method: payment_method,
            payment_information: payment_information,
            action_type: param,
            delivery_charges: delivery_charges ?? 0
        }
        const products = cartProducts;
        const customer = customerData;

        // console.log(products); return false;
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const url = '/admin/orders/order-action';
        try {
            $.ajax({
                url: url,
                headers: { 'X-XSRF-TOKEN': csrfToken },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', csrfToken);
                },
                type: "POST",
                data: { parameters: parameters, customer: customer, products: products },
                success: function (getData) {
                    // console.log(getData);

                    if (getData.status) {
                        window.location.href = "/admin/orders/index";
                    } else {
                        let errorList = `< li > ${getData.msg}</ > `;
                        $('#orderErrors').html(errorList);
                        $('#errorContainer').removeClass('d-none');
                        $('#order_S').html(getBtnText_S);
                        $('#order_D').html(getBtnText_D);
                        $('.submitOrder').prop('disabled', false);
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorList = '';
                        $.each(errors, function (field, messages) {
                            // console.log(field, messages);
                            errorList += `< li > ${messages}</ > `;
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
        } finally {
            $('.submitOrder').prop('disabled', false);
        }

    } else {
        return false;
    }







}