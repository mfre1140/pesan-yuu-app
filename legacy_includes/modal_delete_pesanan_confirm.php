<div id="deletePesananConfirmationModal" class="modal hidden">
    <div class="modal-content text-center">
        <p class="text-xl font-semibold mb-6" id="deletePesananConfirmMessage">Hapus Data Pesanan Ini?</p>
        <input type="hidden" id="deletePesananNoNota">
        <div class="flex justify-around mt-6">
            <button type="button" onclick="confirmDeletePesanan()" class="bg-success-green text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                &#10003;
            </button>
            <button type="button" onclick="closeModal('deletePesananConfirmationModal')" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                X
            </button>
        </div>
    </div>
</div>