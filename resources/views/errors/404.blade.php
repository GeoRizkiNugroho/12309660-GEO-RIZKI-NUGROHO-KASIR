<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white min-h-screen flex flex-col items-center justify-center p-4">

    <h1 class="text-2xl md:text-[28px] font-medium text-[#111827] mb-6 tracking-wide">
        You can't access this page.
    </h1>

    <a href="{{ auth()->check() ? url('dashboard/index') : url('/') }}" 
       class="bg-[#800080] hover:bg-purple-700 text-white px-8 py-2.5 rounded-lg text-base font-medium transition-colors">
        Back
    </a>

</body>
</html>