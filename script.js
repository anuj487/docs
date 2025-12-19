// Select the navbar
const navbar = document.querySelector('.main-nav');

window.addEventListener('scroll', () => {
    if (window.scrollY > 100) {
        navbar.classList.add('sticky');
    } else {
        navbar.classList.remove('sticky');
    }
});


 window.addEventListener("load", () => {
    document.body.classList.add("page-loaded");
 });
  


