
/* ==========================================
   BOHO SOUL - MAIN JAVASCRIPT
========================================== */

document.addEventListener("DOMContentLoaded", function () {

    const CART_KEY = "bohoSoulCart";

    const settings = window.bohoSettings || {};
    const whatsappNumber = settings.whatsapp || "201201225087";

    /* ======================================
       1. CART STORAGE
    ====================================== */

    function getCart() {
        try {
            const savedCart = localStorage.getItem(CART_KEY);
            return savedCart ? JSON.parse(savedCart) : [];
        } catch (error) {
            return [];
        }
    }

    function saveCart(cart) {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        updateCartCount();
        renderCartPage();
        renderCheckoutSummary();
    }

    function formatPrice(price) {
        return Number(price).toLocaleString("en-US") + " EGP";
    }

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, function (character) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            }[character];
        });
    }

    function updateCartCount() {
        const countElement = document.getElementById("header-cart-count");

        if (!countElement) return;

        const totalItems = getCart().reduce(function (total, item) {
            return total + Number(item.quantity || 1);
        }, 0);

        countElement.textContent = totalItems;
    }

    /* ======================================
       2. ADD PRODUCTS TO CART
    ====================================== */

    function addToCart(product) {
        if (!product.id || !product.name || !Number.isFinite(product.price)) {
            alert("Sorry, this product could not be added.");
            return;
        }

        const cart = getCart();

        const existingProduct = cart.find(function (item) {
            return String(item.id) === String(product.id);
        });

        if (existingProduct) {
            existingProduct.quantity += 1;
        } else {
            cart.push({
                id: String(product.id),
                name: product.name,
                price: product.price,
                image: product.image,
                quantity: 1
            });
        }

        saveCart(cart);
        alert(product.name + " has been added to your cart.");
    }

    document.addEventListener("click", function (event) {
        const addButton = event.target.closest(".add-to-cart");

        if (!addButton) return;

        const product = {
            id: addButton.dataset.productId,
            name: addButton.dataset.productName,
            price: Number(addButton.dataset.productPrice),
            image: addButton.dataset.productImage
        };

        addToCart(product);
    });

    /* ======================================
       3. REMOVE PRODUCTS
    ====================================== */

    function removeFromCart(productId) {
        const updatedCart = getCart().filter(function (item) {
            return String(item.id) !== String(productId);
        });

        saveCart(updatedCart);
    }

    /* ======================================
       4. CHANGE PRODUCT QUANTITY
    ====================================== */

    function changeQuantity(productId, change) {
        const cart = getCart();

        const product = cart.find(function (item) {
            return String(item.id) === String(productId);
        });

        if (!product) return;

        product.quantity += change;

        if (product.quantity <= 0) {
            removeFromCart(productId);
            return;
        }

        saveCart(cart);
    }

    document.addEventListener("click", function (event) {

        const removeButton = event.target.closest("[data-remove-product]");

        if (removeButton) {
            removeFromCart(removeButton.dataset.removeProduct);
            return;
        }

        const quantityButton = event.target.closest("[data-quantity-change]");

        if (quantityButton) {
            changeQuantity(
                quantityButton.dataset.productId,
                Number(quantityButton.dataset.quantityChange)
            );
        }
    });

    /* ======================================
       5. RENDER CART PAGE
    ====================================== */

    function renderCartPage() {
        const container = document.getElementById("cart-page-content");

        if (!container) return;

        const cart = getCart();

        if (cart.length === 0) {
            container.innerHTML = `
                <div class="empty-cart">
                    <p>Your cart is currently empty.</p>
                    <a class="button button-primary" href="${escapeHTML(settings.shopUrl || "/shop/")}">
                        EXPLORE THE SHOP
                    </a>
                </div>
            `;
            return;
        }

        let total = 0;

        let productsHTML = cart.map(function (item) {
            const quantity = Number(item.quantity) || 1;
            const price = Number(item.price) || 0;
            const subtotal = price * quantity;

            total += subtotal;

            return `
                <div class="cart-item">
                    <img src="${escapeHTML(item.image)}" alt="${escapeHTML(item.name)}">

                    <div class="cart-item-details">
                        <h3>${escapeHTML(item.name)}</h3>
                        <p>${formatPrice(price)}</p>

                        <div class="cart-quantity">
                            <button type="button"
                                data-quantity-change="-1"
                                data-product-id="${escapeHTML(item.id)}"
                                aria-label="Decrease quantity">−</button>

                            <span>${quantity}</span>

                            <button type="button"
                                data-quantity-change="1"
                                data-product-id="${escapeHTML(item.id)}"
                                aria-label="Increase quantity">+</button>
                        </div>

                        <p>Subtotal: ${formatPrice(subtotal)}</p>
                    </div>

                    <button type="button"
                        class="remove-from-cart"
                        data-remove-product="${escapeHTML(item.id)}">
                        REMOVE
                    </button>
                </div>
            `;
        }).join("");

        container.innerHTML = `
            <div class="cart-products">
                ${productsHTML}
            </div>

            <div class="cart-total">
                Total: ${formatPrice(total)}
            </div>
        `;
    }

    /* ======================================
       6. CHECKOUT SUMMARY
    ====================================== */

    function renderCheckoutSummary() {
        const container = document.getElementById("checkout-order-summary");

        if (!container) return;

        const cart = getCart();

        if (cart.length === 0) {
            container.innerHTML = `
                <p>Your cart is empty. Please add products before checkout.</p>
                <a href="${escapeHTML(settings.shopUrl || "/shop/")}">Continue Shopping</a>
            `;
            return;
        }

        let total = 0;

        const itemsHTML = cart.map(function (item) {
            const quantity = Number(item.quantity) || 1;
            const subtotal = Number(item.price) * quantity;

            total += subtotal;

            return `
                <p>
                    ${escapeHTML(item.name)} × ${quantity}
                    <strong>${formatPrice(subtotal)}</strong>
                </p>
            `;
        }).join("");

        container.innerHTML = `
            <div class="checkout-summary">
                <h3>Your Order</h3>
                ${itemsHTML}
                <hr>
                <h3>Total: ${formatPrice(total)}</h3>
            </div>
        `;
    }

    /* ======================================
       7. SEND ORDER TO WHATSAPP
    ====================================== */

    const checkoutForm = document.getElementById("boho-checkout-form");

    if (checkoutForm) {
        checkoutForm.addEventListener("submit", function (event) {
            event.preventDefault();

            const cart = getCart();

            if (cart.length === 0) {
                alert("Your cart is empty. Please add products first.");
                return;
            }

            const customerName = document.getElementById("customer-name").value.trim();
            const customerPhone = document.getElementById("customer-phone").value.trim();
            const customerAddress = document.getElementById("customer-address").value.trim();
            const customerNotes = document.getElementById("customer-notes").value.trim();

            if (!customerName || !customerPhone || !customerAddress) {
                alert("Please complete all required fields.");
                return;
            }

            let total = 0;

            let orderLines = cart.map(function (item, index) {
                const quantity = Number(item.quantity) || 1;
                const subtotal = Number(item.price) * quantity;

                total += subtotal;

                return (
                    (index + 1) + ". " + item.name +
                    "\nQuantity: " + quantity +
                    "\nPrice: " + formatPrice(item.price) +
                    "\nSubtotal: " + formatPrice(subtotal)
                );
            });

            const message = [
                "Hello BOHO SOUL!",
                "",
                "I would like to place an order.",
                "",
                "CUSTOMER DETAILS",
                "Name: " + customerName,
                "Phone: " + customerPhone,
                "Address: " + customerAddress,
                "",
                "ORDER DETAILS",
                orderLines.join("\n\n"),
                "",
                "TOTAL: " + formatPrice(total),
                "",
                "Notes: " + (customerNotes || "None"),
                "",
                "Thank you!"
            ].join("\n");

            const whatsappURL =
                "https://wa.me/" +
                whatsappNumber.replace(/\D/g, "") +
                "?text=" +
                encodeURIComponent(message);

            window.open(whatsappURL, "_blank");
        });
    }

    /* ======================================
       8. MOBILE NAVIGATION
    ====================================== */

    const menuButton = document.querySelector(".mobile-menu-toggle");
    const navigation = document.querySelector(".main-navigation");

    if (menuButton && navigation) {
        menuButton.addEventListener("click", function () {
            const isOpen = navigation.classList.toggle("is-open");

            menuButton.setAttribute("aria-expanded", String(isOpen));
            menuButton.setAttribute(
                "aria-label",
                isOpen ? "Close navigation menu" : "Open navigation menu"
            );
        });

        navigation.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                navigation.classList.remove("is-open");
                menuButton.setAttribute("aria-expanded", "false");
            });
        });
    }

    /* ======================================
       9. INITIAL PAGE UPDATE
    ====================================== */

    updateCartCount();
    renderCartPage();
    renderCheckoutSummary();

});

