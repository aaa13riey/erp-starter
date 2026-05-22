<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

    <h1>Data Transaksi</h1>

    @foreach ($transactions as $transaction)
        <div>
            <p>Invoice: {{ $transaction['invoice'] }}</p>
            <p>Customer: {{ $transaction['customer'] }}</p>
            <p>Total: Rp {{ $transaction['total'] }}</p>
        </div>
    @endforeach

</body>
</html>