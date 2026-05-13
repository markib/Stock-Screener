<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Stock Screener - Smart Investment Analysis</title>
        @fonts
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white min-h-screen">
        <!-- Header -->
        <header class="border-b border-slate-700/50">
            <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold">Stock Screener</span>
                </div>
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded-lg font-medium transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-slate-300 hover:text-white transition">
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded-lg font-medium transition">
                            Register
                        </a>
                    @endauth
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <main class="max-w-7xl mx-auto px-6 py-16">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h1 class="text-5xl font-bold mb-6 bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                    Find Winning Stocks with AI-Powered Analysis
                </h1>
                <p class="text-xl text-slate-400 mb-8">
                    Screen thousands of stocks using custom criteria, analyze patterns with AI, and make data-driven investment decisions.
                </p>
                <div class="flex items-center justify-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 rounded-xl font-semibold text-lg transition">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 rounded-xl font-semibold text-lg transition">
                            Get Started Free
                        </a>
                        <a href="{{ route('login') }}" class="px-8 py-3 border border-slate-600 hover:border-slate-500 rounded-xl font-semibold text-lg transition">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Features Grid -->
            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <div class="bg-slate-800/50 backdrop-blur border border-slate-700/50 rounded-2xl p-6">
                    <div class="w-12 h-12 bg-indigo-500/20 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Advanced Screening</h3>
                    <p class="text-slate-400">Filter by P/E ratio, market cap, dividend yield, and 50+ other financial metrics.</p>
                </div>

                <div class="bg-slate-800/50 backdrop-blur border border-slate-700/50 rounded-2xl p-6">
                    <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">AI-Powered Analysis</h3>
                    <p class="text-slate-400">Get intelligent insights and recommendations powered by Claude AI.</p>
                </div>

                <div class="bg-slate-800/50 backdrop-blur border border-slate-700/50 rounded-2xl p-6">
                    <div class="w-12 h-12 bg-emerald-500/20 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Real-Time Data</h3>
                    <p class="text-slate-400">Fresh stock prices and historical data from Yahoo Finance.</p>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="bg-slate-800/30 border border-slate-700/50 rounded-2xl p-8">
                <div class="grid md:grid-cols-4 gap-8 text-center">
                    <div>
                        <div class="text-4xl font-bold text-indigo-400 mb-2">50+</div>
                        <div class="text-slate-400">Financial Metrics</div>
                    </div>
                    <div>
                        <div class="text-4xl font-bold text-purple-400 mb-2">Real-time</div>
                        <div class="text-slate-400">Stock Data</div>
                    </div>
                    <div>
                        <div class="text-4xl font-bold text-emerald-400 mb-2">AI</div>
                        <div class="text-slate-400">Analysis Engine</div>
                    </div>
                    <div>
                        <div class="text-4xl font-bold text-amber-400 mb-2">Free</div>
                        <div class="text-slate-400">To Get Started</div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="text-center mt-16">
                <h2 class="text-3xl font-bold mb-4">Ready to find your next investment?</h2>
                <p class="text-slate-400 mb-8">Join thousands of investors using AI-powered stock screening.</p>
                @guest
                    <a href="{{ route('register') }}" class="inline-block px-10 py-4 bg-indigo-600 hover:bg-indigo-700 rounded-xl font-semibold text-lg transition">
                        Create Free Account
                    </a>
                @endauth
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-700/50 mt-16">
            <div class="max-w-7xl mx-auto px-6 py-8 text-center text-slate-500">
                <p>Stock Screener v1.0 - Powered by Laravel & AI</p>
            </div>
        </footer>
    </body>
</html>