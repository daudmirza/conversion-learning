<?php

$publishableKey = "YOUR_PUBLISHABLE_KEY_HERE";
$secretKey = "YOUR_SECRET_KEY_HERE";

$products = [
    "whey-protein-001" => [
        "id" => "whey-protein-001",
        "name" => "Whey Protein",
        "price" => 10,
        "amount" => 1000,
        "image" => "https://images.unsplash.com/photo-1579722821273-0f6c7d44362f?auto=format&fit=crop&w=900&q=80",
        "description" => "High-quality whey protein for muscle recovery and growth."
    ],
    "creatine-002" => [
        "id" => "creatine-002",
        "name" => "Creatine Monohydrate",
        "price" => 20,
        "amount" => 2000,
        "image" => "https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?auto=format&fit=crop&w=900&q=80",
        "description" => "Pure creatine monohydrate to support strength and performance."
    ],
    "preworkout-003" => [
        "id" => "preworkout-003",
        "name" => "Pre Workout",
        "price" => 30,
        "amount" => 3000,
        "image" => "https://images.unsplash.com/photo-1593095948071-474c5cc2989d?auto=format&fit=crop&w=900&q=80",
        "description" => "Energy and focus formula to power your toughest workouts."
    ]
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json");

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid request"]);
        exit;
    }

    $email = trim($data["email"] ?? "");
    $first = trim($data["firstName"] ?? "");
    $last = trim($data["lastName"] ?? "");
    $phone = trim($data["phone"] ?? "");
    $productId = trim($data["productId"] ?? "");

    if ($first === "" || $last === "" || $email === "" || $phone === "") {
        http_response_code(400);
        echo json_encode(["error" => "All contact fields are required"]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid email address"]);
        exit;
    }

    if (!isset($products[$productId])) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid product selected"]);
        exit;
    }

    $product = $products[$productId];

    $postFields = [
        "mode" => "payment",
        "success_url" => "https://serv.funneladdons.com/daud/home.php?success=1",
        "cancel_url" => "https://serv.funneladdons.com/daud/home.php?cancel=1",
        "customer_email" => $email,

        "line_items[0][price_data][currency]" => "usd",
        "line_items[0][price_data][product_data][name]" => $product["name"],
        "line_items[0][price_data][product_data][description]" => $product["description"],
        "line_items[0][price_data][product_data][images][0]" => $product["image"],
        "line_items[0][price_data][unit_amount]" => $product["amount"],
        "line_items[0][quantity]" => 1,

        "metadata[first_name]" => $first,
        "metadata[last_name]" => $last,
        "metadata[phone]" => $phone,
        "metadata[product_id]" => $product["id"],
        "metadata[product_name]" => $product["name"]
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.stripe.com/v1/checkout/sessions");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_USERPWD, $secretKey . ":");
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFields));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    http_response_code($httpCode);
    echo $response;
    exit;
}
?>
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
      box-shadow: 0 12px 30px rgba(0,0,0,0.06);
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

    .error {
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
      box-shadow: 0 8px 20px rgba(0,0,0,0.04);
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

      <?php if (isset($_GET['success'])): ?>
        <div class="status show success">Payment completed successfully.</div>
      <?php endif; ?>

      <?php if (isset($_GET['cancel'])): ?>
        <div class="status show error">Payment was cancelled.</div>
      <?php endif; ?>

      <h2>Contact Form</h2>

      <div class="form-grid">
        <div class="form-group">
          <label for="firstName">First Name</label>
          <input type="text" id="firstName" placeholder="Enter first name">
          <div class="error" id="firstNameError"></div>
        </div>

        <div class="form-group">
          <label for="lastName">Last Name</label>
          <input type="text" id="lastName" placeholder="Enter last name">
          <div class="error" id="lastNameError"></div>
        </div>

        <div class="form-group full">
          <label for="email">Email</label>
          <input type="email" id="email" placeholder="Enter email">
          <div class="error" id="emailError"></div>
        </div>

        <div class="form-group full">
          <label for="phone">Phone</label>
          <input type="tel" id="phone" placeholder="Enter phone number">
          <div class="error" id="phoneError"></div>
        </div>
      </div>

      <div id="statusBox" class="status"></div>
    </div>

    <div class="products-grid">
      <?php foreach ($products as $product): ?>
        <div class="product-card">
          <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
          <div class="product-content">
            <div class="product-id"><?php echo htmlspecialchars($product['id']); ?></div>
            <div class="product-title"><?php echo htmlspecialchars($product['name']); ?></div>
            <div class="product-desc"><?php echo htmlspecialchars($product['description']); ?></div>
            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
            <button
              class="checkout-btn"
              data-product-id="<?php echo htmlspecialchars($product['id']); ?>"
            >
              Checkout with Stripe
            </button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <script>
    const stripe = Stripe("YOUR_PUBLISHABLE_KEY_HERE");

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
    const buttons = document.querySelectorAll(".checkout-btn");

    function showStatus(message, type) {
      statusBox.textContent = message;
      statusBox.className = "status show " + type;
    }

    function clearStatus() {
      statusBox.textContent = "";
      statusBox.className = "status";
    }

    function clearErrors() {
      Object.values(errors).forEach(el => el.textContent = "");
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

    buttons.forEach(button => {
      button.addEventListener("click", async function () {
        if (!validateForm()) return;

        const productId = this.getAttribute("data-product-id");

        buttons.forEach(btn => {
          btn.disabled = true;
          btn.textContent = "Processing...";
        });

        const payload = {
          firstName: fields.firstName.value.trim(),
          lastName: fields.lastName.value.trim(),
          email: fields.email.value.trim(),
          phone: fields.phone.value.trim(),
          productId: productId
        };

        try {
          const res = await fetch("home.php", {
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
          buttons.forEach(btn => {
            btn.disabled = false;
            btn.textContent = "Checkout with Stripe";
          });
        }
      });
    });
  </script>
</body>
</html>
