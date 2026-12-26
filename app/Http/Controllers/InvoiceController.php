<?php
namespace App\Http\Controllers;
use App\Mail\InvoiceDoctorMail;
use App\Mail\InvoicePatientMail;
use App\Models\Doctor;
use App\Models\Group;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Section;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class InvoiceController extends Controller
{
//جدول الفواتير
public function index()
{
// with )(بيجتب البيانات ةطبترملا يف سفن الاستعلام
$invoices = Invoice::with
([
'patient', 'doctor', 'service', 'section', 'group',
])->latest('invoice_id')->get();
return view('admin.invoices.index', compact('invoices'));
}
//فورم اضافة فاتورة
 public function create()
{
$doctors = Doctor::all();
$services = Service::all();
$patients = Patient::all();
$sections = Section::all();
$groups = Group::all();
return view('admin.invoices.create', compact(
'doctors', 'services', 'patients', 'sections', 'groups'
));
}
// حفظ الفاتورة
public function store(Request $request)
{
$data = $request->validate([
'patient_id' => 'required|exists:patients,id',
'doctor_id' => 'required|exists:doctors,id',
'service_id' => 'required|exists:services,id',
'section_id' => 'required|exists:sections,id',
'group_id' => 'required|exists:groups,id',
'discount' => 'nullable|numeric|min:0',
'notes' => 'nullable|string',
]);
// السعر بنجيبه من الخدمه وليس من الفورم
$service = Service::findOrFail($data['service_id']);
$discount = $data['discount'] ?? 0;
if ($discount > $service->price) {
return back()
->withErrors(['discount' => 'الخصم لا يمكن أن يكون أكبر من سعر الخدمة.'])
->withInput();
}
$invoice = Invoice::create([
'invoice_status' => 'pending',
'group_id' => $data['group_id'],
'service_id' => $data['service_id'],
'patient_id' => $data['patient_id'],
'doctor_id' => $data['doctor_id'],
'section_id' => $data['section_id'],
'price' => $service->price,
'discount' => $discount,
'total' => $service->price - $discount,
'notes' => $data['notes'] ?? null,
]);
return redirect()
->route('invoices.confirm', $invoice)
->with('success', 'تم إنشاء الفاتورة بنجاح. يرجى تأكيدها.');
}
// صفحة تاكيد
public function confirm(Invoice $invoice)
{
$invoice->load
([
'patient', 'doctor', 'service', 'section', 'group',
]);
return view('admin.invoices.confirm', compact('invoice'));
}
// تاكيد بنفسه+ ارسال الايميلين
public function doConfirm(Invoice $invoice)
{
if ($invoice->invoice_status === 'confirmed') {
return redirect()->route('invoices.index')
->with('info', 'الفاتورة تم تأكيدها مسبقًا.');
}
$invoice->update(['invoice_status' => 'confirmed']);
$invoice->load([
'patient', 'doctor', 'service', 'section', 'group',
]);
try {
Mail::to($invoice->doctor->email)
->send(new InvoiceDoctorMail($invoice));
Mail::to($invoice->patient->email)
->send(new InvoicePatientMail($invoice));
return redirect()->route('invoices.index')
->with('success', 'تم تأكيد الفاتورة وإرسال الإيميلات بنجاح.');
} catch (\Throwable $e) {
    \Log::error('MAIL ERROR: ' . $e->getMessage());
return redirect()->route('invoices.index')
->with('error', 'حدث خطأ أثناء إرسال الإيميلات.');
}
}
public function pending()
{
$invoices = Invoice::with([
'patient', 'doctor', 'service', 'section', 'group',
])
->where('invoice_status', '!=', 'confirmed')
->orWhereNull('invoice_status')
->latest('invoice_id')
->get();

return view('admin.invoices.pending', compact('invoices'));
}
public function edit(Invoice $invoice)
{
$doctors = Doctor::all();
$services = Service::all();
$patients = Patient::all();
$sections = Section::all();
$groups = Group::all();

return view('admin.invoices.edit', compact(
'invoice', 'doctors', 'services', 'patients', 'sections', 'groups'
));
}

// حفظ التعديل
public function update(Request $request, Invoice $invoice)
{
if ($invoice->invoice_status === 'confirmed') {
return redirect()->route('invoices.index')
->with('error', 'الفاتورة متأكدة — مش ينفع تتعدل.');
}

$data = $request->validate([
'patient_id' => 'required|exists:patients,id',
'doctor_id' => 'required|exists:doctors,id',
'service_id' => 'required|exists:services,id',
'section_id' => 'required|exists:sections,id',
'group_id' => 'required|exists:groups,id',
'discount' => 'nullable|numeric|min:0',
'notes' => 'nullable|string',
]);

$service = Service::findOrFail($data['service_id']);
$discount = $data['discount'] ?? 0;

if ($discount > $service->price) {
return back()
->withErrors(['discount' => 'الخصم لا يمكن أن يكون أكبر من سعر الخدمة.'])
->withInput();
}

$invoice->update([
'group_id' => $data['group_id'],
'service_id' => $data['service_id'],
'patient_id' => $data['patient_id'],
'doctor_id' => $data['doctor_id'],
'section_id' => $data['section_id'],
'price' => $service->price,
'discount' => $discount,
'total' => $service->price - $discount,
'notes' => $data['notes'] ?? null,
]);

return redirect()->route('invoices.index')
->with('success', 'تم تعديل الفاتورة.');
}

// حذف فاتورة
public function destroy(Invoice $invoice)
{
if ($invoice->invoice_status === 'confirmed') {
return redirect()->route('invoices.index')
->with('error', 'الفاتورة متأكدة — مش ينفع تتحذف.');
}

$invoice->delete();

return redirect()->route('invoices.index')
->with('success', 'تم حذف الفاتورة.');
}
}