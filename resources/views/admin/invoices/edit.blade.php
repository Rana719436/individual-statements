<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تعديل فاتورة</title>
<style>
body { font-family: Tahoma, Arial, sans-serif; background: #f5f7fb; margin: 0; padding: 24px; color: #1f2937; }
.wrap { max-width: 560px; margin: 0 auto; }
.card { background: #fff; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,.08); padding: 24px; }
h1 { font-size: 22px; margin: 0 0 18px; color: #12395c; }
.errors { background: #fdecec; border: 1px solid #f5b5b5; color: #b91c1c; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; }
.errors ul { margin: 0; padding-right: 18px; }
label { display: block; font-size: 14px; color: #374151; margin-bottom: 6px; }
select, input, textarea { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; font-family: inherit; margin-bottom: 16px; background: #fff; }
textarea { min-height: 70px; resize: vertical; }
.btn { background: #12395c; color: #fff; border: none; padding: 10px 16px; border-radius: 8px; font-size: 14px; cursor: pointer; font-family: inherit; }
.back { display: inline-block; color: #6b7280; font-size: 14px; text-decoration: none; margin-bottom: 14px; }
</style>
</head>
<body>
    <div class="wrap">
        <a class="back" href="{{ route('invoices.index') }}">← رجوع للفواتير</a>

        <div class="card">
            <h1>تعديل الفاتورة #{{ $invoice->invoice_id }}</h1>

            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('invoices.update', $invoice->invoice_id) }}" method="POST">
                @csrf
                @method('PUT')

                <label>المريض</label>
                <select name="patient_id">
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}" @selected($invoice->patient_id == $patient->id)>{{ $patient->name }}</option>
                    @endforeach
                </select>

                <label>الدكتور</label>
                <select name="doctor_id">
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" @selected($invoice->doctor_id == $doctor->id)>{{ $doctor->name }}</option>
                    @endforeach
                </select>

                <label>الخدمة</label>
                <select name="service_id">
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected($invoice->service_id == $service->id)>{{ $service->name }} - {{ $service->price }}</option>
                    @endforeach
                </select>

                <label>القسم</label>
                <select name="section_id">
                    @foreach ($sections as $section)
                        <option value="{{ $section->id }}" @selected($invoice->section_id == $section->id)>{{ $section->name }}</option>
                    @endforeach
                </select>

                <label>المجموعة</label>
                <select name="group_id">
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" @selected($invoice->group_id == $group->id)>{{ $group->name }}</option>
                    @endforeach
                </select>

                <label>الخصم</label>
                <input type="number" name="discount" value="{{ $invoice->discount }}" min="0">

                <label>ملاحظات</label>
                <textarea name="notes">{{ $invoice->notes }}</textarea>

                <button type="submit" class="btn">حفظ التعديل</button>
            </form>
        </div>
    </div>
</body>
</html>