<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الخدمات</title>
</head>
<body>
<h1>الخدمات</h1>
<table border="1" cellpadding="8">
<tr><th>الاسم</th><th>السعر</th></tr>
@foreach ($services as $service)
<tr>
<td>{{ $service->name }}</td>
<td>{{ $service->price }}</td>
</tr>
@endforeach
</table>
</body>
</html>