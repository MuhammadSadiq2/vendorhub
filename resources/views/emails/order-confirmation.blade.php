<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
</head>
<body>
    <h1>Your order has been recieved!</h1>
    <p>Order ID: {{ $order->id }}</p>
    <p>Order Date: {{ $order->created_at->format('Y-m-d H:i:s') }}</p>
    <p>Order Total: {{ $order->total }}</p>
</body>
</html>