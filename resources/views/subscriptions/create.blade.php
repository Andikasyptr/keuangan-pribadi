<x-app-layout>
    <x-slot name="header">Tambah Langganan</x-slot>

    <form method="POST" action="{{ route('subscriptions.store') }}"
          class="mx-auto max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        @csrf
        @include('subscriptions._form')
    </form>
</x-app-layout>