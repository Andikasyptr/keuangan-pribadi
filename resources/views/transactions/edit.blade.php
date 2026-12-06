<x-app-layout>
    <x-slot name="header">Ubah Transaksi</x-slot>
    <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="mx-auto max-w-xl rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 sm:p-6">
        @csrf @method('PUT')
        @include('transactions._form')
    </form>
</x-app-layout>