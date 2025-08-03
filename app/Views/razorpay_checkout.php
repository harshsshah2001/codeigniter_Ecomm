<!DOCTYPE html>
<html>
<head>
    <title>Razorpay Test Payment</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>

<h2>Redirecting to Razorpay...</h2>
<?php

if(!session()->has('customer_id')) {
    echo "<script>alert('Please login to'); window.location.href='/login';</script>";
    exit;
}

?>
<script>
    var options = {
        "key": "rzp_test_7WLZV38KtAYdwk", 
        "amount": "50000", // 500.00 INR in paise
        "currency": "INR",
        "name": "My Shop",
        "description": "Test Transaction",
        "image": "https://example.com/logo.png",
        "handler": function (response){
            alert("Payment successful! Payment ID: " + response.razorpay_payment_id);
            window.location.href = "/thank-you"; 
        },
        "prefill": {
            "name": "Test User",
            "email": "test@example.com",
            "contact": "9999999999"
        },
        "theme": {
            "color": "#3399cc"
        }
    };

    var rzp1 = new Razorpay(options);
    rzp1.open();
</script>

</body>
</html>
