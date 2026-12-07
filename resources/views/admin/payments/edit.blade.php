<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Langganan · {{ $subscription->user->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.subscriptions.update', $subscription) }}" class="bg-white shadow-sm sm:rounded-lg p-6">
                @csrf
                @method('PUT')
                @include('subscriptions._form', ['cancelUrl' => route('admin.users.show', $subscription->user_id)])
            </form>
        </div>
    </div>
</x-app-layout>