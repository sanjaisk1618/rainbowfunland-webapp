<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Buy Playzone Membership – Rainbow Funland</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
<h2>Buy Playzone Membership – ₹2000 (10 plays)</h2>
<form id="membership-form">
    <input type="text" id="name" placeholder="Your Name" required><br>
    <input type="text" id="phone" placeholder="Phone Number" required><br>
    <input type="text" id="address" placeholder="Address" required><br>
    <button type="button" id="pay-btn">Pay ₹2000</button>
</form>

<script>
document.getElementById("pay-btn").onclick = function (e) {
    e.preventDefault();

    const name = document.getElementById("name").value;
    const phone = document.getElementById("phone").value;
    const address = document.getElementById("address").value;

    var options = {
        "key": "rzp_test_BpFK8pfvx3ZXhD",
        "amount": 200000,
        "currency": "INR",
        "name": "Rainbow Funland",
        "description": "Playzone Membership – ₹2000",
        "handler": function (response) {
            fetch("verify_payment.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    razorpay_payment_id: response.razorpay_payment_id,
                    name: name,
                    phone: phone,
                    address: address
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    alert("Payment successful! Membership Code: " + data.membership_code);
                    window.location.href = "membership_success.php";
                } else {
                    alert("Payment failed: " + data.error);
                }
            });
        },
        "prefill": {
            "name": name,
            "contact": phone
        },
        "theme": {
            "color": "#0099ff"
        }
    };
    var rzp = new Razorpay(options);
    rzp.open();
};
</script>
</body>
</html>
