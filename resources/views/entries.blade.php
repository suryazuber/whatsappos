<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Automation Dashboard</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: #0f172a;
            color: #f8fafc;
        }
        .glass {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .gradient-text {
            background: linear-gradient(to right, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .entry-form {
            transition: opacity 0.3s ease-in-out;
        }
    </style>
</head>
<body class="min-h-screen p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <header class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-bold gradient-text">Business Automation</h1>
                <p class="text-slate-400">Manage your sales, refunds, and dues seamlessly.</p>
            </div>
            
            <form action="{{ route('entries.index') }}" method="GET" id="shop-form" class="flex gap-2">
                <select name="shop_id" onchange="this.form.submit()" class="glass rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-sky-500 transition-all cursor-pointer">
                    @foreach($shops as $shop)
                        <option value="{{ $shop->id }}" {{ $selectedShop && $selectedShop->id == $shop->id ? 'selected' : '' }}>
                            {{ $shop->name }}
                        </option>
                    @endforeach
                </select>
                <a href="{{ route('entries.index') }}" class="glass rounded-xl px-4 py-2 hover:bg-slate-800 transition-colors" title="Refresh">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </a>
            </form>
        </header>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/50 text-emerald-400 rounded-xl animate-pulse">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-rose-500/20 border border-rose-500/50 text-rose-400 rounded-xl">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Entry Section -->
            <div class="lg:col-span-2 space-y-8">
                
                <div class="glass rounded-3xl p-6 md:p-8">
                    <div class="flex gap-4 mb-8 overflow-x-auto pb-2">
                        <button onclick="switchTab('sale')" id="tab-sale" class="tab-btn px-6 py-2 rounded-full font-medium transition-all cursor-pointer">Sale</button>
                        <button onclick="switchTab('refund')" id="tab-refund" class="tab-btn px-6 py-2 rounded-full font-medium transition-all cursor-pointer">Refund</button>
                        <button onclick="switchTab('due')" id="tab-due" class="tab-btn px-6 py-2 rounded-full font-medium transition-all cursor-pointer">Due</button>
                    </div>

                    <!-- Sale Form -->
                    <form action="{{ route('entries.sale.store') }}" method="POST" id="form-sale" class="space-y-6 entry-form">
                        @csrf
                        <input type="hidden" name="shop_id" value="{{ $selectedShop?->id }}">
                        <input type="hidden" name="type" value="SALE">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Customer Name</label>
                                <input type="text" name="customer_name" required placeholder="John Doe" class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-3 focus:ring-2 focus:ring-sky-500 outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Customer Mobile</label>
                                <input type="text" name="customer_mobile" required placeholder="91XXXXXXXXXX" class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-3 focus:ring-2 focus:ring-sky-500 outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Amount (₹)</label>
                                <input type="number" step="0.01" name="amount" required placeholder="0.00" class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-4 text-2xl font-bold focus:ring-2 focus:ring-sky-500 outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Payment Mode</label>
                                <select name="payment_mode" required class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-sky-500 transition-all cursor-pointer">
                                    <option value="CASH">Cash</option>
                                    <option value="UPI">UPI / PhonePe / GPay</option>
                                    <option value="CARD">Debit / Credit Card</option>
                                    <option value="ONLINE">Other Online</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-sky-500/20 transition-all transform hover:scale-[1.01] active:scale-[0.99] cursor-pointer">
                            Record Sale
                        </button>
                    </form>

                    <!-- Refund Form -->
                    <form action="{{ route('entries.sale.store') }}" method="POST" id="form-refund" class="space-y-6 entry-form hidden">
                        @csrf
                        <input type="hidden" name="shop_id" value="{{ $selectedShop?->id }}">
                        <input type="hidden" name="type" value="REFUND">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Customer Name</label>
                                <input type="text" name="customer_name" required placeholder="John Doe" class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-3 focus:ring-2 focus:ring-rose-500 outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Customer Mobile</label>
                                <input type="text" name="customer_mobile" required placeholder="91XXXXXXXXXX" class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-3 focus:ring-2 focus:ring-rose-500 outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Refund Amount (₹)</label>
                                <input type="number" step="0.01" name="amount" required placeholder="0.00" class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-4 text-2xl font-bold focus:ring-2 focus:ring-rose-500 outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Refund Mode</label>
                                <select name="payment_mode" required class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-rose-500 transition-all cursor-pointer">
                                    <option value="CASH">Cash</option>
                                    <option value="UPI">UPI</option>
                                    <option value="CARD">Card Reversal</option>
                                    <option value="ONLINE">Other Online</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-rose-500 hover:bg-rose-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-rose-500/20 transition-all transform hover:scale-[1.01] active:scale-[0.99] cursor-pointer">
                            Record Refund
                        </button>
                    </form>

                    <!-- Due Form -->
                    <form action="{{ route('entries.due.store') }}" method="POST" id="form-due" class="space-y-6 entry-form hidden">
                        @csrf
                        <input type="hidden" name="shop_id" value="{{ $selectedShop?->id }}">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Customer Name</label>
                                <input type="text" name="customer_name" required placeholder="John Doe" class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Customer Mobile</label>
                                <input type="text" name="customer_mobile" required placeholder="91XXXXXXXXXX" class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-3 focus:ring-2 focus:ring-amber-500 outline-none transition-all">
                            </div>
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Due Amount (₹)</label>
                                <input type="number" step="0.01" name="amount" required placeholder="0.00" class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-4 text-2xl font-bold focus:ring-2 focus:ring-amber-500 outline-none transition-all">
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-amber-500/20 transition-all transform hover:scale-[1.01] active:scale-[0.99] cursor-pointer">
                            Record Due
                        </button>
                    </form>
                </div>

                <!-- Recent Activity -->
                <div class="glass rounded-3xl p-6 md:p-8">
                    <h2 class="text-xl font-bold mb-6 flex items-center justify-between">
                        Recent Activity
                        <span class="text-xs font-normal text-slate-500 uppercase tracking-[0.2em]">Latest 10 Entries</span>
                    </h2>
                    <div class="space-y-4">
                        @forelse($recentSales as $sale)
                            <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-800/40 border border-slate-700/50 hover:bg-slate-800/60 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center {{ $sale->type == 'SALE' ? 'bg-emerald-500/10 text-emerald-500' : 'bg-rose-500/10 text-rose-500' }}">
                                        @if($sale->type == 'SALE')
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-200">
                                            {{ $sale->customer?->name ?? 'Unknown Customer' }}
                                            <span class="text-xs font-normal text-slate-500 ml-1">({{ $sale->customer?->mobile ?? 'No Mobile' }})</span>
                                        </div>
                                        <div class="text-xs text-slate-500">{{ $sale->type }} • {{ $sale->payment_mode }} • {{ $sale->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-lg {{ $sale->type == 'SALE' ? 'text-emerald-400' : 'text-rose-400' }}">
                                        {{ $sale->type == 'SALE' ? '+' : '-' }} ₹{{ number_format($sale->amount, 2) }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 text-slate-500 italic">No recent activity.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- Pending Dues -->
                <div class="glass rounded-3xl p-6 h-full">
                    <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        Pending Dues
                    </h2>
                    <div class="space-y-4">
                        @forelse($pendingDues as $due)
                            <div class="p-4 rounded-2xl bg-amber-500/5 border border-amber-500/20">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <div class="font-bold text-slate-200">{{ $due->customer?->name ?? $due->customer_name }}</div>
                                        <div class="text-[10px] text-slate-500 uppercase tracking-widest">{{ $due->created_at->format('d M Y') }}</div>
                                    </div>
                                    <div class="font-bold text-amber-500 text-lg">₹{{ number_format($due->amount, 2) }}</div>
                                </div>
                                <form action="{{ route('entries.due.pay', $due) }}" method="POST">
                                    @csrf
                                    <button class="w-full mt-2 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-900 text-sm font-bold transition-all cursor-pointer">
                                        Mark Paid
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="text-center py-12 text-slate-500 italic text-sm">No pending dues. Hurray!</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>

        <footer class="mt-12 pt-8 border-t border-slate-800 text-center text-slate-500 text-sm">
            <p>&copy; 2025 Business Automation System. All rights reserved.</p>
        </footer>
    </div>

    <script>
        function switchTab(tab) {
            // Hide all elements with the 'entry-form' class
            const forms = document.querySelectorAll('.entry-form');
            forms.forEach(f => {
                f.classList.add('hidden');
                f.style.display = 'none';
            });

            // Remove active styles from all tab buttons
            const btns = document.querySelectorAll('.tab-btn');
            btns.forEach(b => {
                b.classList.remove('active', 'bg-sky-500', 'bg-rose-500', 'bg-amber-500', 'text-white');
                b.classList.add('hover:bg-slate-700');
            });

            // Show and style the selected form and button
            const activeForm = document.getElementById('form-' + tab);
            const activeBtn = document.getElementById('tab-' + tab);

            if (activeForm) {
                activeForm.classList.remove('hidden');
                activeForm.style.display = 'block';
            }

            if (activeBtn) {
                activeBtn.classList.add('active', 'text-white');
                activeBtn.classList.remove('hover:bg-slate-700');
                
                if (tab === 'sale') activeBtn.classList.add('bg-sky-500');
                if (tab === 'refund') activeBtn.classList.add('bg-rose-500');
                if (tab === 'due') activeBtn.classList.add('bg-amber-500');
            }
        }

        // Initialize with 'sale' tab on load
        window.addEventListener('load', () => switchTab('sale'));
    </script>
</body>
</html>
