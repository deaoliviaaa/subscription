<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Simulasi Pembayaran
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-bold mb-4">Invoice Pembayaran</h3>
                <table class="w-full border">
                    <tr>
                        <th class="border p-2 text-left">Invoice</th>
                        <td class="border p-2">{{ $subscription->invoice_number }}</td>
                    </tr>
                    <tr>
                        <th class="border p-2 text-left">Paket</th>
                        <td class="border p-2">{{ $subscription->plan->name }}</td>
                    </tr>
                    <tr>
                        <th class="border p-2 text-left">Total</th>
                        <td class="border p-2">Rp {{ number_format($subscription->amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th class="border p-2 text-left">Metode Pembayaran</th>
                        <td class="border p-2">{{ $subscription->payment_method }}</td>
                    </tr>
                </table>

                <form action="{{ route('subscriptions.pay', $subscription) }}" method="POST" class="mt-6">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Bayar Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>