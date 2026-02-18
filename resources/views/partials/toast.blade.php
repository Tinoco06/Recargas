{{-- Toast Notifications --}}
<div x-data="toastNotifications()" class="fixed top-4 right-4 z-50 flex flex-col gap-3" style="pointer-events: none;">
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.visible"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-8"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-8"
             class="flex items-start gap-3 w-80 px-4 py-3 rounded-xl shadow-lg border backdrop-blur-sm"
             :class="{
                 'bg-emerald-50 border-emerald-200': toast.type === 'success',
                 'bg-red-50 border-red-200': toast.type === 'error',
                 'bg-amber-50 border-amber-200': toast.type === 'warning',
                 'bg-blue-50 border-blue-200': toast.type === 'info'
             }"
             style="pointer-events: auto;">

            {{-- Icon --}}
            <div class="flex-shrink-0 mt-0.5">
                <template x-if="toast.type === 'success'">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </template>
                <template x-if="toast.type === 'error'">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </template>
                <template x-if="toast.type === 'warning'">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </template>
                <template x-if="toast.type === 'info'">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </template>
            </div>

            {{-- Message --}}
            <p class="flex-1 text-sm font-medium"
               :class="{
                   'text-emerald-800': toast.type === 'success',
                   'text-red-800': toast.type === 'error',
                   'text-amber-800': toast.type === 'warning',
                   'text-blue-800': toast.type === 'info'
               }"
               x-text="toast.message"></p>

            {{-- Close --}}
            <button @click="remove(toast.id)" class="flex-shrink-0 mt-0.5 opacity-50 hover:opacity-100 transition-opacity">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     :class="{
                         'text-emerald-600': toast.type === 'success',
                         'text-red-600': toast.type === 'error',
                         'text-amber-600': toast.type === 'warning',
                         'text-blue-600': toast.type === 'info'
                     }">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </template>
</div>

<script>
    function toastNotifications() {
        return {
            toasts: [],
            counter: 0,

            init() {
                @if(session('success'))
                    this.add('success', @js(session('success')));
                @endif
                @if(session('error'))
                    this.add('error', @js(session('error')));
                @endif
                @if(session('warning'))
                    this.add('warning', @js(session('warning')));
                @endif
                @if(session('info'))
                    this.add('info', @js(session('info')));
                @endif
            },

            add(type, message) {
                const id = ++this.counter;
                this.toasts.push({ id, type, message, visible: true });
                setTimeout(() => this.remove(id), 4000);
            },

            remove(id) {
                const toast = this.toasts.find(t => t.id === id);
                if (toast) toast.visible = false;
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 300);
            }
        }
    }
</script>
