<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gym Supplements Store</title>
  <script src="https://js.stripe.com/v3/"></script>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      background: #f4f6fb;
      color: #0f172a;
      padding: 40px 20px;
    }

    .container {
      max-width: 1150px;
      margin: auto;
    }

    .card {
      background: #fff;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
      margin-bottom: 30px;
    }

    h1 {
      font-size: 34px;
      margin-bottom: 10px;
    }

    h2 {
      font-size: 28px;
      margin-bottom: 20px;
    }

    .subtext {
      color: #64748b;
      margin-bottom: 24px;
      line-height: 1.6;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 18px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    .form-group.full {
      grid-column: 1 / -1;
    }

    label {
      font-size: 14px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    input {
      height: 50px;
      border: 1px solid #dbe2ea;
      border-radius: 12px;
      padding: 0 14px;
      font-size: 15px;
      outline: none;
      background: #f8fafc;
    }

    input:focus {
      border-color: #2563eb;
      background: #fff;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
    }

    .error-message {
      font-size: 13px;
      color: #dc2626;
      margin-top: 6px;
      min-height: 18px;
    }

    .products-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
    }

    .product-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
    }

    .product-card img {
      width: 100%;
      height: 230px;
      object-fit: cover;
      display: block;
    }

    .product-content {
      padding: 20px;
    }

    .product-id {
      display: inline-block;
      font-size: 12px;
      font-weight: 700;
      color: #4338ca;
      background: #eef2ff;
      padding: 7px 10px;
      border-radius: 999px;
      margin-bottom: 12px;
    }

    .product-title {
      font-size: 24px;
      font-weight: 800;
      margin-bottom: 10px;
    }

    .product-desc {
      color: #64748b;
      line-height: 1.6;
      min-height: 74px;
      margin-bottom: 14px;
    }

    .product-price {
      font-size: 30px;
      font-weight: 800;
      margin-bottom: 16px;
    }

    .checkout-btn {
      width: 100%;
      border: none;
      background: #0f172a;
      color: #fff;
      padding: 15px 18px;
      border-radius: 12px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: 0.2s ease;
    }

    .checkout-btn:hover {
      opacity: 0.95;
      transform: translateY(-1px);
    }

    .checkout-btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    .status {
      margin-top: 18px;
      padding: 14px 16px;
      border-radius: 12px;
      font-size: 14px;
      display: none;
    }

    .status.show {
      display: block;
    }

    .status.success {
      background: #ecfdf5;
      color: #065f46;
      border: 1px solid #a7f3d0;
    }

    .status.error {
      background: #fef2f2;
      color: #991b1b;
      border: 1px solid #fecaca;
    }

    @media (max-width: 950px) {
      .products-grid {
        grid-template-columns: 1fr;
      }

      .form-grid {
        grid-template-columns: 1fr;
      }

      .form-group.full {
        grid-column: auto;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <h1>Gym Supplements Store</h1>
      <p class="subtext">Fill in your details, then choose any supplement below to continue with Stripe checkout.</p>

      <div id="paymentSuccess" class="status success">Payment completed successfully.</div>
      <div id="paymentCancel" class="status error">Payment was cancelled.</div>

      <h2>Contact Form</h2>

      <div class="form-grid">
        <div class="form-group">
          <label for="firstName">First Name</label>
          <input type="text" id="firstName" placeholder="Enter first name" />
          <div class="error-message" id="firstNameError"></div>
        </div>

        <div class="form-group">
          <label for="lastName">Last Name</label>
          <input type="text" id="lastName" placeholder="Enter last name" />
          <div class="error-message" id="lastNameError"></div>
        </div>

        <div class="form-group full">
          <label for="email">Email</label>
          <input type="email" id="email" placeholder="Enter email" />
          <div class="error-message" id="emailError"></div>
        </div>

        <div class="form-group full">
          <label for="phone">Phone</label>
          <input type="tel" id="phone" placeholder="Enter phone number" />
          <div class="error-message" id="phoneError"></div>
        </div>
      </div>

      <div id="statusBox" class="status"></div>
    </div>

    <div class="products-grid" id="productsGrid"></div>
  </div>

  <script>
    const publishableKey = "YOUR_PUBLISHABLE_KEY_HERE";
    const stripe = Stripe(publishableKey);

    const checkoutEndpoint = "YOUR_BACKEND_CHECKOUT_ENDPOINT_HERE";

    const products = [
      {
        id: "whey-protein-001",
        name: "Whey Protein",
        price: 10,
        amount: 1000,
        image: "https://images.unsplash.com/photo-1579722821273-0f6c7d44362f?auto=format&fit=crop&w=900&q=80",
        description: "High-quality whey protein for muscle recovery and growth."
      },
      {
        id: "creatine-002",
        name: "Creatine Monohydrate",
        price: 20,
        amount: 2000,
        image: "https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?auto=format&fit=crop&w=900&q=80",
        description: "Pure creatine monohydrate to support strength and performance."
      },
      {
        id: "preworkout-003",
        name: "Pre Workout",
        price: 30,
        amount: 3000,
        image: "https://images.unsplash.com/photo-1593095948071-474c5cc2989d?auto=format&fit=crop&w=900&q=80",
        description: "Energy and focus formula to power your toughest workouts."
      }
    ];

    const fields = {
      firstName: document.getElementById("firstName"),
      lastName: document.getElementById("lastName"),
      email: document.getElementById("email"),
      phone: document.getElementById("phone")
    };

    const errors = {
      firstName: document.getElementById("firstNameError"),
      lastName: document.getElementById("lastNameError"),
      email: document.getElementById("emailError"),
      phone: document.getElementById("phoneError")
    };

    const statusBox = document.getElementById("statusBox");
    const productsGrid = document.getElementById("productsGrid");

    function escapeHtml(value) {
      return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
    }

    function renderProducts() {
      productsGrid.innerHTML = products.map(product => `
        <div class="product-card">
          <img src="${escapeHtml(product.image)}" alt="${escapeHtml(product.name)}" />
          <div class="product-content">
            <div class="product-id">${escapeHtml(product.id)}</div>
            <div class="product-title">${escapeHtml(product.name)}</div>
            <div class="product-desc">${escapeHtml(product.description)}</div>
            <div class="product-price">$${Number(product.price).toFixed(2)}</div>
            <button class="checkout-btn" data-product-id="${escapeHtml(product.id)}">
              Checkout with Stripe
            </button>
          </div>
        </div>
      `).join("");
    }

    function showUrlStatusMessages() {
      const params = new URLSearchParams(window.location.search);

      if (params.has("success")) {
        document.getElementById("paymentSuccess").classList.add("show");
      }

      if (params.has("cancel")) {
        document.getElementById("paymentCancel").classList.add("show");
      }
    }

    function showStatus(message, type) {
      statusBox.textContent = message;
      statusBox.className = "status show " + type;
    }

    function clearStatus() {
      statusBox.textContent = "";
      statusBox.className = "status";
    }

    function clearErrors() {
      Object.values(errors).forEach(el => {
        el.textContent = "";
      });
    }

    function validateEmail(email) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function validatePhone(phone) {
      return /^[0-9+\-\s()]{7,20}$/.test(phone);
    }

    function validateForm() {
      clearErrors();
      clearStatus();

      let valid = true;

      if (!fields.firstName.value.trim()) {
        errors.firstName.textContent = "First name is required.";
        valid = false;
      }

      if (!fields.lastName.value.trim()) {
        errors.lastName.textContent = "Last name is required.";
        valid = false;
      }

      if (!fields.email.value.trim()) {
        errors.email.textContent = "Email is required.";
        valid = false;
      } else if (!validateEmail(fields.email.value.trim())) {
        errors.email.textContent = "Enter a valid email address.";
        valid = false;
      }

      if (!fields.phone.value.trim()) {
        errors.phone.textContent = "Phone is required.";
        valid = false;
      } else if (!validatePhone(fields.phone.value.trim())) {
        errors.phone.textContent = "Enter a valid phone number.";
        valid = false;
      }

      return valid;
    }

    function setButtonsLoading(isLoading) {
      document.querySelectorAll(".checkout-btn").forEach(btn => {
        btn.disabled = isLoading;
        btn.textContent = isLoading ? "Processing..." : "Checkout with Stripe";
      });
    }

    async function handleCheckout(button) {
      if (!validateForm()) return;

      if (checkoutEndpoint === "YOUR_BACKEND_CHECKOUT_ENDPOINT_HERE") {
        showStatus(
          "Set checkoutEndpoint to your backend URL. A pure HTML file cannot safely create Stripe Checkout Sessions with a secret key.",
          "error"
        );
        return;
      }

      const productId = button.getAttribute("data-product-id");

      const payload = {
        firstName: fields.firstName.value.trim(),
        lastName: fields.lastName.value.trim(),
        email: fields.email.value.trim(),
        phone: fields.phone.value.trim(),
        productId
      };

      try {
        setButtonsLoading(true);

        const res = await fetch(checkoutEndpoint, {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify(payload)
        });

        const data = await res.json();

        if (!res.ok || !data.id) {
          throw new Error(data.error || "Failed to create checkout session.");
        }

        const result = await stripe.redirectToCheckout({
          sessionId: data.id
        });

        if (result.error) {
          throw new Error(result.error.message);
        }
      } catch (err) {
        showStatus(err.message || "Something went wrong.", "error");
        setButtonsLoading(false);
      }
    }

    renderProducts();
    showUrlStatusMessages();

    document.addEventListener("click", event => {
      const button = event.target.closest(".checkout-btn");
      if (button) {
        handleCheckout(button);
      }
    });
  </script>
</body>
</html>
