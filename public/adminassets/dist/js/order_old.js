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

    tabId == '3' && getSessionData();
}

function makeCartInfo(cartData) {
    let productItem;
    // console.log(cartData);
    const products = cartData.products;
    const customerData = cartData.customer;
    let grandTotal = 0;
    $('#itemLoop').html('');
    console.log('after blank loop');
    $('#grand_total').text('₹' + 0).attr('grandTotal', 0);
    $('#final_amount').val(0);

    products.forEach((item) => {
        const subtotal = parseInt(item.quantity) * parseFloat(item.selling_price).toFixed(2);
        // const rawKey = `${item.randomid}-${item.sku}`;
        // const uniqueKey = rawKey.replace(/[^a-zA-Z0-9-_]/g, '_');
        grandTotal += subtotal;
        productItem = `
            <tr class="cart_item_${item.slug}" id="checkout_product_${item.slug}">
                
                <td class="align-middle">

                    <img src="${item.imageURL}" alt="Product" class="img-thumbnail"
                        style="width: 60px; height: 60px; object-fit: cover;">
                </td>
                <td class="align-middle">
                <input type="hidden" readonly name="color_id" value="${item.colo_id}" id="color_id" />
                <input type="hidden" readonly name="size_id" value="${item.size_id}" id="size_id" />
                    <span class="font-weight-bold d-block">${item.name} - ${item.size}</span>
                    <small class="text-muted">SKU: ${item.sku},<span class="text text-info text-bold">${item.color}</span></small>
                </td>
                <td class="align-middle">₹${item.selling_price}</td>
                <input type="hidden" readonly class="form-control text-center" value="${item.quantity}" min="1">
                <td class="align-middle">
                    <div class="input-group input-group-sm" style="width: 110px;">
                        <input type="number" readonly class="form-control text-center" value="${item.quantity}" min="1">
                    </div>
                </td>
                <td class="align-middle font-weight-bold">₹${subtotal}</td>
                <td class="align-middle text-center">
                    <button  type="button" class="btn btn-sm btn-outline-danger removeItem"
                         title="Remove Item" data-call="checkout" data-slug="${item.slug}">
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


    $.each(customerData, function (key, value) {

        if (key == 'addressline_1') {
            $('#ship_' + key).text(value);
        } else if (key == 'address_type') {
            value == 'H' ? $('#ship_' + key).text('Home') : $('#ship_' + key).text('Office');;
        } else if (key == 'is_default') {
            value == '1' ? $('#ship_' + key).text('Yes') : $('#ship_' + key).text('No');;
        } else {
            $('#ship_' + key).val(value);
        }

    });

}
$(document).on('keyup', '#shipping_charge', function () {
    const getCharge = $(this).val();
    const grand_total = parseFloat($('#grand_total').attr('grandTotal'), 2);
    const shipping_charges = parseFloat(getCharge, 2);

    const includingCharges = grand_total + shipping_charges;
    $('#final_amount').val(includingCharges);
    $('#grand_total').text('₹' + includingCharges);



});

function getSessionData() {
    // console.log('called');
    $('#response').removeClass('alert-danger').html('');
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const url = '/admin/orders/cart-info';
    const emptyHtml = $('#emptyCart .col-md-12').html();
    const baseUrl = $('meta[name="base-url"]').attr('content');
    $('#emptyCart .col-md-12')
        .html(`<img src="${baseUrl}storage/icons/3-dots-fade.svg" 
                style="width:100px" class="" />`)

    $.ajax({
        url: url,
        headers: { 'X-XSRF-TOKEN': csrfToken },
        beforeSend: function (xhr) {
            xhr.setRequestHeader('X-CSRF-Token', csrfToken);
        },
        type: "POST",
        data: { sessionId: cartSessionId },
        success: function (getData) {
            // console.log('here', getData);
            if (getData.status) {

                if (!getData.data.products || !getData.data.customer) {
                    $('#response').addClass('alert-danger').html('<p class="text text-danger">Please select products & customer first.</p>');
                } else {
                    console.log('before making cart checkout');
                    makeCartInfo(getData.data);
                    $('#emptyCart').addClass('d-none');
                    $('#emptyCart .col-md-12').html(emptyHtml);
                    $('#showFinalDetails').removeClass('d-none');
                }


            } else {
                $('#response').html('<p class="text text-danger">Please select products & customer </p>');
            }
        }
    });

}
// Global scope: keeps track of all variations loaded/selected
let productVariationsMap = {};
//find image

function findImage(gallery = null, color_id, defaultImage, baseUrl) {
    let file_name = defaultImage;
    if (Array.isArray(gallery)) {
        gallery.forEach((imgItem) => {
            imgItem.color_id == color_id ? file_name = `<img id="" src="${baseUrl}storage/products/colors/thumbs/${imgItem.file_name}" width="30px" />` : file_name;
        });
    }
    return file_name;
}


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
                        // Sanitize uniqueKey so spaces/slashes don't break jQuery IDs
                        const rawKey = `${item.product.randomid}-${item.sku}`;
                        const uniqueKey = rawKey.replace(/[^a-zA-Z0-9-_]/g, '_');
                        const productName = `${item.product.name} , color : ${item.color.name} ; Size: ${item.brand_size.size} ; Brand: ${item.product.brand.name}`;

                        const defaultImgPath = item.product.image
                            ? `<img src="${baseUrl}storage/products/thumbs/${item.product.image}" width="30px" />`
                            : `<img src="${baseUrl}storage/icons/noimg.png" class="img-thumbnail" />`;
                        const imgPath = findImage(item.product.galleries, item.color.id, defaultImgPath, baseUrl, rawKey);

                        // Store details in map if not already stored
                        if (!Object.hasOwn(productVariationsMap, uniqueKey)) {
                            productVariationsMap[uniqueKey] = {
                                productName: item.product.name,
                                randomId: item.product.randomid,
                                gst: item.product.gst,
                                slug: item.product.slug,
                                size: item.brand_size.size,
                                size_id: item.brand_size.id,
                                imagePath: imgPath,
                                quantity: item.quantity,
                                sku: item.sku,
                                mrp_price: item.mrp_price,
                                selling_price: item.selling_price,
                                color: item.color.name,
                                color_id: item.color.id,
                                discount_percentage: item.discount_percentage,
                            };
                        }

                        // Skip showing in suggestion dropdown if ALREADY added to the order list
                        if ($('#cart_item_' + uniqueKey).length > 0) {
                            return;
                        }



                        list += `
                            <li id="suggest_${uniqueKey}" class="addtforOrder py-2" 
                                data-variation-key="${uniqueKey}"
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

// Add item to order list
$(document).on('click', '.addtforOrder', function () {
    $('#variationSelectBox').html('');
    const variationKey = $(this).data('variation-key');
    const variationDetails = productVariationsMap[variationKey];

    // Safety check: prevent duplicate rows in #allItemList
    if (!variationDetails || $('#cart_item_' + variationKey).length > 0) {
        return;
    }
    const productRandId = variationDetails.randomId;
    const imageURL = $(this).find('img').attr('src');


    const imageBlock = `<div class="col-md-1 text-center">${variationDetails.imagePath}</div>`;
    const prodNameBlock = `<div class="col-md-3">${variationDetails.productName}</div>`;
    const skuBlock = `<div class="col-md-2">${variationDetails.sku}</div>`;
    const prodSize = `<div class="col-md-1 text-uppercase">${variationDetails.size}</div>`;
    const prodColor = `<div class="col-md-1">${variationDetails.color}</div>`;
    const sellingPrice = `<div class="col-md-2">₹${variationDetails.selling_price}</div>`;
    const quantity = `<div class="col-md-1">
    <input type="number" class="form-control item-qty" 
        value="1" min="1" max="${variationDetails.quantity}"
        data-slug="${productRandId}"
        data-sku="${variationDetails.sku}"
        data-size="${variationDetails.size}"
        data-size-id="${variationDetails.size_id}"
        data-color="${variationDetails.color}"
        data-color-id="${variationDetails.color_id}"
        data-name="${variationDetails.productName}"
        data-mrp="${variationDetails.mrp_price}"
        data-image-url="${imageURL}"
        data-selling-price=${variationDetails.selling_price}
        name="item_qunatity"
        placeholder="Enter Quantity . Available quantity : ${variationDetails.quantity}"
     data-key="${variationKey}"></div>`;
    const deleteIcon = `<div class="col-md-1 removeItem" style="cursor:pointer;" data-call="list" data-slug="${variationDetails.sku}"><i class="fas fa-trash text-danger"></i></div>`;

    const rowBlock = `
        <div prod-slug="${variationDetails.sku}" class="row mt-1 selectedProductForOrder cart_item_${variationKey}" id="cart_item_${variationDetails.sku}" data-prd-id="${variationKey}">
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
    $(this).remove();

    if ($('.addtforOrder').length === 0) {
        $('#suggestionList').hide();
    }
});

// Remove item from order list
$(document).on('click', '.removeItem', function () {
    const removedId = $(this).data('slug');
    const callingFrom = $(this).data('call');
    // console.log(removedId)

    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    let url = '/admin/orders/remove-from-cart';
    $.ajax({
        url: url,
        headers: { 'X-XSRF-TOKEN': csrfToken },
        beforeSend: function (xhr) {
            xhr.setRequestHeader('X-CSRF-Token', csrfToken);
        },
        type: "POST",
        data: { sessionId: cartSessionId, itemId: removedId },
        success: function (getData) {
            delete productVariationsMap[removedId];
            $('#cart_item_' + removedId).remove();
            $('#checkout_product_' + removedId).remove();
            $('.searchProduct').val('').attr('value', '');
            $('#suggestionList').html('').hide();
            if (callingFrom == 'checkout') {
                switchTabs(3); //reload summary
            }
        }
    });






});
let customerMap = {};
$('.searchCustomer').on('keyup', debounce(function (e) {
    const customerSearchInput = $(this).val().trim();
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const customerType = $('#customerType').val();

    const params = {
        type: customerType,
        query: customerSearchInput
    };
    console.log(params);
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
                let list = '';
                if (getData && Array.isArray(getData)) {
                    const customers = getData;
                    customers.forEach((item) => {
                        const custmerFName = item.first_name;
                        const custmerLName = item.last_name;
                        const customerEmail = item.email;
                        const gender_id = item.gender_id;
                        const phone_number = item.customer_detail.phone_number;
                        const alt_phone_number = item.customer_detail.alt_phone_number;
                        const picture = item.customer_detail.picture;
                        const customer_types_id = item.customer_detail.customer_types_id;

                        const uniqueKey = item.randomid;
                        const defaultAddress = item.customer_addresses[0] ? item.customer_addresses[0] : [];
                        if (!Object.hasOwn(customerMap, uniqueKey)) {
                            if (defaultAddress.is_default == '1') {
                                customerMap[uniqueKey] = {
                                    first_name: custmerFName,
                                    last_name: custmerLName,
                                    email: customerEmail,
                                    gender_id: gender_id,
                                    addressline_1: defaultAddress.addressline_1,
                                    phone_number: phone_number,
                                    alt_phone_number: alt_phone_number,
                                    addressline_2: defaultAddress.addressline_2,
                                    city: defaultAddress.city,
                                    district: defaultAddress.district,
                                    state: defaultAddress.state,
                                    pin: defaultAddress.pin,
                                    landmark: defaultAddress.landmark,
                                    instruction: defaultAddress.instruction,
                                    address_type: defaultAddress.address_type,
                                    picture: picture,
                                    customer_types_id: customer_types_id,
                                    is_default: defaultAddress.is_default
                                };
                            } else {
                                customerMap[uniqueKey] = {
                                    first_name: custmerFName,
                                    last_name: custmerLName,
                                    email: customerEmail,
                                    gender_id: gender_id,
                                    phone_number: phone_number,
                                    alt_phone_number: alt_phone_number,
                                    addressline_1: '',
                                    addressline_2: '',
                                    city: '',
                                    district: '',
                                    state: '',
                                    pin: '',
                                    landmark: '',
                                    instruction: '',
                                    address_type: 'H',
                                    picture: picture,
                                    customer_types_id: customer_types_id,
                                    is_default: 1
                                };
                            }

                        }
                        const cityStateAddline1 =
                            customerMap[uniqueKey].city ? '-' + customerMap[uniqueKey].city + ',' + customerMap[uniqueKey].state + ',' + customerMap[uniqueKey].addressline_1 : '';
                        list += `
                            <li
                            data-user-id="${uniqueKey}"
                            id="suggest_customer_${uniqueKey}" class="customerAddress py-2" 
                                style="padding-left:10px; background-color:#F0EDED;color:#000;border-left:30px" 
                                >
                                ${item.first_name + ` ` + item.last_name} 
                                -${item.email}
                                - ${item.customer_detail.phone_number}
                                ${cityStateAddline1}
                            </li>`;
                    });

                    if (list !== '') {
                        $('#customerSuggestionList').html(list).removeClass('d-none').show();
                    } else {
                        $('#customerSuggestionList').html('').hide();
                    }

                }

            }
        });
    } else {
        $('#customerSuggestionList').html('').hide();
    }


}, 300));


$(document).on('click', '.customerAddress', function () {
    const userRandomId = $(this).data('user-id');
    $(this).remove();
    console.log(customerMap[userRandomId]);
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
    $('#address_type_' + addressType).prop('checked', true);
    customerMap[userRandomId].is_default == '1' ? $('#is_default').prop('checked', true) : $('#is_default').prop('checked', false);


    const curretDate = new Date().toISOString().split('T')[0];

    console.log(curretDate)
    $('#order_date').val(curretDate);



});

// create Session-id 

$(document).on("submit", "#cartProducts", function (event) {
    event.preventDefault();
    $('#response').removeClass('alert-danger').html('');
    let items = [];

    $('.item-qty').each(function () {
        const qnt = $(this).val();
        const slug = $(this).data('slug');
        const name = $(this).data('name');
        const color = $(this).data('color');
        const sizeId = $(this).data('size-id');
        const colorId = $(this).data('color-id');
        const size = $(this).data('size');
        const sku = $(this).data('sku');
        const selling_price = $(this).data('selling-price');
        const mrp = $(this).data('mrp');
        const imageURL = $(this).data('image-url');

        items.push({
            slug: slug,
            quantity: qnt,
            sku: sku,
            name: name,
            color: color,
            size_id: sizeId,
            color_id: colorId,
            size: size,
            selling_price: selling_price,
            mrp: mrp,
            imageURL: imageURL
        });
    });

    // console.log(items); return false;

    let url = '/admin/orders/save-to-cart';
    if (items.length > 0) {
        try {

            $('#cartProductsForm').text('Proceding...').prop('disabled', true);
            let csrfToken = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url: url,
                headers: { 'X-XSRF-TOKEN': csrfToken },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', csrfToken);
                },
                type: "POST",
                data: { items, sessionId: cartSessionId },
                success: function (res) {
                    // console.log(res);
                    if (res.status) {
                        $('.switchTabs').removeClass('active');
                        $('#customer').addClass('active');

                        $('#orderStep-1').addClass('d-none').removeClass('show active');
                        $('#orderStep-2').removeClass('d-none').addClass('show active');


                    }


                }
            });
            $('#suggestionList').html('');
        }
        catch (error) {
            console.log('Catched an error:' + error);
            $('#response').addClass('alert-danger')
                .html('<p class="text text-white">Catched an error : ' + error + '</p>');
        } finally {
            $('#cartProductsForm').prop('disabled', false).text('Proceed');
        }

    } else {
        $('#response').addClass('alert-danger').html('<p class="text text-white">Please select at least one product.</p>');
    }

});

//order->customer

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
    submitHandler: function (form) {
        $('#response').removeClass('alert-danger').html('');
        const $submitBtn = $(form).find('button[type="submit"]');
        $submitBtn.prop('disabled', true);
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const url = '/admin/orders/save-customer';
        const payload = Object.fromEntries(new FormData(form));
        payload.sessionId = cartSessionId;
        $.ajax({
            url: url,
            headers: { 'X-XSRF-TOKEN': csrfToken },
            beforeSend: function (xhr) {
                xhr.setRequestHeader('X-CSRF-Token', csrfToken);
            },
            type: "POST",
            data: payload,
            success: function (response) {
                console.log(response);

                response.status ? $('#summary').trigger('click')
                    : $('#response').html('<p class="text text-danger">Please enter all mandatory fields and proceed to checkout.</p>');;
                // form.reset(); // Optional: clear the form
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON.errors) {
                    const validator = $(form).validate();
                    validator.showErrors(xhr.responseJSON.errors);
                } else {
                    alert("An error occurred while submitting the form.");
                }
            },
            complete: function () {
                $submitBtn.prop('disabled', false);
            }

        });

        // Return false to ensure standard form submission is blocked
        return false;
    }
});

//search customer

// place order
function orderAction(param) {

    $('.submitOrder').prop('disabled', true);
    $('#order_' + param).text('....');
    const payment_method = $('#payment_method').val();
    const payment_information = $('#payment_information').val();
    const parameters = {
        cartSessionId: cartSessionId,
        payment_method: payment_method,
        payment_information: payment_information,
        action_type: param
    }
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
            data: { parameters: parameters },
            success: function (getData) {
                if (getData.status) {
                    window.location('/admin/orders/');
                }
            }
        });
    } catch (error) {
        console.log('submit error' + error);
    } finally {
        $('.submitOrder').prop('disabled', false);
    }




}


