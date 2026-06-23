<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->id }} – Jenny Beauty & Jewelry</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            color: #2d2325;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 0.9rem;
            padding: 40px;
        }
        .invoice-header {
            border-bottom: 2px solid #f3e6e8;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .invoice-title {
            color: #ff7597;
            font-weight: 800;
        }
        .table th {
            background-color: #fff8f8;
            border-color: #f3e6e8;
        }
        .table td {
            border-color: #f3e6e8;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="javascript:window.close()" class="btn btn-outline-secondary btn-sm">&larr; Close Window</a>
        <button onclick="window.print()" class="btn btn-primary btn-sm">Print Invoice</button>
    </div>

    
    <div class="invoice-header d-flex justify-content-between align-items-start">
        <div>
            <h2 class="invoice-title">Jenny Beauty &amp; Jewelry</h2>
            <p class="text-muted small mb-0">123 Sadar Bazar, Karachi, Pakistan</p>
            <p class="text-muted small">support@jennybeauty.com | +1 (555) 123-4567</p>
        </div>
        <div class="text-end">
            <h4 class="fw-bold">INVOICE</h4>
            <p class="small mb-1">Invoice ID: <strong>#{{ $order->id }}</strong></p>
            <p class="small mb-1">Date: {{ $order->created_at->format('M d, Y') }}</p>
            <p class="small mb-0">Status: <span class="badge bg-secondary">{{ strtoupper($order->status) }}</span></p>
        </div>
    </div>

   
    <div class="row g-4 mb-5">
        <div class="col-6">
            <h6 class="fw-bold text-uppercase text-muted mb-2" style="font-size: 0.75rem;">Billed To:</h6>
            <p class="fw-bold mb-1">{{ $order->full_name }}</p>
            <p class="small mb-1">{{ $order->address }}</p>
            <p class="small mb-1">Email: {{ $order->email }}</p>
            <p class="small mb-0">Cell Phone: {{ $order->cell_phone }}</p>
        </div>
        <div class="col-6 text-end">
            <h6 class="fw-bold text-uppercase text-muted mb-2" style="font-size: 0.75rem;">Shipping Method:</h6>
            <p class="small mb-1">Standard Flat Delivery</p>
            <p class="small mb-1">Payment Method: Bank Transfer / Cash on Delivery</p>
            @if($order->category_remarks)
                <p class="small mb-0"><strong>Remarks:</strong> {{ $order->category_remarks }}</p>
            @endif
        </div>
    </div>

    
    <table class="table table-bordered align-middle">
        <thead>
            <tr class="small text-uppercase">
                <th scope="col">Product Description</th>
                <th scope="col" class="text-end" style="width: 120px;">Price</th>
                <th scope="col" class="text-center" style="width: 100px;">Quantity</th>
                <th scope="col" class="text-end" style="width: 150px;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td class="py-3">
                        <span class="fw-bold small">{{ $item->product->name ?? 'Unavailable Product' }}</span>
                        @if($item->product)
                            <span class="text-muted small d-block">Category: {{ $item->product->category->name }}</span>
                        @endif
                    </td>
                    <td class="text-end py-3 small">${{ number_format($item->price, 2) }}</td>
                    <td class="text-center py-3 small">{{ $item->quantity }}</td>
                    <td class="text-end py-3 fw-bold small">${{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
            
            
            <tr>
                <td colspan="2" class="border-0"></td>
                <td class="text-end fw-bold py-2.5 small">Subtotal:</td>
                <td class="text-end py-2.5 small">${{ number_format($order->total_amount - ($order->total_amount > 50 ? 0 : 5), 2) }}</td>
            </tr>
            <tr>
                <td colspan="2" class="border-0"></td>
                <td class="text-end fw-bold py-2.5 small">Shipping:</td>
                <td class="text-end py-2.5 small">{{ $order->total_amount > 50 ? 'Free' : '$5.00' }}</td>
            </tr>
            <tr>
                <td colspan="2" class="border-0"></td>
                <td class="text-end fw-bold py-2.5 bg-light small">Grand Total:</td>
                <td class="text-end py-2.5 fw-bold bg-light text-danger small">${{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

   
    <div class="text-center mt-5 pt-4 border-top" style="border-color: #f3e6e8 !important;">
        <p class="small text-muted mb-1">Thank you for shopping at Jenny Beauty &amp; Jewelry Store!</p>
        <p class="small text-muted" style="font-size: 0.75rem;">If you have any questions about this invoice, please contact support@jennybeauty.com</p>
    </div>

</body>
</html>
