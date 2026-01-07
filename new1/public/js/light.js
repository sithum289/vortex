const modeBtn = document.getElementById('modebtn');
const moon = document.getElementById('moon');
const sun = document.getElementById('sun');

let isDark = localStorage.getItem('theme') === 'dark';


if (isDark) {
    document.body.classList.add('dark');
    moon.style.display = 'none';
    sun.style.display = 'inline';
} else {
    document.body.classList.remove('dark');
    moon.style.display = 'inline';
    sun.style.display = 'none';
}

modeBtn.addEventListener('click', () => {
    isDark = !isDark;
    if (isDark) {
        document.body.classList.add('dark');
        moon.style.display = 'none';
        sun.style.display = 'inline';
        localStorage.setItem('theme', 'dark');
    } else {
        document.body.classList.remove('dark');
        moon.style.display = 'inline';
        sun.style.display = 'none';
        localStorage.setItem('theme', 'light');
    }
});
