<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>مهامي</title>
<style>body{font-family:sans-serif;max-width:480px;margin:2rem auto;padding:0 1rem}li{display:flex;gap:.5rem;margin:.4rem 0}.done{text-decoration:line-through;color:#888}</style></head>
<body>
<h1>مهامي</h1>
<form method="post" action="/tasks">@csrf
<input name="title" required maxlength="120" placeholder="مهمة جديدة"> <button>إضافة</button></form>
@error('title')<p style="color:red">{{ $message }}</p>@enderror
<ul>
@foreach ($tasks as $t)
<li><form method="post" action="/tasks/{{ $t->id }}/toggle">@csrf<button>{{ $t->done ? '↩' : '✓' }}</button></form>
<span class="{{ $t->done ? 'done' : '' }}">{{ $t->title }}</span></li>
@endforeach
</ul>
</body></html>
