<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }

        .header {
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .invoice-details {
            margin-bottom: 30px;
        }

        .invoice-details table {
            width: 100%;
        }

        .invoice-details td {
            padding: 5px 0;
        }

        .client-info,
        .freelancer-info {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .items-table th {
            background-color: #f0f0f0;
            padding: 10px;
            text-align: left;
            border-bottom: 2px solid #000;
        }

        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .totals {
            margin-top: 20px;
            text-align: right;
        }

        .totals table {
            margin-left: auto;
            width: 300px;
        }

        .totals td {
            padding: 5px 10px;
        }

        .totals .grand-total {
            font-weight: bold;
            font-size: 16px;
            border-top: 2px solid #000;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>INVOICE</h1>
        <p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
        <p><strong>Issue Date:</strong> {{ $invoice->issued_date->format('F d, Y') }}</p>
        <p><strong>Due Date:</strong> {{ $invoice->due_date->format('F d, Y') }}</p>
    </div>

    <div class="invoice-details">
        <div class="freelancer-info">
            <h3>From:</h3>
            <p>
                <strong>{{ $invoice->user->name }}</strong><br>
                {{ $invoice->user->email }}
            </p>
        </div>

        <div class="client-info">
            <h3>To:</h3>
            <p>
                <strong>{{ $invoice->project->client->name }}</strong><br>
                @if($invoice->project->client->email)
                    {{ $invoice->project->client->email }}<br>
                @endif
                @if($invoice->project->client->phone)
                    {{ $invoice->project->client->phone }}<br>
                @endif
                @if($invoice->project->client->address)
                    {{ $invoice->project->client->address }}
                @endif
            </p>
        </div>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Project</th>
                <th>Hours</th>
                <th>Rate</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $invoice->project->title }}</td>
                <td>{{ number_format($invoice->total_hours, 2) }}</td>
                <td>${{ number_format($invoice->hourly_rate, 2) }}</td>
                <td>${{ number_format($invoice->amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="totals">
        <table>
            <tr>
                <td>Subtotal:</td>
                <td>${{ number_format($invoice->amount, 2) }}</td>
            </tr>
            @if($invoice->vat_amount > 0)
                <tr>
                    <td>VAT ({{ $invoice->user->vat_rate }}%):</td>
                    <td>${{ number_format($invoice->vat_amount, 2) }}</td>
                </tr>
            @endif
            <tr class="grand-total">
                <td>Total:</td>
                <td>${{ number_format($invoice->amount + $invoice->vat_amount, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Thank you for your business!</p>
        <p>Status: <strong>{{ strtoupper($invoice->status) }}</strong></p>
    </div>
</body>

</html>