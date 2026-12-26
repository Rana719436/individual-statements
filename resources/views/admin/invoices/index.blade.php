<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>الفواتير</title>
<style>
body { font-family: Tahoma, Arial, sans-serif; background: #f5f7fb; margin: 0; padding: 24px; color: #1f2937; }
.wrap { max-width: 1100px; margin: 0 auto; }
.head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
h1 { font-size: 22px; margin: 0; color: #12395c; }
.btn { background: #12395c; color: #fff; text-decoration: none; padding: 10px 16px; border-radius: 8px; font-size: 14px; }
.note { background: #e7f6ec; border: 1px solid #b7e0c4; color: #14532d; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; }
.err { background: #fdecec; border: 1px solid #f5b5b5; color: #b91c1c; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; }
table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.08); font-size: 14px; }
th { background: #eef2f8; color: #12395c; text-align: right; padding: 12px 10px; font-weight: bold; white-space: nowrap; }
td { padding: 11px 10px; border-top: 1px solid #eef0f4; }
.ok { background: #e7f6ec; color: #14532d; padding: 3px 9px; border-radius: 20px; font-size: 12px; }
.wait { background: #fff4e5; color: #92400e; padding: 3px 9px; border-radius: 20px; font-size: 12px; }
.empty { text-align: center; color: #6b7280; padding: 28px; }
a.link { color: #12395c; }
</style>
</head>
<body>
<div class="wrap">
<div class="head">
<h1>الفواتير والكشوف</h1>
<div style="display:flex; gap:8px;">
<a class="btn" href="{{ route('invoices.create') }}">+ إضافة فاتورة</a>
<a class="btn" href="{{ route('invoices.pending') }}">فواتير للمراجعة</a>
</div>
</div>

@if (session('success'))
<div class="note">{{ session('success') }}</div>
@endif

@if (session('info'))
<div class="note">{{ session('info') }}</div>
@endif

@if (session('error'))
<div class="err">{{ session('error') }}</div>
@endif
<table>
<thead>
<tr>
<th>#</th>
<th>المريض</th>
<th>الدكتور</th>
<th>الخدمة</th>
<th>القسم</th>
<th>الإجمالي</th>
<th>الحالة</th>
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
<td>{{ $invoice->section->name ?? '—' }}</td>
<td>{{ number_format($invoice->total, 2) }} ج.م</td>
<td>
@if ($invoice->invoice_status === 'confirmed')
<span class="ok">متأكدة</span>
@else
<span class="wait">في الانتظار</span>
@endif
</td>
<td>{{ $invoice->created_at->format('Y-m-d') }}</td>
<td style="white-space:nowrap;">
<a class="link" href="{{ route('invoices.confirm', $invoice->invoice_id) }}">مراجعة</a>
<a class="link" href="{{ route('invoices.edit', $invoice->invoice_id) }}" style="margin-right:10px;">تعديل</a>
<form action="{{ route('invoices.destroy', $invoice->invoice_id) }}" method="POST" style="display:inline;" onsubmit="return confirm('متأكدة إنك عايزة تحذفي الفاتورة؟');">
@csrf
@method('DELETE')
<button type="submit" style="background:none;border:none;color:#b91c1c;cursor:pointer;font-family:inherit;font-size:14px;margin-right:10px;">حذف</button>
</form>
</td>
</tr>
@empty
<tr>
<td colspan="9" class="empty">مفيش فواتير لسه</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</body>
</html>