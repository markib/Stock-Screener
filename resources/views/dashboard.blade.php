<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Stock Screener</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white min-h-screen">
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
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 text-slate-300 hover:text-white transition">
                    Log Out
                </button>
            </form>
        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">
        @if(session('status'))
        <div id="toast" class="fixed top-4 right-4 bg-emerald-500 text-white px-6 py-4 rounded-lg shadow-xl flex items-center gap-3 z-50 animate-slide-in">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('status') }}</span>
        </div>
        <script>setTimeout(() => document.getElementById('toast')?.remove(), 4000);</script>
        @endif

        <div class="mb-8">
            <h1 class="text-3xl font-bold mb-2">Welcome, {{ auth()->user()->name }}!</h1>
            <p class="text-slate-400">Your AI-powered stock screening dashboard</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid md:grid-cols-4 gap-6 mb-12">
            <div class="bg-slate-800/50 border border-slate-700/50 rounded-xl p-6">
                <div class="text-slate-400 text-sm mb-2">Total Stocks</div>
                <div class="text-3xl font-bold text-indigo-400">{{ \App\Models\Stock::count() }}</div>
            </div>
            <div class="bg-slate-800/50 border border-slate-700/50 rounded-xl p-6">
                <div class="text-slate-400 text-sm mb-2">Screenings Run</div>
                <div class="text-3xl font-bold text-purple-400">{{ \App\Models\ScreeningResult::count() }}</div>
            </div>
            <div class="bg-slate-800/50 border border-slate-700/50 rounded-xl p-6">
                <div class="text-slate-400 text-sm mb-2">Avg P/E Ratio</div>
                <div class="text-3xl font-bold text-emerald-400">
                    {{ number_format(\App\Models\Stock::avg('pe_ratio') ?? 0, 1) }}
                </div>
            </div>
            <div class="bg-slate-800/50 border border-slate-700/50 rounded-xl p-6">
                <div class="text-slate-400 text-sm mb-2">Sectors</div>
                <div class="text-3xl font-bold text-amber-400">
                    {{ \App\Models\Stock::distinct('sector')->count('sector') }}
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid md:grid-cols-2 gap-6 mb-12">
            <a href="/admin" class="bg-slate-800/50 border border-slate-700/50 rounded-xl p-6 hover:border-indigo-500 transition group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-indigo-500/20 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold group-hover:text-indigo-400 transition">Stock Management</h3>
                        <p class="text-slate-400 text-sm">View, add, and manage stocks in your database</p>
                    </div>
                </div>
            </a>

            <div class="bg-slate-800/50 border border-slate-700/50 rounded-xl p-6">
                <h3 class="text-lg font-semibold mb-4 text-purple-400">Run Stock Screening</h3>
                <form id="screeningForm" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Field</label>
                            <select name="criteria[0][field]" class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2.5 text-white text-sm">
                                <option value="pe_ratio">P/E Ratio</option>
                                <option value="market_cap">Market Cap</option>
                                <option value="dividend_yield">Dividend Yield</option>
                                <option value="price">Price</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Operator</label>
                            <select name="criteria[0][operator]" class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2.5 text-white text-sm">
                                <option value="lt">&lt; Less Than</option>
                                <option value="lte">&le; Less Equal</option>
                                <option value="gt">&gt; Greater Than</option>
                                <option value="gte">&ge; Greater Equal</option>
                                <option value="eq">= Equal</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Value</label>
                            <input type="number" name="criteria[0][value]" step="0.01" class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2.5 text-white text-sm" placeholder="20">
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-semibold py-2.5 rounded-lg transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Run Screening
                    </button>
                </form>
                <div id="screeningResult" class="mt-4 hidden">
                </div>
            </div>

            <div class="bg-slate-800/50 border border-slate-700/50 rounded-xl p-6">
                <h3 class="text-lg font-semibold mb-4 text-amber-400">AI Stock Analysis</h3>
                <p class="text-slate-400 text-sm mb-4">Get AI-powered insights for any stock</p>
                <form id="analysisForm" class="space-y-4">
                    <div>
                        <label class="block text-sm text-slate-400 mb-2">Select Stock</label>
                        <div class="relative" id="stockDropdownContainer">
                            <div class="w-full bg-slate-700/50 border border-slate-600 rounded-xl px-4 py-3 cursor-pointer hover:border-amber-500 transition-all group" onclick="toggleStockDropdown()">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-amber-600 rounded-lg flex items-center justify-center text-white font-bold text-sm" id="stockIcon">
                                            --
                                        </div>
                                        <div>
                                            <div class="text-white font-semibold" id="stockSymbolDisplay">Select a stock</div>
                                            <div class="text-slate-400 text-xs" id="stockNameDisplay">Click to choose from list</div>
                                        </div>
                                    </div>
                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-amber-400 transition-transform" id="dropdownArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                            <input type="hidden" name="symbol" id="selectedSymbol" value="">
                            <div id="stockDropdown" class="absolute z-20 w-full mt-2 bg-slate-800 border border-slate-600 rounded-xl shadow-2xl max-h-80 overflow-hidden hidden">
                                <div id="stockList" class="max-h-60 overflow-y-auto divide-y divide-slate-600">
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white font-semibold py-3 rounded-xl transition-all flex items-center justify-center gap-2 shadow-lg shadow-amber-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Analyze with AI
                    </button>
                </form>
                <div id="analysisResult" class="mt-4 hidden">
                </div>
            </div>
        </div>

        <!-- Recent Stocks -->
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-4">Recent Stocks</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-slate-400 border-b border-slate-700">
                            <th class="pb-3">Symbol</th>
                            <th class="pb-3">Name</th>
                            <th class="pb-3">Sector</th>
                            <th class="pb-3">P/E Ratio</th>
                            <th class="pb-3">Market Cap</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Stock::latest()->limit(10)->get() as $stock)
                        <tr class="border-b border-slate-700/50 hover:bg-slate-700/30">
                            <td class="py-3 font-mono text-indigo-400">{{ $stock->symbol }}</td>
                            <td class="py-3">{{ $stock->name }}</td>
                            <td class="py-3 text-slate-400">{{ $stock->sector }}</td>
                            <td class="py-3">{{ $stock->pe_ratio ?? 'N/A' }}</td>
                            <td class="py-3">${{ number_format($stock->market_cap ?? 0) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">No stocks found. Add some stocks to get started.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
<script>
// Stock Search Dropdown
const stocks = @json(\App\Models\Stock::orderBy('symbol')->get(['symbol', 'name', 'sector']));
const stockDropdown = document.getElementById('stockDropdown');
const stockList = document.getElementById('stockList');
const stockSymbolDisplay = document.getElementById('stockSymbolDisplay');
const stockNameDisplay = document.getElementById('stockNameDisplay');
const stockIcon = document.getElementById('stockIcon');
const dropdownArrow = document.getElementById('dropdownArrow');
const selectedSymbol = document.getElementById('selectedSymbol');

function toggleStockDropdown() {
    stockDropdown.classList.toggle('hidden');
    dropdownArrow.classList.toggle('rotate-180');
    if (!stockDropdown.classList.contains('hidden')) {
        renderStockList();
    }
}

function renderStockList() {
    stockList.innerHTML = stocks.map((stock) => `
        <div class="px-4 py-3 hover:bg-slate-600 cursor-pointer flex items-center gap-3 transition-colors">
            <div class="w-8 h-8 bg-gradient-to-br from-amber-500 to-orange-600 rounded-lg flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                ${stock.symbol.substring(0, 2)}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-amber-400 font-bold">${stock.symbol}</span>
                    <span class="text-white truncate">${stock.name}</span>
                </div>
                <div class="text-slate-500 text-xs">${stock.sector || 'Unknown Sector'}</div>
            </div>
        </div>
    `).join('');

    stockList.querySelectorAll('div').forEach((div, idx) => {
        div.onclick = () => {
            const stock = stocks[idx];
            if (stock) selectStock(stock.symbol, stock.name, stock.sector);
        };
    });
}

function selectStock(value, name, sector) {
    selectedSymbol.value = value;
    stockSymbolDisplay.textContent = value;
    stockNameDisplay.textContent = name + (sector ? ' • ' + sector : '');
    stockIcon.textContent = value.substring(0, 2);
    stockDropdown.classList.add('hidden');
    dropdownArrow.classList.remove('rotate-180');
}

document.addEventListener('click', (e) => {
    if (!e.target.closest('#stockDropdownContainer')) {
        stockDropdown.classList.add('hidden');
        dropdownArrow.classList.remove('rotate-180');
    }
});

// Screening Form
document.getElementById('screeningForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const data = { criteria: [{}] };
    for (let [key, value] of formData.entries()) {
        if (key.startsWith('criteria[0]')) {
            const field = key.match(/criteria\[0\]\[(\w+)\]/)[1];
            data.criteria[0][field] = value;
        }
    }
    const resultDiv = document.getElementById('screeningResult');
    resultDiv.classList.remove('hidden');
    resultDiv.innerHTML = `
        <div class="bg-slate-700/50 rounded-lg p-6 border border-slate-600">
            <div class="flex items-center gap-3">
                <div class="animate-spin w-5 h-5 border-2 border-purple-500 border-t-transparent rounded-full"></div>
                <span class="text-purple-400">Running screening...</span>
            </div>
        </div>
    `;
    try {
        const response = await fetch('/api/screen/run', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        });
        const text = await response.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch {
            resultDiv.innerHTML = `<div class="p-4 bg-red-500/20 border border-red-500/50 rounded-lg text-red-400">Error: ${text.substring(0, 200)}</div>`;
            return;
        }

        const stocks = result.data?.stocks_matched || [];
        const criteria = result.data?.criteria_snapshot || {};

        if (stocks.length === 0) {
            resultDiv.innerHTML = `
                <div class="bg-slate-800/80 rounded-xl p-6 border border-slate-600">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-slate-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">No Results Found</h4>
                            <p class="text-slate-400 text-sm">No stocks match your criteria</p>
                        </div>
                    </div>
                </div>
            `;
            return;
        }

        resultDiv.innerHTML = `
            <div class="bg-gradient-to-r from-slate-800/80 to-slate-700/80 rounded-xl p-6 border border-slate-600">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">Screening Results</h4>
                            <p class="text-slate-400 text-sm">${stocks.length} stock${stocks.length !== 1 ? 's' : ''} found</p>
                        </div>
                    </div>
                    <div class="px-3 py-1.5 bg-purple-500/20 border border-purple-500 rounded-full">
                        <span class="text-sm font-bold text-purple-400">${stocks.length}</span>
                    </div>
                </div>

                <div class="space-y-2">
                    ${stocks.map(stock => `
                        <div class="flex items-center justify-between p-3 bg-slate-700/50 rounded-lg hover:bg-slate-600/50 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center text-white text-xs font-bold">
                                    ${stock.symbol?.substring(0, 2) || '--'}
                                </div>
                                <div>
                                    <span class="text-purple-400 font-bold">${stock.symbol || 'N/A'}</span>
                                    <span class="text-slate-300 ml-2">${stock.name || 'Unknown'}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-white font-semibold">$${stock.price?.toFixed(2) || '0.00'}</div>
                                <div class="text-xs text-slate-500">${stock.sector || 'N/A'}</div>
                            </div>
                        </div>
                    `).join('')}
                </div>

                <div class="mt-4 pt-4 border-t border-slate-600 flex items-center justify-between text-sm">
                    <span class="text-slate-500">Criteria: ${criteria[0]?.field || 'N/A'} ${criteria[0]?.operator || ''} ${criteria[0]?.value || ''}</span>
                    <span class="text-slate-500">${new Date().toLocaleString()}</span>
                </div>
            </div>
        `;
    } catch (err) {
        resultDiv.innerHTML = `<div class="p-4 bg-red-500/20 border border-red-500/50 rounded-lg text-red-400">Error: ${err.message}</div>`;
    }
});

// AI Analysis with Formatted Results
document.getElementById('analysisForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const symbol = formData.get('symbol');
    const resultDiv = document.getElementById('analysisResult');
    resultDiv.classList.remove('hidden');
    resultDiv.innerHTML = `
        <div class="bg-slate-700/50 rounded-lg p-6 border border-slate-600">
            <div class="flex items-center gap-3 mb-4">
                <div class="animate-spin w-5 h-5 border-2 border-amber-500 border-t-transparent rounded-full"></div>
                <span class="text-amber-400">Analyzing ${symbol} with AI...</span>
            </div>
        </div>
    `;
    try {
        const response = await fetch('/api/stocks/' + symbol + '/analyze', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        const text = await response.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch {
            resultDiv.innerHTML = `<div class="p-4 bg-red-500/20 border border-red-500/50 rounded-lg text-red-400">Error: ${text.substring(0, 200)}</div>`;
            return;
        }

        const analysis = result.data?.analysis || 'No analysis available';
        const sentiment = extractSentiment(analysis);

        resultDiv.innerHTML = `
            <div class="bg-gradient-to-r from-slate-800/80 to-slate-700/80 rounded-xl p-6 border border-slate-600">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-amber-500/20 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-white">${symbol} Analysis</h4>
                            <p class="text-sm text-slate-400">AI-Powered Insights</p>
                        </div>
                    </div>
                    <div class="px-4 py-2 rounded-full ${sentiment.bg} ${sentiment.border}">
                        <span class="text-sm font-bold ${sentiment.text}">${sentiment.label}</span>
                    </div>
                </div>

                <div class="space-y-4">
                    ${formatAnalysis(analysis)}
                </div>

                <div class="mt-4 pt-4 border-t border-slate-600 flex items-center justify-between text-sm">
                    <span class="text-slate-500">Generated by Claude AI</span>
                    <span class="text-slate-500">${new Date().toLocaleString()}</span>
                </div>
            </div>
        `;
    } catch (err) {
        resultDiv.innerHTML = `<div class="p-4 bg-red-500/20 border border-red-500/50 rounded-lg text-red-400">Error: ${err.message}</div>`;
    }
});

function extractSentiment(text) {
    const lower = text.toLowerCase();
    if (lower.includes('buy') || lower.includes('bullish') || lower.includes('positive') || lower.includes('strong')) {
        return { label: 'Bullish', bg: 'bg-emerald-500/20', border: 'border-emerald-500', text: 'text-emerald-400' };
    }
    if (lower.includes('sell') || lower.includes('bearish') || lower.includes('negative') || lower.includes('weak')) {
        return { label: 'Bearish', bg: 'bg-red-500/20', border: 'border-red-500', text: 'text-red-400' };
    }
    return { label: 'Neutral', bg: 'bg-slate-500/20', border: 'border-slate-500', text: 'text-slate-400' };
}

function formatAnalysis(text) {
    const sections = text.split(/\n\n|\n(?=(?:Key |Recommendation|Sector|Technical|Value|Risk|Outlook))/i);
    return sections.map(section => {
        const lines = section.trim().split('\n');
        const title = lines[0] || '';
        const content = lines.slice(1).join('\n').trim();

        const titleClass = title.toLowerCase().includes('recommendation') ? 'text-emerald-400'
            : title.toLowerCase().includes('risk') ? 'text-red-400'
            : title.toLowerCase().includes('technical') ? 'text-purple-400'
            : title.toLowerCase().includes('value') ? 'text-amber-400'
            : 'text-indigo-400';

        return `
            <div class="border-l-2 border-slate-600 pl-4">
                <h5 class="font-semibold ${titleClass} mb-1">${title}</h5>
                <p class="text-slate-300 text-sm leading-relaxed">${content.replace(/\n/g, '<br>')}</p>
            </div>
        `;
    }).join('');
}
</script>
</body>
</html>