<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>فواتير للمراجعة</title>
<style>
body { font-family: Tahoma, Arial, sans-serif; background: #f5f7fb; margin: 0; padding: 24px; color: #1f2937; }
.wrap { max-width: 1100px; margin: 0 auto; }
.head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
h1 { font-size: 22px; margin: 0; color: #12395c; }
.btn { background: #12395c; color: #fff; text-decoration: none; padding: 10px 16px; border-radius: 8px; font-size: 14px; }
table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.08); font-size: 14px; }
th { background: #eef2f8; color: #12395c; text-align: right; padding: 12px 10px; white-space: nowrap; }
td { padding: 11px 10px; border-top: 1px solid #eef0f4; }
tr:hover td { background: #fafbfd; }
.empty { text-align: center; color: #6b7280; padding: 28px; }
a.link { color: #12395c; }
</style>
</head>
<body>
<div class="wrap">
<div class="head">
<h1>فواتير للمراجعة</h1>
<a class="btn" href="{{ route('invoices.index') }}">كل الفواتير</a>
</div>

<table>
<thead>
<tr>
<th>#</th>
<th>المريض</th>
<th>الدكتور</th>
<th>الخدمة</th>
<th>الإجمالي</th>
<th>التاريخ</th>
<th></th>
</tr>
</thead>
<tbody>
@forelse ($invoices as $invoice)
<tr>
<td>{{ $invoice->invoice_id }}</td>
<td>{{ $invoice->patient->name ?? '—' }}</td>
<td>{{ $invoice->doctor->name ?? '—' }}</td>
<td>{{ $invoice->service->name ?? '—' }}</td>
<td>{{ number_format($invoice->total, 2) }} ج.م</td>
<td>{{ $invoice->created_at->format('Y-m-d') }}</td>
<td><a class="link" href="{{ route('invoices.confirm', $invoice->invoice_id) }}">مراجعة</a></td>
</tr>
@empty
<tr>
<td colspan="7" class="empty">مفيش فواتير محتاجة مراجعة</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</body>
</html>