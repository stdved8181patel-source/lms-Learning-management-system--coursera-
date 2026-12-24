<x-app-layout>
    <div class="min-h-screen bg-transparent py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Flash Messages --}}
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl font-bold text-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Breadcrumb --}}
            <nav class="flex mb-8 text-sm font-black uppercase tracking-widest text-indigo-500">
                <a href="{{ route('courses.index') }}" class="hover:text-indigo-700 transition-colors">Courses</a>
                <span class="mx-3 text-gray-300">/</span>
                <a href="{{ route('courses.show', $course) }}" class="hover:text-indigo-700 transition-colors">{{ Str::limit($course->title, 30) }}</a>
                <span class="mx-3 text-gray-300">/</span>
                <span class="text-white/50">Payment</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">
                {{-- Payment Form --}}
                <div class="lg:col-span-3">
                    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-[2.5rem] shadow-xl shadow-gray-200 border border-white/10 overflow-hidden">
                        {{-- Header --}}
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-6">
                            <h2 class="text-2xl font-black text-white tracking-tight flex items-center">
                                <svg class="w-7 h-7 mr-3 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                Complete Payment
                            </h2>
                            <p class="text-indigo-200 mt-1 text-sm font-bold">Secure checkout for course enrollment</p>
                        </div>

                        <form action="{{ route('courses.payment.process', $course) }}" method="POST" class="p-8" id="paymentForm">
                            @csrf

                            {{-- Payment Method Selection --}}
                            <div class="mb-8">
                                <label class="block text-xs font-black uppercase tracking-[0.2em] text-white/50 mb-4">Select Payment Method</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    <label class="payment-method-label relative cursor-pointer group">
                                        <input type="radio" name="payment_method" value="credit_card" class="sr-only peer" checked>
                                        <div class="p-4 rounded-2xl border-2 border-white/10 text-center transition-all duration-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:shadow-lg peer-checked:shadow-indigo-100 hover:border-white/20 group-hover:scale-[1.02]">
                                            <div class="text-2xl mb-1">💳</div>
                                            <span class="text-[10px] font-black uppercase tracking-widest text-white/60 peer-checked:text-indigo-600">Credit Card</span>
                                        </div>
                                    </label>
                                    <label class="payment-method-label relative cursor-pointer group">
                                        <input type="radio" name="payment_method" value="debit_card" class="sr-only peer">
                                        <div class="p-4 rounded-2xl border-2 border-white/10 text-center transition-all duration-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:shadow-lg peer-checked:shadow-indigo-100 hover:border-white/20 group-hover:scale-[1.02]">
                                            <div class="text-2xl mb-1">💳</div>
                                            <span class="text-[10px] font-black uppercase tracking-widest text-white/60 peer-checked:text-indigo-600">Debit Card</span>
                                        </div>
                                    </label>
                                    <label class="payment-method-label relative cursor-pointer group">
                                        <input type="radio" name="payment_method" value="upi" class="sr-only peer">
                                        <div class="p-4 rounded-2xl border-2 border-white/10 text-center transition-all duration-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:shadow-lg peer-checked:shadow-indigo-100 hover:border-white/20 group-hover:scale-[1.02]">
                                            <div class="text-2xl mb-1">📱</div>
                                            <span class="text-[10px] font-black uppercase tracking-widest text-white/60 peer-checked:text-indigo-600">UPI</span>
                                        </div>
                                    </label>
                                    <label class="payment-method-label relative cursor-pointer group">
                                        <input type="radio" name="payment_method" value="net_banking" class="sr-only peer">
                                        <div class="p-4 rounded-2xl border-2 border-white/10 text-center transition-all duration-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:shadow-lg peer-checked:shadow-indigo-100 hover:border-white/20 group-hover:scale-[1.02]">
                                            <div class="text-2xl mb-1">🏦</div>
                                            <span class="text-[10px] font-black uppercase tracking-widest text-white/60 peer-checked:text-indigo-600">Net Banking</span>
                                        </div>
                                    </label>
                                </div>
                                @error('payment_method')
                                    <p class="mt-2 text-sm text-red-500 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Card Details (shown for credit_card / debit_card) --}}
                            <div id="cardFields" class="space-y-5 mb-8">
                                <div>
                                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-white/50 mb-2">Card Number</label>
                                    <input type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19"
                                        class="w-full px-5 py-4 bg-transparent border-2 border-white/10 rounded-2xl text-white/90 font-bold placeholder-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-lg tracking-widest"
                                        id="cardNumber">
                                    @error('card_number')
                                        <p class="mt-2 text-sm text-red-500 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-black uppercase tracking-[0.2em] text-white/50 mb-2">Expiry Date</label>
                                        <input type="text" name="card_expiry" placeholder="MM/YY" maxlength="5"
                                            class="w-full px-5 py-4 bg-transparent border-2 border-white/10 rounded-2xl text-white/90 font-bold placeholder-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all tracking-widest">
                                        @error('card_expiry')
                                            <p class="mt-2 text-sm text-red-500 font-bold">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black uppercase tracking-[0.2em] text-white/50 mb-2">CVV</label>
                                        <input type="password" name="card_cvv" placeholder="•••" maxlength="4"
                                            class="w-full px-5 py-4 bg-transparent border-2 border-white/10 rounded-2xl text-white/90 font-bold placeholder-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all tracking-widest">
                                        @error('card_cvv')
                                            <p class="mt-2 text-sm text-red-500 font-bold">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- UPI Field (shown for upi) --}}
                            <div id="upiFields" class="mb-8 hidden">
                                <label class="block text-xs font-black uppercase tracking-[0.2em] text-white/50 mb-2">UPI ID</label>
                                <input type="text" name="upi_id" placeholder="yourname@paytm"
                                    class="w-full px-5 py-4 bg-transparent border-2 border-white/10 rounded-2xl text-white/90 font-bold placeholder-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                @error('upi_id')
                                    <p class="mt-2 text-sm text-red-500 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Net Banking (shown for net_banking) --}}
                            <div id="netBankingFields" class="mb-8 hidden">
                                <label class="block text-xs font-black uppercase tracking-[0.2em] text-white/50 mb-2">Select Your Bank</label>
                                <select class="w-full px-5 py-4 bg-transparent border-2 border-white/10 rounded-2xl text-white/90 font-bold focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                    <option value="">-- Choose Bank --</option>
                                    <option value="sbi">State Bank of India</option>
                                    <option value="hdfc">HDFC Bank</option>
                                    <option value="icici">ICICI Bank</option>
                                    <option value="axis">Axis Bank</option>
                                    <option value="kotak">Kotak Mahindra Bank</option>
                                    <option value="bob">Bank of Baroda</option>
                                    <option value="pnb">Punjab National Bank</option>
                                </select>
                            </div>

                            {{-- Security Note --}}
                            <div class="flex items-center space-x-3 mb-8 p-4 bg-emerald-50 rounded-2xl border border-emerald-100">
                                <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                </svg>
                                <p class="text-xs font-bold text-emerald-700">Your payment information is secure and encrypted. We do not store your card details.</p>
                            </div>

                            {{-- Pay Button --}}
                            <button type="submit" id="payButton"
                                class="w-full py-5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-black uppercase tracking-[0.2em] rounded-2xl shadow-2xl shadow-indigo-200 hover:from-indigo-700 hover:to-purple-700 hover:-translate-y-1 transition-all duration-300 text-lg flex items-center justify-center">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                Pay ₹{{ number_format($course->price, 2) }}
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Order Summary Sidebar --}}
                <div class="lg:col-span-2">
                    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-[2.5rem] shadow-xl shadow-gray-200 border border-white/10 overflow-hidden sticky top-8">
                        {{-- Course Image --}}
                        @if($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" class="w-full h-48 object-cover" alt="{{ $course->title }}">
                        @else
                            <div class="w-full h-48 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                <span class="text-white text-6xl font-black italic opacity-30">{{ substr($course->title, 0, 1) }}</span>
                            </div>
                        @endif

                        <div class="p-8">
                            <h3 class="text-xl font-black text-white mb-2 leading-tight">{{ $course->title }}</h3>
                            <p class="text-xs font-black uppercase tracking-widest text-indigo-500 mb-6">{{ $course->category->name ?? 'Uncategorized' }}</p>

                            {{-- Instructor --}}
                            <div class="flex items-center mb-6 pb-6 border-b border-white/10">
                                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-sm font-black text-indigo-600">{{ substr($course->instructor->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black uppercase tracking-widest text-white/50">Instructor</p>
                                    <p class="font-bold text-white/90 text-sm">{{ $course->instructor->name }}</p>
                                </div>
                            </div>

                            {{-- Price Breakdown --}}
                            <div class="space-y-3 mb-6 pb-6 border-b border-white/10">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-white/60 font-bold">Course Price</span>
                                    <span class="text-sm font-bold text-white/90">₹{{ number_format($course->price, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-white/60 font-bold">Discount</span>
                                    <span class="text-sm font-bold text-emerald-500">- ₹0.00</span>
                                </div>
                            </div>

                            {{-- Total --}}
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-black text-white">Total</span>
                                <span class="text-3xl font-black text-indigo-600 italic">₹{{ number_format($course->price, 2) }}</span>
                            </div>

                            {{-- Features --}}
                            <div class="mt-8 space-y-3">
                                <div class="flex items-center text-sm text-white/60 font-bold">
                                    <span class="w-6 h-6 rounded-full bg-emerald-50 flex items-center justify-center mr-3 text-emerald-500 text-xs">✓</span>
                                    Full Lifetime Access
                                </div>
                                <div class="flex items-center text-sm text-white/60 font-bold">
                                    <span class="w-6 h-6 rounded-full bg-emerald-50 flex items-center justify-center mr-3 text-emerald-500 text-xs">✓</span>
                                    Certificate of Completion
                                </div>
                                <div class="flex items-center text-sm text-white/60 font-bold">
                                    <span class="w-6 h-6 rounded-full bg-emerald-50 flex items-center justify-center mr-3 text-emerald-500 text-xs">✓</span>
                                    30-Day Money Back Guarantee
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Back Link --}}
            <div class="mt-8 text-center">
                <a href="{{ route('courses.show', $course) }}" class="text-sm font-black uppercase tracking-widest text-white/50 hover:text-indigo-600 transition-colors">
                    ← Back to Course
                </a>
            </div>
        </div>
    </div>

    {{-- JavaScript for toggling payment method fields --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const radios = document.querySelectorAll('input[name="payment_method"]');
            const cardFields = document.getElementById('cardFields');
            const upiFields = document.getElementById('upiFields');
            const netBankingFields = document.getElementById('netBankingFields');

            function toggleFields() {
                const selected = document.querySelector('input[name="payment_method"]:checked').value;

                cardFields.classList.add('hidden');
                upiFields.classList.add('hidden');
                netBankingFields.classList.add('hidden');

                if (selected === 'credit_card' || selected === 'debit_card') {
                    cardFields.classList.remove('hidden');
                } else if (selected === 'upi') {
                    upiFields.classList.remove('hidden');
                } else if (selected === 'net_banking') {
                    netBankingFields.classList.remove('hidden');
                }
            }

            radios.forEach(radio => radio.addEventListener('change', toggleFields));
            toggleFields(); // init

            // Card number formatting (add space every 4 digits)
            const cardInput = document.getElementById('cardNumber');
            if (cardInput) {
                cardInput.addEventListener('input', function (e) {
                    let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
                    let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
                    e.target.value = formatted;
                });
            }
        });
    </script>
</x-app-layout>
