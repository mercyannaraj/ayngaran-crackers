<!DOCTYPE html>
<html>
<head>
    <title>New Order</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">
    <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; max-width: 600px; margin: auto;">
        <h2 style="color: #0d9488;">New Order Received!</h2>
        <p>A new order has been placed on Ayngaran Crackers.</p>
        
        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Order ID:</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Customer Name:</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $order->customer_name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Email:</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $order->customer_email }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Phone:</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $order->customer_phone }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Address:</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $order->customer_address ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Total Amount:</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong style="color: #15803d;">₹{{ number_format($order->total_amount, 2) }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>UTR (Transaction ID):</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $order->utr_number ?? 'Not provided' }}</td>
            </tr>
        </table>

        <br>
        <p>Please check the admin panel for more details and to process this order.</p>
        <a href="{{ route('admin.orders.show', $order->id) }}" style="display: inline-block; padding: 10px 20px; background-color: #0d9488; color: #ffffff; text-decoration: none; border-radius: 5px;">View Order in Dashboard</a>
    </div>
</body>
</html>
