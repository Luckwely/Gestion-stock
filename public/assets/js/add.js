document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('global-delete-modal');
    const idInput = document.getElementById('modal-delete-id');
    const closeBtns = document.querySelectorAll('.close-add-btn, .add-product-container-box-btn-item2');

    document.querySelectorAll('#delete').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id'); 
            idInput.value = id;                      
            modal.classList.add('active'); 
        });
    });


    closeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            modal.classList.remove('active');
        });
    });


    window.onclick = function(event) {
        if (event.target == modal) {
            modal.classList.remove('active');
        }
    }
});