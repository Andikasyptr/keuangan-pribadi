<x-app-layout>
    <x-slot name="header">Ubah Langganan</x-slot>

    <div class="mx-auto max-w-2xl space-y-3">
        <p class="text-sm text-slate-500">
            Milik <span class="font-semibold text-slate-700">{{ $subscription->user->name }}</span>
            ({{ $subscription->user->email }})
        </p>

        <form method="POST" action="{{ route('admin.subscriptions.update', $subscription) }}"
              class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            @csrf
            @method('PUT')
            @include('subscriptions._form', ['cancelUrl' => route('admin.users.show', $subscription->user_id)])
        </form>
    </div>
</x-app-layout>