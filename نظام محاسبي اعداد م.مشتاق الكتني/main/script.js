
// القائمة الجانبية
const toggleButton = document.getElementById('toggle-button');
const sidebar = document.getElementById('sidebar');
toggleButton.addEventListener('click', () => {
    sidebar.classList.toggle('hidden');
});
document.addEventListener('click', (event) => {
    if (event.target !== toggleButton && event.target !== sidebar) {
        sidebar.classList.add('hidden');
    }
});
function Add(){
    window.open('newSnd/sndNew.html','ExchCurrency','width=70%,top=50px,left=0,margin=auto');
}function popOpen(){
    ppp.classList.add("open-popup");
}
function closep(){
    ppp.classList.remove("open-popup");
}


// function addsnd(){
//     ppp.classList.add("open-popup");
// }
// function closep(){
//     ppp.classList.remove("open-popup");
// }

// function popOpen(){
//     ppp.classList.add("open-popup");
// }
// function closep(){
//     ppp.classList.remove("open-popup");
// }

// closeButton.addEventListener('click', () => {
//     sidebar.classList.add('hidden');
// });

// document.addEventListener('click', (event) => {
//     if (!sidebar.contains(event.target) && event.target !== toggleButton) {
//         sidebar.classList.add('hidden');
//     }
// });





// const toggleButton = document.getElementById('toggle-button');
// const sidebar = document.getElementById('sidebar');

// toggleButton.addEventListener('click', () => {
//     sidebar.classList.toggle('hidden');
// });

// sidebar.addEventListener('click', (event) => {
//     if (event.target !== toggleButton && event.target !== sidebar) {
//         sidebar.classList.add('hidden');
//     }
// });






