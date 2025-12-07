<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="p-6 text-gray-900">
        <div class="flex gap-1">

            {{-- Box 1 — Chat Masuk --}}
            <div class="flex-1 bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Chat Masuk</p>
                        <h3 class="text-3xl font-bold text-gray-800">
                            {{ $jumlahChatMasuk }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-1">
                            User yang mengirim pesan ke Anda
                        </p>
                    </div>
                    <div class="bg-gray-100 p-3 rounded-full text-xl">
                        💬
                    </div>
                </div>
            </div>

            {{-- Box 2 — Chat Keluar --}}
            <div class="flex-1 bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Chat Keluar</p>
                        <h3 class="text-3xl font-bold text-gray-800">
                            {{ $jumlahChatKeluar }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-1">
                            User yang sudah Anda hubungi
                        </p>
                    </div>
                    <div class="bg-gray-100 p-3 rounded-full text-xl">
                        📤
                    </div>
                </div>
            </div>
            <div class="flex-1 bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Top Chat</p>
                        <h3 class="text-3xl font-bold text-gray-800">
                            @if ($topChat)
                                <p class="font-semibold">
                                    {{ $topChat->toUser->name }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $topChat->total }} pesan
                                </p>
                            @endif
                        </h3>
                        <p class="text-xs text-gray-400 mt-1">
                            User yang sering Anda hubungi
                        </p>
                    </div>
                    <div class="bg-gray-100 p-3 rounded-full text-xl">
                        📤
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
