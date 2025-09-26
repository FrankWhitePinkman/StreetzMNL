// DECLARE ARRAY PARA SA CART //
const cartItems = [];

// UPDATE NUNG CART DROPDOWN //
function updateCartDropdown() {
    const cartDropdown = $('#cart-items');
    const cartCount = $('#cart-item-count');
    cartDropdown.empty();

    if (cartItems.length === 0) {
        cartDropdown.append('<li><a class="dropdown-item" href="#">Your cart is empty</a></li>');
        cartCount.text('(0)');
        return;
    }

    cartItems.forEach((item, index) => {
        const listItem = `
            <li>
                <div class="d-flex justify-content-between align-items-center">
                    <a class="dropdown-item" href="#">${item.name} (Size: ${item.size}) - ₱${item.price} x ${item.quantity}</a>
                    <button class="btn btn-danger btn-sm" data-index="${index}" data-id="${item.id}">X</button>
                </div>
            </li>
        `;
        cartDropdown.append(listItem);
    });

    const clearAllItem = `
        <li><hr class="dropdown-divider"></li>
        <li><button class="dropdown-item" id="clear-cart">Clear All</button></li>
    `;
    
    cartDropdown.append(clearAllItem);

    const checkOut = `
        <li><hr class="dropdown-divider2"></li>
        <li><button class="dropdown-item" id="checkout">Check Out</button></li>
    `;

    cartDropdown.append(checkOut);

    const totalQuantity = cartItems.reduce((total, item) => total + parseInt(item.quantity), 0);
    cartCount.text(`(${totalQuantity})`);
}

// LOAD CART ITEMS GALING SA DATABASE //
function loadCartItemsFromDatabase() {
    fetch('cart.php', {
        method: 'GET',
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'error') {
            console.error('Error fetching cart items:', data.message);
            return;
        }
        cartItems.length = 0;
        data.items.forEach(item => cartItems.push(item));
        updateCartDropdown();
    })
    .catch(error => {
        console.error("Fetch error:", error);
        alert("An error occurred while loading the cart items. Please try again.");
    });
}

// DELETE ITEM FROM CART
function deleteCartItem(index) {
    const item = cartItems[index];
    fetch('cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ delete: true, id: item.id }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            cartItems.splice(index, 1);
            updateCartDropdown(); // Update cart dropdown after deletion
        }
    })
    .catch(error => {
        console.error("Fetch error:", error);
    });
}

// EVENT LISTENER FOR DELETE BUTTON
$(document).on('click', '.btn-danger', function (event) {
    const index = $(this).data('index');
    deleteCartItem(index);
    event.stopPropagation();
});

// EVENT LISTENER PARA SA CLEAR ALL BUTTON //
$(document).on('click', '#clear-cart', function (event) {
    fetch('cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ clear_all: true }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            cartItems.length = 0;
            updateCartDropdown();
        }
    })
    .catch(error => {
        console.error("Fetch error:", error);
    });
    event.stopPropagation();
});

// CHECKOUT MODAL//
function showReceiptModal() {
    const receiptItems = $('#receiptItems');
    const totalAmountElem = $('#totalAmount');
    receiptItems.empty();

    let totalAmount = 0;

    cartItems.forEach(item => {
        const itemTotal = item.price * item.quantity;
        totalAmount += itemTotal;

        const listItem = `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                ${item.name} (Size: ${item.size}) - ₱${item.price} x ${item.quantity}
                <span>₱${itemTotal.toFixed(2)}</span>
            </li>
        `;
        receiptItems.append(listItem);
    });

    totalAmountElem.text(totalAmount.toFixed(2));

    $('#receiptModal').modal('show');
}

$(document).on('click', '#checkout', function (event) {
    event.stopPropagation();
    showReceiptModal();
});

$(document).on('click', '#confirmCheckout', function (event) {
    const name = $('#customerName').val().trim();
    const address = $('#address').val().trim();
    const zip = $('#Zip').val().trim();
    const phone = $('#phone').val().trim();
    
    if (!name || !address || !zip || !phone) {
        alert("Please fill out all required fields.");
        return;
    }

    const emailParams = {
        customer_name: name,
        customer_address: address,
        customer_zip: zip,
        customer_phone: phone,
        items: cartItems.map(item => `${item.name} (Size: ${item.size}) - ₱${item.price} x ${item.quantity}`).join('\n'),
        total_amount: $('#totalAmount').text()
    };

    emailjs.send("service_z2f18s2", "template_9jnvuk9", emailParams, "IRmjbHzUdROSgGlGH")
        .then(function(response) {
            alert("Email sent successfully!");
        }, function(error) {
            console.error("Email.js error:", error);
            alert("There is something wrong sending email");
        });

    fetch('cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ clear_all: true }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            cartItems.length = 0;
            updateCartDropdown();
            $('#receiptModal').modal('hide');
            alert('Thank you for your purchase!');
        }
    })
    .catch(error => {
        console.error("Fetch error:", error);
    });
});

// ADD TO CART EVENT //
function bindAddToCartEvent() {
    $(document).off('click', '.add-to-cart-btn');

    $(document).on('click', '.add-to-cart-btn', function () {
        const productElement = $(this).closest('.bginfo');
        const productName = productElement.find('.collection-name h5').text();
        let productPrice = productElement.find('p:contains("Price")').text();
        productPrice = productPrice.split('₱')[1].replace(/,/g, '').trim();
        const productSize = productElement.find('select.size').val();
        let productQuantity = parseInt(productElement.find('input[type="number"]').val());

        // Validate quantity and price
        if (isNaN(productQuantity) || productQuantity <= 0) {
            alert("Please enter a valid quantity.");
            return;
        }
        if (isNaN(productPrice) || productPrice <= 0) {
            alert("Invalid price detected.");
            return;
        }

        fetch('cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                name: productName, 
                price: productPrice, 
                size: productSize, 
                quantity: productQuantity 
            }),
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                loadCartItemsFromDatabase();
                updateCartDropdown();
            } else {
                alert("Error adding item to cart: " + data.message);
            }
        })
        .catch(error => {
            console.error("Fetch error:", error);
            alert("An error occurred while adding the item to the cart. Please try again.");
        });
    });
}

// LOAD CART ITEMS ON PAGE REFRESH //
loadCartItemsFromDatabase();
