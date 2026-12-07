<x-app-layout>
    <x-slot name="header">Ubah Langganan</x-slot>

    <form method="POST" action="{{ route('subscriptions.update', $subscription) }}"
          class="mx-auto max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        @csrf
        @method('PUT')
        @include('subscriptions._form')
    </form>
</x-app-layout>