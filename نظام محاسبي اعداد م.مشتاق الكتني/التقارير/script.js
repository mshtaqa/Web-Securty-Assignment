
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
    window.open('newBill.html','ExchCurrency','width=70%,top=50px,left=0,margin=auto');
}



function popOpen(){
    ppp.classList.add("open-popup");
}
function closep(){
    ppp.classList.remove("open-popup");
}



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




$(function() {
    var Accordion = function(el, multiple) {
      this.el = el || {};
      this.multiple = multiple || false;
  
      var links = this.el.find('.link');
      links.on('click', {el: this.el, multiple: this.multiple}, this.dropdown)
    }
  
    Accordion.prototype.dropdown = function(e) {
      var $el = e.data.el;
        $this = $(this),
        $next = $this.next();
  
      $next.slideToggle();
      $this.parent().toggleClass('open');
  
      if (!e.data.multiple) {
        $el.find('.submenu').not($next).slideUp().parent().removeClass('open');
      };
    } 
  
    var accordion = new Accordion($('#accordion'), false);
  });

