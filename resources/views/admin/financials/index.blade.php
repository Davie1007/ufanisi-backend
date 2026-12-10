<x-app-layout>
    @section('title', 'Financial Records')

    <div class="space-y-6">

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-16 h-16 bg-green-50 rounded-bl-full"></div>
                <p class="text-xs text-gray-500 font-medium uppercase mb-1">Total Income</p>
                <p class="text-2xl font-bold text-green-600">KES {{ number_format($summary['income']) }}</p>
                <p class="text-xs text-gray-500 mt-1">Donations + Manual</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-16 h-16 bg-red-50 rounded-bl-full"></div>
                <p class="text-xs text-gray-500 font-medium uppercase mb-1">Total Expenses</p>
                <p class="text-2xl font-bold text-red-600">KES {{ number_format($summary['expense']) }}</p>
                <p class="text-xs text-gray-500 mt-1">All manual entries</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-16 h-16 bg-pink-50 rounded-bl-full"></div>
                <p class="text-xs text-gray-500 font-medium uppercase mb-1">Balance</p>
                <p class="text-2xl font-bold text-pink-600">KES {{ number_format($summary['balance']) }}</p>
                <p class="text-xs text-gray-500 mt-1">Available funds</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-16 h-16 bg-blue-50 rounded-bl-full"></div>
                <p class="text-xs text-gray-500 font-medium uppercase mb-1">From Donations</p>
                <p class="text-2xl font-bold text-blue-600">KES {{ number_format($summary['donation_income']) }}</p>
                <p class="text-xs text-gray-500 mt-1">Auto-tracked</p>
            </div>
        </div>

        {{-- ADD RECORD FORM --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-plus-circle text-pink-500"></i> Add New Record
            </h3>
            <form action="{{ route('admin.financials.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-3">
                @csrf
                <select name="type" class="border border-gray-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-pink-500">
                    <option value="income">Income</option>
                    <option value="expense">Expense</option>
                </select>
                <input name="category" placeholder="Category (e.g. Rent)" class="border border-gray-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-pink-500" required>
                <input name="description" placeholder="Description" class="border border-gray-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-pink-500 md:col-span-2">
                <input name="amount" type="number" step="0.01" placeholder="Amount" class="border border-gray-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-pink-500" required>
                <input name="record_date" type="date" value="{{ now()->format('Y-m-d') }}" class="border border-gray-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-pink-500" required>
                <button class="bg-pink-600 text-white px-4 py-2 rounded-lg md:col-span-6 font-semibold text-sm hover:bg-pink-700 transition flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Save Record
                </button>
            </form>
        </div>

        {{-- AUTO-TRACKED DONATIONS --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-hand-holding-usd text-green-500"></i> Auto-Tracked Donations (Last 50)
                </h3>
                <span class="text-xs text-gray-500">These are automatically recorded from M-Pesa</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 font-medium text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Donor</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Receipt</th>
                        <th class="px-6 py-3 text-right">Amount</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @forelse ($donations as $d)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3 text-gray-600">{{ $d->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-3 font-medium text-gray-800">{{ $d->name ?? 'Anonymous' }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $d->type }}</td>
                        <td class="px-6 py-3 text-xs font-mono text-gray-500">{{ $d->mpesa_receipt ?? '-' }}</td>
                        <td class="px-6 py-3 text-right font-bold text-green-600">+{{ number_format($d->amount) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">No successful donations yet.</td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- MANUAL RECORDS --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-file-invoice-dollar text-purple-500"></i> Manual Records
                </h3>
                <span class="text-xs text-gray-500">Expenses and manual income entries</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 font-medium text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Description</th>
                        <th class="px-6 py-3 text-right">Amount</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @forelse ($records as $r)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3 text-gray-600">{{ $r->record_date->format('M d, Y') }}</td>
                        <td class="px-6 py-3">
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $r->type === 'income' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ ucfirst($r->type) }}
                                    </span>
                        </td>
                        <td class="px-6 py-3 text-gray-600">{{ $r->category }}</td>
                        <td class="px-6 py-3 text-gray-500">{{ $r->description }}</td>
                        <td class="px-6 py-3 text-right font-semibold {{ $r->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $r->type === 'income' ? '+' : '-' }}{{ number_format($r->amount) }}
                        </td>
                        <td class="px-6 py-3 text-right">
                            <form action="{{ route('admin.financials.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Delete this record?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 hover:bg-red-50 px-2 py-1 rounded transition">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">No manual records yet. Add expenses above.</td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($records->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50">
                {{ $records->links() }}
            </div>
            @endif
        </div>

    </div>
</x-app-layout>
