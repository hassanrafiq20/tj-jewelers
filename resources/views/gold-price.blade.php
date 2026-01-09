<x-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-serif font-bold text-white">Gold & Silver Price Calculator</h1>
            <p class="text-gray-400 mt-2">Estimate the value of your jewelry based on current market rates.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">
             <!-- Calculator Box -->
            <div class="bg-gray-800 p-4 md:p-8 rounded-lg shadow-xl border border-gold-500/30 h-full flex flex-col justify-center">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div class="p-4 bg-gray-900 rounded border border-gray-700 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Gold (24k/10g)</p>
                        <p class="text-lg md:text-xl font-bold text-gold-400 truncate">PKR {{ number_format($baseRate24k) }}</p>
                    </div>
                    <div class="p-4 bg-gray-900 rounded border border-gray-700 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Silver (10g)</p>
                        <p class="text-lg md:text-xl font-bold text-gray-300 truncate">PKR {{ number_format($baseRateSilver) }}</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Metal Type</label>
                        <div class="flex space-x-4">
                            <label class="flex items-center space-x-2 cursor-pointer bg-gray-900 px-4 py-2 rounded border border-gray-700 hover:border-gold-500 transition w-full justify-center sm:w-auto sm:justify-start">
                                <input type="radio" name="metal" value="gold" checked class="form-radio text-gold-400 focus:ring-gold-500 bg-gray-700 border-gray-600" onchange="updatePurityOptions()">
                                <span class="text-white">Gold</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer bg-gray-900 px-4 py-2 rounded border border-gray-700 hover:border-silver-500 transition w-full justify-center sm:w-auto sm:justify-start">
                                <input type="radio" name="metal" value="silver" class="form-radio text-gray-400 focus:ring-gray-500 bg-gray-700 border-gray-600" onchange="updatePurityOptions()">
                                <span class="text-white">Silver</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="weight" class="block text-sm font-medium text-gray-300">Weight (grams)</label>
                        <input type="number" id="weight" step="0.01" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 p-3" placeholder="e.g. 10.5">
                    </div>

                    <div>
                        <label for="purity" class="block text-sm font-medium text-gray-300">Purity</label>
                        <select id="purity" class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-gold-500 focus:ring-gold-500 p-3">
                            <!-- Options populated by JS -->
                        </select>
                    </div>

                    <button onclick="calculatePrice()" class="w-full bg-gold-400 hover:bg-gold-500 text-dark-900 font-bold py-3 rounded transition">
                        Calculate Value
                    </button>
                    
                    <div id="result-box" class="hidden mt-6 pt-6 border-t border-gray-700 text-center">
                        <p class="text-gray-400 text-sm">Estimated Value</p>
                        <div class="text-3xl font-serif font-bold text-white mt-2" id="estimated-price">PKR 0</div>
                        <p class="text-xs text-gray-500 mt-2">*Rates are indicative only.</p>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-gray-900 p-6 rounded-lg text-gray-400 text-sm leading-relaxed border border-gray-800 h-full flex flex-col justify-center">
                <h3 class="text-gold-400 font-serif text-lg mb-4">How it works</h3>
                <p class="mb-4">Calculates the estimated price based on the current market rates for Gold and Silver in Pakistan.</p>
                <ul class="list-disc pl-5 space-y-2">
                    <li><strong class="text-white">Gold</strong>: Rates based on 24k market price. Adjusted for 22k (Jewelry) and 18k.</li>
                    <li><strong class="text-white">Silver</strong>: Standard market rate for high-purity silver.</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        const baseRateGold = {{ $baseRate24k }}; // Per 10g
        const baseRateSilver = {{ $baseRateSilver }}; // Per 10g

        const purityOptions = {
            gold: [
                { value: 24, label: '24 Karat (99.9%)' },
                { value: 22, label: '22 Karat (91.6%)' },
                { value: 18, label: '18 Karat (75.0%)' }
            ],
            silver: [
                 { value: 100, label: 'Pure Silver (99.9%)' },
                 { value: 92.5, label: 'Sterling Silver (92.5%)' }
            ]
        };

        function updatePurityOptions() {
            const metal = document.querySelector('input[name="metal"]:checked').value;
            const select = document.getElementById('purity');
            select.innerHTML = '';
            
            purityOptions[metal].forEach(opt => {
                const option = document.createElement('option');
                option.value = opt.value;
                option.textContent = opt.label;
                if(metal === 'gold' && opt.value === 22) option.selected = true;
                select.appendChild(option);
            });
        }

        // Init
        updatePurityOptions();

        function calculatePrice() {
            const weight = parseFloat(document.getElementById('weight').value);
            const purity = parseFloat(document.getElementById('purity').value);
            const metal = document.querySelector('input[name="metal"]:checked').value;
            
            if (!weight || weight <= 0) {
                alert('Please enter a valid weight');
                return;
            }

            let ratePerGram = 0;
            
            if (metal === 'gold') {
                 // Base is 24k
                const basePerGram = baseRateGold / 10;
                ratePerGram = basePerGram * (purity / 24);
            } else {
                // Base is 100% (Pure)
                const basePerGram = baseRateSilver / 10;
                ratePerGram = basePerGram * (purity / 100);
            }
            
            const total = Math.round(weight * ratePerGram);
            
            document.getElementById('estimated-price').innerText = 'PKR ' + total.toLocaleString('en-IN');
            document.getElementById('result-box').classList.remove('hidden');
        }
    </script>
</x-layout>
