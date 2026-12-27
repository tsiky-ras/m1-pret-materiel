const html = document.documentElement;
const bouton = document.getElementById('btn-theme');

bouton.addEventListener('click', () => {    
    const theme = html.getAttribute('data-bs-theme');
    let nouveauTheme;
    if (theme === 'dark') {
        nouveauTheme = 'light';
    } else {
        nouveauTheme = 'dark';
    }
    html.setAttribute('data-bs-theme', nouveauTheme);
    bouton.textContent = nouveauTheme === 'dark' ? 'Passer en mode clair' : 'Passer en mode sombre';
});