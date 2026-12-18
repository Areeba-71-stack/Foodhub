
let cart = [];

const addButtons = document.querySelectorAll(".add-btn");
const cartCount = document.getElementById("cart-count");
const cartItems = document.getElementById("cart-items");
const cartTotal = document.getElementById("cart-total");
const cartSection = document.getElementById("cart-section");
const cartToggle = document.getElementById("cart-toggle");
const clearCartButton = document.getElementById("clear-cart");


// Add food to cart
addButtons.forEach(function(button) {

    if (!button.dataset.name) {
        return;
    }

    button.addEventListener("click", function() {

        const name = button.dataset.name;
        const price = Number(button.dataset.price);

        const existingItem = cart.find(function(item) {
            return item.name === name;
        });

        if (existingItem) {

            existingItem.quantity++;

        } else {

            cart.push({
                name: name,
                price: price,
                quantity: 1
            });

        }

        updateCart();

        alert(name + " added to cart!");

    });

});


// Update cart
function updateCart() {

    cartItems.innerHTML = "";

    let totalItems = 0;
    let totalPrice = 0;

    if (cart.length === 0) {

        cartItems.innerHTML = "<p>Your cart is empty.</p>";

    }

    cart.forEach(function(item, index) {

        totalItems += item.quantity;

        totalPrice += item.price * item.quantity;

        const itemElement = document.createElement("div");

        itemElement.className = "cart-item";

        itemElement.innerHTML = `
            <p>
                ${item.name}
                - Rs. ${item.price}
                × ${item.quantity}
            </p>

            <button class="remove-btn" data-index="${index}">
                Remove
            </button>
        `;

        cartItems.appendChild(itemElement);

    });


    cartCount.textContent = totalItems;

    cartTotal.textContent = totalPrice;


    // Remove item
    const removeButtons = document.querySelectorAll(".remove-btn");

    removeButtons.forEach(function(button) {

        button.addEventListener("click", function() {

            const index = Number(button.dataset.index);

            cart.splice(index, 1);

            updateCart();

        });

    });

}


// Show or hide cart
cartToggle.addEventListener("click", function() {

    cartSection.classList.toggle("show-cart");

    cartSection.scrollIntoView({
        behavior: "smooth"
    });

});


// Clear cart
clearCartButton.addEventListener("click", function() {

    cart = [];

    updateCart();

});


// Initial cart update
updateCart();
