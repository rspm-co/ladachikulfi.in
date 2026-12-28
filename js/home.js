const toggle = document.querySelector('#toggle');
const links = document.querySelector('#links');
function menu(open) {
    links.classList.toggle('open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.textContent = open ? '×' : '☰';
}
toggle.onclick = () => menu(!links.classList.contains('open'));
links.onclick = () => menu(false);
document.addEventListener('keydown', event => {
    if (event.key === 'Escape') menu(false);
});

const slides = [
    ['red-peru.webp', 'Red Peru Kulfi', 'Ladachi Red Peru kulfi with pink guava on a gold platter'],
    ['ice2.png', 'Ice Cream Cone', 'Pink ice cream in a waffle cone']
];
let current = 0;
const dessert = document.querySelector('#dessert');
document.querySelectorAll('[data-step]').forEach(button => {
    button.onclick = () => {
        current = (current + Number(button.dataset.step) + slides.length) % slides.length;
        const [file, title, alt] = slides[current];
        dessert.src = 'images/main-images/' + file;
        dessert.alt = alt;
        document.querySelector('#caption').textContent = title;
    };
});

const enquiry = document.querySelector('#enquiry');
const photo = document.querySelector('#photo');
if (typeof enquiry.showModal === 'function') {
    document.querySelectorAll('[data-enquire], .tile').forEach(link => {
        link.onclick = event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey) return;
            event.preventDefault();
            menu(false);
            const preview = link.querySelector('img');
            if (preview) {
                const image = photo.querySelector('img');
                image.src = preview.src;
                image.alt = preview.alt;
                photo.showModal();
            } else {
                enquiry.showModal();
            }
        };
    });
    document.querySelectorAll('.close').forEach(button => {
        button.onclick = () => button.closest('dialog').close();
    });
}
