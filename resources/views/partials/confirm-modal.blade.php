{{-- Confirm Modal --}}
<div x-data="confirmModal()" x-cloak
     @confirm-delete.window="open($event.detail)">

    {{-- Backdrop --}}
    <div x-show="show"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50">
    </div>

    {{-- Modal --}}
    <div x-show="show"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         @click.self="close()">

        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6">
            {{-- Icon --}}
            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>

            {{-- Text --}}
            <h3 class="text-lg font-semibold text-slate-800 text-center mt-4">Eliminar registro</h3>
            <p class="text-sm text-slate-500 text-center mt-2" x-text="message"></p>

            {{-- Actions --}}
            <div class="flex gap-3 mt-6">
                <button @click="close()"
                        class="flex-1 py-2.5 rounded-xl font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors text-sm">
                    Cancelar
                </button>
                <button @click="confirm()"
                        class="flex-1 py-2.5 rounded-xl font-medium text-white bg-red-500 hover:bg-red-600 transition-colors text-sm">
                    Eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmModal() {
        return {
            show: false,
            message: '',
            formId: null,

            open(detail) {
                this.message = detail.message || '¿Estas seguro? Esta accion no se puede deshacer.';
                this.formId = detail.formId;
                this.show = true;
            },

            close() {
                this.show = false;
            },

            confirm() {
                if (this.formId) {
                    document.getElementById(this.formId).submit();
                }
                this.close();
            }
        }
    }
</script>
