<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
        <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-reports-pdf-blade-.css') }}">
</head>
<body>
<h2>Trust Welfare Cooperative Society</h2>
<h4>Monthly Report — {{ \Carbon\Carbon::create($year, $month)->format('F Y') }}</h4>
<hr>

<table>
    <thead>
    <tr>
        <th>বিবরণ</th>
        <th>পরিমাণ (টাকা)</th>
        <th>সংখ্যা</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td>মোট জমা (Deposit)</td>
        <td>৳ {{ number_format($deposits, 2) }}</td>
        <td>{{ $depositCount }}</td>
    </tr>
    <tr>
        <td>মোট উত্তোলন (Withdrawal)</td>
        <td>৳ {{ number_format($withdrawals, 2) }}</td>
        <td>{{ $withdrawCount }}</td>
    </tr>
    <tr>
        <td>নতুন ঋণ বিতরণ</td>
        <td>৳ {{ number_format($newLoans, 2) }}</td>
        <td>{{ $newLoanCount }}</td>
    </tr>
    <tr>
        <td>কিস্তি আদায়</td>
        <td>৳ {{ number_format($installments, 2) }}</td>
        <td>{{ $installmentCount }}</td>
    </tr>
    <tr>
        <td>নতুন সদস্য</td>
        <td>—</td>
        <td>{{ $newMembers }}</td>
    </tr>
    </tbody>
</table>

@if(isset($newMembersList) && $newMembersList->count())
    <br>
    <h4>নতুন সদস্য তালিকা</h4>
    <table>
        <thead>
        <tr><th>#</th><th>আইডি</th><th>নাম</th><th>যোগদানের তারিখ</th></tr>
        </thead>
        <tbody>
        @foreach($newMembersList as $i => $m)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $m->member_id }}</td>
                <td>{{ $m->name }}</td>
                <td>{{ \Carbon\Carbon::parse($m->joining_date)->format('d/m/Y') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

@if(isset($transactions) && $transactions->count())
    <br>
    <h4>লেনদেন তালিকা</h4>
    <table>
        <thead>
        <tr><th>#</th><th>তারিখ</th><th>সদস্য</th><th>ধরন</th><th>পরিমাণ</th></tr>
        </thead>
        <tbody>
        @foreach($transactions as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($t->transaction_date)->format('d/m/Y') }}</td>
                <td>{{ $t->member->name ?? '—' }}</td>
                <td>{{ $t->type }}</td>
                <td>৳ {{ number_format($t->amount, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

<div class="footer">
    রিপোর্ট তৈরির তারিখ: {{ now()->format('d/m/Y H:i') }}
</div>
</body>
</html>
