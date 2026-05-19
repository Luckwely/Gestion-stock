    let menu = document.getElementById('menu');
    let close = document.getElementById('close-btn');
    let list = document.querySelector('.aside-list');

    menu.addEventListener('click', () => {
        console.log("Menu clicked!");
      list.classList.add('active-menu');
    });

    close.addEventListener('click', ()=> {
        list.classList.remove('active-menu');
    });