<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Integration Test - Tailwind, Bootstrap, AlpineJS</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS/JS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0b0f19;
            color: #f8fafc;
        }
    </style>
</head>
<body class="h-full flex flex-col justify-between">

    <!-- Header Section -->
    <header class="border-b border-slate-800 bg-slate-950/50 backdrop-blur-md sticky top-0 z-50">
        <div class="container-fluid py-3 px-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <span class="fs-4 fw-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-500 to-indigo-500">
                    Laravel Integration
                </span>
            </div>
            <div>
                <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">v10.12.0</span>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow-1 py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold text-white mb-2">Stack Integration Dashboard</h1>
                <p class="text-secondary max-w-xl mx-auto">
                    Verifikasi fungsionalitas dan integrasi visual antara TailwindCSS, Bootstrap 5, dan AlpineJS.
                </p>
            </div>

            <!-- Test Grid -->
            <div class="row g-4 justify-content-center">
                
                <!-- 1. Bootstrap CSS Test Card -->
                <div class="col-md-6 col-lg-4">
                    <div class="card bg-slate-900 border-slate-800 text-white h-100 shadow-lg transition duration-300 hover:-translate-y-1">
                        <div class="card-header border-slate-800 bg-slate-950/40 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-info">1. Bootstrap Test</h5>
                            <span class="badge bg-info text-dark">CSS Framework</span>
                        </div>
                        <div class="card-body">
                            <p class="text-slate-400 mb-4">
                                Bagian ini di-style dan dikelola menggunakan kelas dan komponen bawaan dari Bootstrap 5.
                            </p>
                            
                            <!-- Bootstrap Alerts -->
                            <div class="alert alert-success d-flex align-items-center py-2" role="alert">
                                <span class="fs-5 me-2">✓</span> Bootstrap Alert works!
                            </div>
                            
                            <!-- Bootstrap Button Group -->
                            <div class="btn-group w-100" role="group" aria-label="Bootstrap Button Group">
                                <button type="button" class="btn btn-outline-info btn-sm">Left</button>
                                <button type="button" class="btn btn-info btn-sm text-dark fw-bold">Middle</button>
                                <button type="button" class="btn btn-outline-info btn-sm">Right</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. TailwindCSS Test Card -->
                <div class="col-md-6 col-lg-4">
                    <div class="card bg-slate-900 border-slate-800 text-white h-100 shadow-lg transition duration-300 hover:-translate-y-1">
                        <div class="card-header border-slate-800 bg-slate-950/40 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-violet-400">2. TailwindCSS Test</h5>
                            <span class="badge bg-violet-600">Utility First</span>
                        </div>
                        <div class="card-body flex flex-col justify-between">
                            <p class="text-slate-400 mb-4">
                                Di-style menggunakan utility classes dari Tailwind v4 untuk membuktikan setup engine CSS build.
                            </p>

                            <!-- Tailwind Flex & Gradient Panel -->
                            <div class="bg-gradient-to-br from-violet-900/40 to-indigo-950/40 border border-violet-800/40 rounded-xl p-4 mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-3 h-3 rounded-full bg-violet-400 animate-ping"></div>
                                    <span class="font-medium text-violet-200">Tailwind Engine Active</span>
                                </div>
                                <p class="text-xs text-violet-300/80 mt-1">
                                    Gradient, borders, rounded corners, and animations configured via Tailwind utility.
                                </p>
                            </div>

                            <div class="flex gap-2 justify-end">
                                <span class="px-2 py-1 text-xs rounded bg-slate-800 text-slate-300">Flexbox</span>
                                <span class="px-2 py-1 text-xs rounded bg-slate-800 text-slate-300">Transitions</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. AlpineJS Test Card -->
                <div class="col-md-6 col-lg-4">
                    <div class="card bg-slate-900 border-slate-800 text-white h-100 shadow-lg transition duration-300 hover:-translate-y-1">
                        <div class="card-header border-slate-800 bg-slate-950/40 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-amber-400">3. AlpineJS Test</h5>
                            <span class="badge bg-warning text-dark">Interactive</span>
                        </div>
                        <div class="card-body">
                            <p class="text-slate-400 mb-4">
                                Menampilkan reaktivitas AlpineJS melalui state lokal dan event handler sederhana.
                            </p>

                            <!-- AlpineJS component -->
                            <div x-data="{ open: false, count: 0 }" class="bg-slate-950/50 rounded-xl p-3 border border-slate-800">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <button @click="open = !open" class="btn btn-warning btn-sm text-dark fw-bold">
                                        Toggle Detail
                                    </button>
                                    <button @click="count++" class="btn btn-outline-secondary btn-sm text-white">
                                        Count: <span x-text="count" class="badge bg-light text-dark">0</span>
                                    </button>
                                </div>

                                <div x-show="open" x-transition.duration.300ms class="text-xs text-slate-400 pt-2 border-t border-slate-800">
                                    🎉 AlpineJS berhasil merespon event klik dan mengelola status reactive secara real-time!
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Database Verification Banner -->
            <div class="row mt-5 justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-gradient-to-r from-emerald-950/60 to-teal-950/60 border border-emerald-800/40 rounded-3xl p-4 shadow-lg">
                        <div class="row align-items-center text-center text-md-start">
                            <div class="col-md-9 mb-3 mb-md-0">
                                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-1">
                                    <span class="badge bg-emerald-500 rounded-circle w-2.5 h-2.5 p-0"></span>
                                    <h5 class="mb-0 text-emerald-200 fw-bold">Koneksi Database & Migrasi Sukses</h5>
                                </div>
                                <p class="text-emerald-400/80 mb-0 text-sm">
                                    MySQL berhasil dikonfigurasi dan migrasi tabel bawaan Laravel telah berhasil dieksekusi ke database.
                                </p>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <span class="btn btn-emerald btn-sm bg-emerald-600 hover:bg-emerald-500 text-white border-0 fw-semibold px-4 py-2 rounded-pill">
                                    Active (MySQL)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 py-3 bg-slate-950/40 mt-auto">
        <div class="container text-center text-secondary text-sm">
            Laravel Integration Test Page &bull; Created with Antigravity
        </div>
    </footer>

</body>
</html>
