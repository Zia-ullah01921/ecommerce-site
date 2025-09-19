<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; background-color:#f4f4f4; padding:20px;">

    <table width="100%" cellspacing="0" cellpadding="0" style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        <tr>
            <td style="background:#4CAF50; padding:20px; text-align:center; border-radius:8px 8px 0 0;">
                <h1 style="color:#fff; margin:0;">ShopNest 🛒</h1>
            </td>
        </tr>

        <tr>
            <td style="padding:20px;">
                <h2 style="color:#333;">Thank you, {{ $order->customer_name }} 🎉</h2>
                <p style="color:#555; font-size:14px;">Your order has been successfully placed. Below are your order details:</p>

                <table width="100%" cellpadding="5" cellspacing="0" style="margin-top:15px; border-collapse: collapse;">
                    <tr>
                        <td style="border-bottom:1px solid #ddd;"><b>Order ID:</b></td>
                        <td style="border-bottom:1px solid #ddd;">{{ $order->id }}</td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #ddd;"><b>Product:</b></td>
                        <td style="border-bottom:1px solid #ddd;">{{ $order->product_name ?? 'Product Name' }}</td>
                    </tr>
                   
                    <tr>
                        <td style="border-bottom:1px solid #ddd;"><b>Delivery Address:</b></td>
                        <td style="border-bottom:1px solid #ddd;">{{ $order->customer_address }}</td>
                    </tr>
                </table>


                <p style="margin-top:20px; font-size:14px; color:#555;">
                    🚚 We will deliver your product soon.  
                </p>
                <p style="font-size:14px; color:#555;">
                    If you have any questions, feel free to contact us.
                </p>

                <p style="margin-top:30px; font-size:14px; color:#333;">
                    Regards,<br>
                    <b>ShopNest Team</b>
                </p>
            </td>
        </tr>

        <tr>
            <td style="background:#f4f4f4; text-align:center; padding:10px; font-size:12px; color:#888; border-radius:0 0 8px 8px;">
                © {{ date('Y') }} ShopNest. All rights reserved.
            </td>
        </tr>
    </table>

</body>
</html>
