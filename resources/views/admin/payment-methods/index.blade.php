@extends('admin.layouts.app')

@section('title', 'Payment Methods')
@section('page-title', 'Payment Methods')

@section('content')

    <div class="max-w-4xl">
        {{-- Info --}}
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
            <div class="flex">
                <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
                <div>
                    <p class="text-blue-800 font-medium">Manage Payment Methods</p>
                    <p class="text-blue-600 text-sm">Enable or disable payment methods available to customers during checkout. At least one payment method must be active.</p>
                </div>
            </div>
        </div>

        {{-- Payment Methods List --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden" id="paymentMethodsList">
            @foreach($paymentMethods as $method)
                <div class="p-6 border-b last:border-b-0 {{ !$method->is_active ? 'bg-gray-50' : '' }}" data-id="{{ $method->id }}">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            {{-- Drag Handle --}}
                            <div class="cursor-move text-gray-400 mr-4 drag-handle">
                                <i class="fas fa-grip-vertical"></i>
                            </div>

                            {{-- Icon --}}
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4
                                {{ $method->is_active ? 'bg-emerald-100 text-emerald-600' : 'bg-gray-200 text-gray-400' }}">
                                <i class="fas {{ $method->icon_class }} text-xl"></i>
                            </div>

                            {{-- Info --}}
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-semibold text-gray-900">{{ $method->name }}</h3>
                                    @if($method->is_default)
                                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-xs rounded-full">Default</span>
                                    @endif
                                    @if($method->test_mode && $method->code !== 'cod')
                                        <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded-full">Test Mode</span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500">{{ $method->description }}</p>
                                <p class="text-xs text-gray-400 font-mono mt-1">{{ $method->code }}</p>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-3">
                            {{-- Toggle Status --}}
                            <form action="{{ route('admin.payment-methods.toggle-status', $method) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="relative inline-flex h-6 w-11 items-center rounded-full transition
                                    {{ $method->is_active ? 'bg-emerald-600' : 'bg-gray-300' }}">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition
                                        {{ $method->is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                </button>
                            </form>

                            {{-- Set Default --}}
                            @if($method->is_active && !$method->is_default)
                                <form action="{{ route('admin.payment-methods.set-default', $method) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-yellow-500 transition" title="Set as default">
                                        <i class="fas fa-star"></i>
                                    </button>
                                </form>
                            @elseif($method->is_default)
                                <span class="p-2 text-yellow-500"><i class="fas fa-star"></i></span>
                            @endif

                            {{-- Edit --}}
                            <a href="{{ route('admin.payment-methods.edit', $method) }}" 
                                class="p-2 text-gray-400 hover:text-blue-600 transition" title="Configure">
                                <i class="fas fa-cog"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Configuration Status for non-COD methods --}}
                    @if($method->code !== 'cod' && $method->requiresOnlinePayment())
                        <div class="mt-4 ml-16 pl-4 border-l-2 border-gray-200">
                            @php
                                $hasConfig = !empty($method->settings['merchant_id'] ?? null) || !empty($method->settings['secret_key'] ?? null);
                            @endphp
                            @if(!$hasConfig)
                                <p class="text-sm text-orange-600">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    API credentials not configured
                                </p>
                            @else
                                <p class="text-sm text-green-600">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    API credentials configured
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Add New Payment Method Note --}}
        <div class="mt-6 text-center text-gray-500 text-sm">
            <p>Need to add a new payment gateway? Contact your developer to integrate additional payment methods.</p>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    const list = document.getElementById('paymentMethodsList');
    new Sortable(list, {
        animation: 150,
        handle: '.drag-handle',
        ghostClass: 'opacity-50',
        onEnd: function(evt) {
            const methodIds = Array.from(list.children).map(el => el.dataset.id);
            
            fetch('{{ route("admin.payment-methods.reorder") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ methods: methodIds })
            });
        }
    });
</script>
@endpush