<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Invoice extends Model
{
protected $primaryKey = 'invoice_id';
protected $fillable = 
[
'invoice_status',
'group_id',
'service_id',
'patient_id',
'doctor_id',
'section_id',
'price',
'discount',
'total',
'notes',
];
public function group()
{
return $this->belongsTo(Group::class);
}
public function service()
{
return $this->belongsTo(Service::class);
}
public function doctor()
{
return $this->belongsTo(Doctor::class);
}
public function patient()
{
return $this->belongsTo(Patient::class);
}
public function section()
{
return $this->belongsTo(Section::class);
}
}
