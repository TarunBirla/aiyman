@if(session('success') || session('error') || session('warning') || session('info') || $errors->any())
<div id="flash-container" class="fixed top-4 right-4 z-50 space-y-3 max-w-md w-full px-4">
    
    {{-- Success --}}
    @if(session('success'))
    <div class="flash-message bg-green-50 border border-green-200 rounded-xl p-4 shadow-lg transform transition-all duration-300 ease-out"
         data-flash="success">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-check text-green-600"></i>
                </div>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm font-medium text-green-800">Success!</p>
                <p class="text-sm text-green-700 mt-1">{{ session('success') }}</p>
            </div>
            <button onclick="dismissFlash(this)" class="ml-4 text-green-400 hover:text-green-600 transition">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="flash-progress h-1 bg-green-400 rounded-full mt-3"></div>
    </div>
    @endif

    {{-- Error --}}
    @if(session('error'))
    <div class="flash-message bg-red-50 border border-red-200 rounded-xl p-4 shadow-lg transform transition-all duration-300 ease-out"
         data-flash="error">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-circle text-red-600"></i>
                </div>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm font-medium text-red-800">Error!</p>
                <p class="text-sm text-red-700 mt-1">{{ session('error') }}</p>
            </div>
            <button onclick="dismissFlash(this)" class="ml-4 text-red-400 hover:text-red-600 transition">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="flash-progress h-1 bg-red-400 rounded-full mt-3"></div>
    </div>
    @endif

    {{-- Warning --}}
    @if(session('warning'))
    <div class="flash-message bg-yellow-50 border border-yellow-200 rounded-xl p-4 shadow-lg transform transition-all duration-300 ease-out"
         data-flash="warning">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                </div>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm font-medium text-yellow-800">Warning!</p>
                <p class="text-sm text-yellow-700 mt-1">{{ session('warning') }}</p>
            </div>
            <button onclick="dismissFlash(this)" class="ml-4 text-yellow-400 hover:text-yellow-600 transition">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="flash-progress h-1 bg-yellow-400 rounded-full mt-3"></div>
    </div>
    @endif

    {{-- Info --}}
    @if(session('info'))
    <div class="flash-message bg-blue-50 border border-blue-200 rounded-xl p-4 shadow-lg transform transition-all duration-300 ease-out"
         data-flash="info">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-info-circle text-blue-600"></i>
                </div>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm font-medium text-blue-800">Info</p>
                <p class="text-sm text-blue-700 mt-1">{{ session('info') }}</p>
            </div>
            <button onclick="dismissFlash(this)" class="ml-4 text-blue-400 hover:text-blue-600 transition">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="flash-progress h-1 bg-blue-400 rounded-full mt-3"></div>
    </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
    <div class="flash-message bg-red-50 border border-red-200 rounded-xl p-4 shadow-lg transform transition-all duration-300 ease-out"
         data-flash="validation">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-times-circle text-red-600"></i>
                </div>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm font-medium text-red-800">Validation Error!</p>
                <ul class="text-sm text-red-700 mt-1 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button onclick="dismissFlash(this)" class="ml-4 text-red-400 hover:text-red-600 transition">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    @endif

</div>

<style>
    .flash-message {
        animation: slideIn 0.3s ease-out;
    }
    
    .flash-message.dismissing {
        animation: slideOut 0.3s ease-in forwards;
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100%);
        }
    }
    
    .flash-progress {
        animation: progressShrink 5s linear forwards;
    }
    
    @keyframes progressShrink {
        from { width: 100%; }
        to { width: 0%; }
    }
</style>

<script>
    function dismissFlash(button) {
        const flashMessage = button.closest('.flash-message');
        flashMessage.classList.add('dismissing');
        setTimeout(() => {
            flashMessage.remove();
            // Remove container if empty
            const container = document.getElementById('flash-container');
            if (container && container.children.length === 0) {
                container.remove();
            }
        }, 300);
    }
    
    // Auto-dismiss after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const flashMessages = document.querySelectorAll('.flash-message');
        flashMessages.forEach(function(flash) {
            // Don't auto-dismiss validation errors
            if (flash.dataset.flash !== 'validation') {
                setTimeout(function() {
                    if (flash && flash.parentNode) {
                        flash.classList.add('dismissing');
                        setTimeout(() => {
                            flash.remove();
                            const container = document.getElementById('flash-container');
                            if (container && container.children.length === 0) {
                                container.remove();
                            }
                        }, 300);
                    }
                }, 5000);
            }
        });
    });
</script>
@endif