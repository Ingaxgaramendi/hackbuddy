<div id="deleteTestModal"
     class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50">

    <div class="bg-[#1a1a1a] border border-white/10 rounded-xl p-6 w-full max-w-md">

        <h2 class="text-xl font-bold mb-3">Eliminar Test</h2>

        <p class="text-white/60 mb-6">
            ¿Seguro que deseas eliminar este test automático? Esta acción no se puede deshacer.
        </p>

        <form id="deleteTestForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="flex justify-end gap-3">
                <button type="button"
                        onclick="closeDeleteTestModal()"
                        class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-white">
                    Cancelar
                </button>

                <button class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg text-white">
                    Eliminar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openDeleteTestModal(id) {
    document.getElementById('deleteTestModal').classList.remove('hidden');
    document.getElementById('deleteTestForm').action = '/admin/tests/' + id;
}

function closeDeleteTestModal() {
    document.getElementById('deleteTestModal').classList.add('hidden');
}
</script>
