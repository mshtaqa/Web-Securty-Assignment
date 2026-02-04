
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
