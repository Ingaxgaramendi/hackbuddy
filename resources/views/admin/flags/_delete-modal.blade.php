<div id="deleteModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm items-center justify-center z-50">

    <div class="bg-[#1a1a1a] p-6 rounded-xl border border-white/10 w-full max-w-md">

        <h2 class="text-xl font-semibold mb-4 text-red-400">
            ¿Eliminar esta Flag?
        </h2>

        <p class="text-white/70 mb-6">
            Esta acción no se puede deshacer.
        </p>

        <form id="deleteFlagForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="flex justify-end gap-3">
                <button type="button"
                        onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg">
                    Cancelar
                </button>

                <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                    Eliminar
                </button>
            </div>

        </form>

    </div>

</div>
