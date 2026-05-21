<!DOCTYPE html>
<html>

<head>
</head>

<body>
    <title>ERP Dashboard</title>
    <h1>ERP Starter Dashboard</h1>
    <h2>Daftar Produk</h2>
    <ul>
        @foreach ($products as $product)
            <li>
                {{ $product['name'] }} - Stock: {{ $product['stock'] }}
            </li>
        @endforeach
    </ul>

    <h2>Daftar Transaksi Terbaru</h2>
    <ul>
        @foreach($transactions as $transaction)
            <li>
                Invoice: {{ $transaction['invoice'] }} | 
                Customer: {{ $transaction['customer'] }} | 
                Total: Rp {{ number_format($transaction['total'], 0, ',', '.') }}
            </li>
        @endforeach
    </ul>

    <h2>Daftar Customers</h2>
    <ul>
        @foreach($customers as $customer)
            <li>
                id: {{ $customer['id'] }} | 
                Name: {{ $customer['name'] }} | 
                City: {{ $customer['city'] }}
            </li>
        @endforeach
    </ul>
</body>

</html>
