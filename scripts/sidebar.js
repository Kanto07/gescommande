// Ajouter active class
const sidebar = document.getElementById('mySidebar');
const links = sidebar.getElementsByTagName('a');
for (let i = 0; i < links.length; i++) {
    if (links[i].href === window.location.href) {
        links[i].classList.add('active');
    } else {
        links[i].classList.remove('active');
    }
}
