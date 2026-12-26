<!doctype html>
<html dir="rtl" lang="ar">
<head>
<meta charset="utf-8">
<title>فاتورة جديدة</title>
</head>
<body style="margin:0;padding:24px;background:#f6f7fb;font-family:Tahoma,Arial,sans-serif;color:#1f2937">

<div style="max-width:560px;margin:0 auto;background:#ffffff;border:1px solid #e5e7eb;border-radius:10px;padding:24px">

<h2 style="margin:0 0 6px;color:#12395c;font-size:20px">فاتورة كشف جديدة</h2>

<p style="margin:0 0 18px;color:#4b5563">
دكتور {{ $invoice->doctor->name }}، فيه فاتورة جديدة باسمك.
</p>

<table style="width:100%;border-collapse:collapse;font-size:14px">
<tr>
<td style="padding:7px 0;color:#6b7280">رقم الفاتورة</td>
<td style="padding:7px 0;text-align:left">{{ $invoice->invoice_id }}</td>
</tr>
<tr>
<td style="padding:7px 0;color:#6b7280">المريض</td>
<td style="padding:7px 0;text-align:left">{{ $invoice->patient->name }}</td>
</tr>
<tr>
<td style="padding:7px 0;color:#6b7280">الخدمة</td>
<td style="padding:7px 0;text-align:left">{{ $invoice->service->name }}</td>
</tr>
<tr>
<td style="padding:7px 0;color:#6b7280">القسم</td>
<td style="padding:7px 0;text-align:left">{{ $invoice->section->name }}</td>
</tr>
<tr>
<td style="padding:7px 0;color:#6b7280">السعر</td>
<td style="padding:7px 0;text-align:left">{{ number_format($invoice->price, 2) }} ج.م</td>
</tr>
<tr>
<td style="padding:7px 0;color:#6b7280">الخصم</td>
<td style="padding:7px 0;text-align:left">{{ number_format($invoice->discount, 2) }} ج.م</td>
</tr>
<tr>
<td style="padding:10px 0;border-top:1px solid #e5e7eb;font-weight:bold">الإجمالي</td>
<td style="padding:10px 0;border-top:1px solid #e5e7eb;text-align:left;font-weight:bold">{{ number_format($invoice->total, 2) }} ج.م</td>
</tr>
</table>

@if ($invoice->notes)
<p style="margin:16px 0 0;padding:10px;background:#f9fafb;border-radius:6px;font-size:13px;color:#4b5563">
ملاحظات: {{ $invoice->notes }}
</p>
@endif

<p style="margin:20px 0 0;font-size:12px;color:#9ca3af">
الرسالة دي اتبعتت تلقائي من نظام العيادات.
</p>

</div>
</body>
</html>