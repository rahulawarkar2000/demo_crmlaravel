<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Demo CRM | Intelligent Contact Management</title>
        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>

        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .bg-mesh {
                background-color: #ffffff;
                background-image: radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.15) 0px, transparent 50%),
                                  radial-gradient(at 100% 0%, rgba(147, 51, 234, 0.15) 0px, transparent 50%),
                                  radial-gradient(at 100% 100%, rgba(236, 72, 153, 0.15) 0px, transparent 50%),
                                  radial-gradient(at 0% 100%, rgba(59, 130, 246, 0.15) 0px, transparent 50%);
            }
            .glass {
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
            @keyframes float {
                0% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
                100% { transform: translateY(0px); }
            }
            .animate-float { animation: float 6s ease-in-out infinite; }
            .gradient-text {
                background: linear-gradient(135deg, #4F46E5 0%, #9333EA 50%, #EC4899 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
        </style>
    </head>
    <body class="antialiased bg-mesh min-h-screen">
        <nav class="fixed top-0 w-full z-50 px-6 py-4">
            <div class="max-w-7xl mx-auto flex justify-between items-center glass rounded-2xl px-6 py-3 shadow-lg shadow-indigo-500/5">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/50">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-gray-900">Demo<span class="text-indigo-600">CRM</span></span>
                </div>

                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:scale-105 transition-all">Get Started</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <main class="relative pt-32 pb-20 px-6">
            <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-600 text-sm font-bold">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                        </span>
                        New: Dynamic Custom Fields Enabled
                    </div>

                    <h1 class="text-6xl lg:text-7xl font-black text-gray-900 leading-[1.1] tracking-tight">
                        Manage your <br>
                        <span class="gradient-text">Relationships</span> <br>
                        Smarter.
                    </h1>

                    <p class="text-lg text-gray-500 font-medium max-w-lg leading-relaxed">
                        A powerful Mini CRM built for Laravel 10. Seamlessly manage contacts, dynamic fields, and intelligent AJAX-based merging.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-4">
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-gray-900 text-white rounded-2xl font-bold shadow-2xl hover:bg-gray-800 hover:-translate-y-1 transition-all">
                            Start Building Free
                        </a>
                        <div class="flex items-center gap-3 px-6 py-4">
                            <div class="flex -space-x-3">
                                <img src="https://i.pravatar.cc/100?u=1" class="w-10 h-10 rounded-full border-2 border-white shadow-md">
                                <img src="https://i.pravatar.cc/100?u=2" class="w-10 h-10 rounded-full border-2 border-white shadow-md">
                                <img src="https://i.pravatar.cc/100?u=3" class="w-10 h-10 rounded-full border-2 border-white shadow-md">
                            </div>
                            <span class="text-sm font-bold text-gray-500 underline decoration-indigo-300">Join 1,000+ Teams</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6 pt-8 border-t border-gray-100">
                        <div>
                            <h4 class="font-bold text-gray-900">AJAX CRUD</h4>
                            <p class="text-sm text-gray-400">Zero page reloads, lightning fast updates.</p>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Contact Merging</h4>
                            <p class="text-sm text-gray-400">Smart rules to prevent data loss.</p>
                        </div>
                    </div>
                </div>

                <div class="relative hidden lg:block">
                    <div class="animate-float glass p-6 rounded-[2.5rem] shadow-2xl border-white relative z-10">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center text-white font-bold shadow-lg">JD</div>
                                <div>
                                    <h3 class="font-black text-gray-900">John Doe</h3>
                                    <p class="text-xs font-bold text-indigo-500 uppercase tracking-widest">Master Contact</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-[10px] font-black tracking-widest uppercase">Active</span>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full w-2/3 bg-indigo-600 rounded-full"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase">Email</p>
                                    <p class="text-sm font-bold text-gray-700">john@example.com</p>
                                </div>
                                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase">Phone</p>
                                    <p class="text-sm font-bold text-gray-700">+1 234 567 89</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="absolute -top-10 -right-10 w-64 h-64 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
                    <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
                </div>
            </div>
        </main>

        <footer class="py-10 text-center">
            <p class="text-sm font-bold text-gray-400">
                Built with Laravel v{{ Illuminate\Foundation\Application::VERSION }} & ❤️
            </p>
        </footer>
    </body>
</html>