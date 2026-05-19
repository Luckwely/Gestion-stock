
let updateForm = document.querySelector('.update-product-container');

document.getElementById('update').addEventListener('click', ()=> {
   
   updateForm.classList.toggle('active');
});

document.querySelector('.close-update-btn').addEventListener('click', ()=> {
   
   updateForm.classList.remove('active');
});