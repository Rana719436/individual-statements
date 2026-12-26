<!doctype html>
<html dir="rtl" lang="ar">
<head>
<meta charset="utf-8">
<title>تأكيد فاتورة</title>
<style>
body { font-family: Tahoma, Arial, sans-serif; background: #f5f7fb; margin: 0; padding: 24px; color: #1f2937; }
.card { max-width: 560px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
h1 { font-size: 20px; margin: 0 0 4px; color: #12395c; }
.sub { color: #6b7280; font-size: 13px; margin: 0 0 18px; }
table { width: 100%; border-collapse: collapse; font-size: 14px; }
td { padding: 10px 0; border-bottom: 1px solid #eef0f4; }
td.k { color: #6b7280; width: 42%; }
.total { font-size: 17px; font-weight: bold; color: #12395c; }
.actions { margin-top: 22px; display: flex; gap: 12px; align-items: center; }
.btn { background: #16a34a; color: #fff; border: 0; padding: 12px 22px; border-radius: 8px; font-size: 15px; cursor: pointer; font-family: inherit; }
.back { color: #6b7280; font-size: 14px; text-decoration: none; }
.done { background: #e7f6ec; color: #14532d; padding: 12px 14px; border-radius: 8px; font-size: 14px; }
</style>
</head>
<body>
<div class="card">
<h1>مراجعة الفاتورة #{{ $invoice->invoice_id }}</h1>
<p class="sub">راجعي البيانات، وبعدين اضغطي تأكيد عشان تتبعت الإيميلات</p>

<table>
<tr>
<td class="k">المريض</td>
<td>{{ $invoice->patient->name ?? '—' }}</td>
</tr>
<tr>
<td class="k">إيميل المريض</td>
<td>{{ $invoice->patient->email ?? '—' }}</td>
</tr>
<tr>
<td class="k">الدكتور</td>
<td>{{ $invoice->doctor->name ?? '—' }}</td>
</tr>
<tr>
<td class="k">القسم</td>
<td>{{ $invoice->section->name ?? '—' }}</td>
</tr>
<tr>
<td class="k">المجموعة</td>
<td>{{ $invoice->group->name ?? '—' }}</td>
</tr>
<tr>
<td class="k">الخدمة</td>
<td>{{ $invoice->service->name ?? '—' }}</td>
</tr>
<tr>
<td class="k">السعر</td>
<td>{{ number_format($invoice->price, 2) }} ج.م</td>
</tr>
<tr>
<td class="k">الخصم</td>
<td>{{ number_format($invoice->discount, 2) }} ج.م</td>
</tr>
<tr>
<td class="k">الإجمالي</td>
<td class="total">{{ number_format($invoice->total, 2) }} ج.م</td>
</tr>
@if ($invoice->notes)
<tr>
<td class="k">ملاحظات</td>
<td>{{ $invoice->notes }}</td>
</tr>
@endif
</table>

<div class="actions">
@if ($invoice->invoice_status === 'confirmed')
<div class="done">الفاتورة دي متأكدة والإيميلات اتبعتت</div>
@else
<form method="POST" action="{{ route('invoices.doConfirm', $invoice->invoice_id) }}">
@csrf
<button type="submit" class="btn">تأكيد الفاتورة وإرسال الإيميلات</button>
</form>
@endif
<a class="back" href="{{ route('invoices.index') }}">رجوع للجدول</a>
</div>
</div>
</body>
</html>