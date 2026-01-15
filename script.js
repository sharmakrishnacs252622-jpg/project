/* ======================================================
   SLIDER
====================================================== */
(() => {
    const slides = document.querySelectorAll(".slide");
    if (!slides.length) return;

    let index = 0;
    setInterval(() => {
        slides.forEach(s => s.classList.remove("active"));
        index = (index + 1) % slides.length;
        slides[index].classList.add("active");
    }, 4000);
})();

/* ======================================================
   CART CORE
====================================================== */
function getCart() {
    return JSON.parse(localStorage.getItem("cart")) || [];
}

function setCart(cart) {
    localStorage.setItem("cart", JSON.stringify(cart));
}

function updateCartCount() {
    const el = document.getElementById("cart-count");
    if (!el) return;
    el.innerText = getCart().reduce((s, i) => s + i.qty, 0);
}

document.addEventListener("DOMContentLoaded", updateCartCount);

/* ======================================================
   ADD TO CART
====================================================== */
function addToCart(name, price, image) {
    const cart = getCart();
    const item = cart.find(p => p.name === name);

    if (item) item.qty++;
    else cart.push({ name, price: Number(price), qty: 1, image });

    setCart(cart);
    updateCartCount();
    showToast("Added to cart ✔");
}

window.addToCart = addToCart;

/* ======================================================
   CART PAGE
====================================================== */
function renderCart() {
    const items = document.getElementById("cart-items");
    const totalEl = document.getElementById("total");
    if (!items || !totalEl) return;

    const cart = getCart();
    items.innerHTML = "";
    let total = 0;

    if (!cart.length) {
        items.innerHTML = "<p>Your cart is empty.</p>";
        totalEl.innerText = "₹0";
        return;
    }

    cart.forEach((item, i) => {
        total += item.price * item.qty;

        items.innerHTML += `
        <div class="cart-item">
            <img src="${item.image}">
            <div class="cart-info">
                <h4>${item.name}</h4>
                <p>₹${item.price} × ${item.qty}</p>
            </div>

            <div class="qty-box">
                <button onclick="changeQty(${i},-1)">−</button>
                <span>${item.qty}</span>
                <button onclick="changeQty(${i},1)">+</button>
            </div>

            <button class="remove-btn" onclick="removeItem(${i})">✖</button>
        </div>`;
    });

    totalEl.innerText = "₹" + total;
}

document.addEventListener("DOMContentLoaded", renderCart);

function changeQty(i, d) {
    const cart = getCart();
    cart[i].qty += d;
    if (cart[i].qty <= 0) cart.splice(i, 1);
    setCart(cart);
    renderCart();
    updateCartCount();
}

function removeItem(i) {
    const cart = getCart();
    cart.splice(i, 1);
    setCart(cart);
    renderCart();
    updateCartCount();
}

/* ======================================================
   CHECKOUT SUMMARY
====================================================== */
function loadCheckout() {
    const box = document.getElementById("checkout-items");
    const totalEl = document.getElementById("checkout-total");
    if (!box || !totalEl) return;

    const cart = getCart();
    let total = 0;
    box.innerHTML = "";

    cart.forEach(i => {
        total += i.price * i.qty;
        box.innerHTML += `
        <div>
            <strong>${i.name}</strong>
            <span>₹${i.price} × ${i.qty}</span>
        </div>`;
    });

    totalEl.innerText = "₹" + total;
}

document.addEventListener("DOMContentLoaded", loadCheckout);

/* ======================================================
   PLACE ORDER
====================================================== */
function placeOrder(event) {
    event.preventDefault();

    const name = document.getElementById("cust-name").value.trim();
    const phone = document.getElementById("cust-phone").value.trim();
    const email = document.getElementById("cust-email").value.trim();
    const address = document.getElementById("cust-address").value.trim();

    if (!name || !phone || !address) {
        alert("Please fill all required details");
        return;
    }

    const cart = getCart();
    if (!cart.length) {
        alert("Your cart is empty");
        return;
    }

    const total = cart.reduce((s, i) => s + i.price * i.qty, 0);

    fetch("../php/save_order.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ name, phone, email, address, products: cart, total })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status !== "success") {
            alert("Order failed");
            return;
        }

        localStorage.removeItem("cart");
        updateCartCount();

        window.location.href =
          "../pages/order-success.html?order=" + data.order_id;
    })
    .catch(() => alert("Network error"));
}

/* ======================================================
   TOAST
====================================================== */
function showToast(msg) {
    const toast = document.getElementById("toast");
    if (!toast) return;
    toast.innerText = msg;
    toast.classList.add("show");
    setTimeout(() => toast.classList.remove("show"), 2000);
}

/* ======================================================
   GLOBAL SEARCH (HOME → SHOP)
====================================================== */
const searchInput = document.getElementById("globalSearch");
if (searchInput) {
    searchInput.addEventListener("keydown", e => {
        if (e.key === "Enter" && searchInput.value.trim()) {
            window.location.href =
              `pages/shop.html?search=${encodeURIComponent(searchInput.value.trim())}`;
        }
    });
}

/* ======================================================
   SHOP PAGE SEARCH FILTER
====================================================== */
document.addEventListener("DOMContentLoaded", () => {
    const params = new URLSearchParams(window.location.search);
    const searchQuery = params.get("search");
    if (!searchQuery) return;

    document.querySelectorAll(".product-card").forEach(card => {
        const text = card.innerText.toLowerCase();
        if (!text.includes(searchQuery.toLowerCase())) {
            card.style.display = "none";
        }
    });
});

hamburger.addEventListener("click", () => {
  mobileMenu.classList.toggle("show");
});

function signup(event) {
    event.preventDefault(); // page reload stop

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const pass = document.getElementById("pass").value.trim();

    if (!name || !email || !pass) {
        alert("Please fill all fields");
        return;
    }

    fetch("../php/signup.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            name: name,
            email: email,
            password: pass
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            alert("Account created successfully 🎉");
            window.location.href = "login.html";
        } else {
            alert(data.message || "Signup failed");
        }
    })
    .catch(() => {
        alert("Server error. Try again later.");
    });
}
