<!-- Layout Utama -->
<!DOCTYPE html>
<html>
<head>
<title>Aplikasi Tugas</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
<style>
body {
background: #f5f7fa;
}
.card {
border-radius: 12px;
box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
.btn-custom-primary {
background: #4c6ef5;
color: #fff;
border-radius: 6px;
padding: 8px 18px;
}
.btn-custom-primary:hover {
background: #3b5bdb;
color: #fff;
}
.btn-custom-secondary {
background: #adb5bd;
color: #fff;
border-radius: 6px;
}
.task-finished {
text-decoration: line-through;
color: #6c757d;
}
</style>
</head>
<body class="py-4">
@yield('content')
</body>
</html>