<div class="modal" tabindex="-1" id="meuModalAuto">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header row text-center bg-warning">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h3 class="modal-title">Site institucional em promoção!</h3>
                <h5 class="modal-title">Não fique fora da Web.</h5>
            </div>
            <div class="modal-body bg-primary text-white">
                <p>Enntre em contato conosco..</p>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializa a modal pelo ID
        var myModal = new bootstrap.Modal(document.getElementById('meuModalAuto'));
        // Mostra a modal
        myModal.show();
    });
</script>
