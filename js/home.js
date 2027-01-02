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

const flavours = [...document.querySelectorAll('[data-flavour]')];
const dessert = document.querySelector('#dessert');
let current = 0;
function showFlavour(index) {
    current = (index + flavours.length) % flavours.length;
    const selected = flavours[current];
    const caption = selected.textContent + ' Kulfi';
    dessert.src = 'images/main-images/' + selected.dataset.flavour + '.webp';
    dessert.alt = 'Ladachi ' + caption + ' on a gold platter';
    document.querySelector('#caption').textContent = caption;
    flavours.forEach(button => button.setAttribute('aria-pressed', String(button === selected)));
}
flavours.forEach((button, index) => button.onclick = () => showFlavour(index));
document.querySelectorAll('[data-step]').forEach(button => {
    button.onclick = () => showFlavour(current + Number(button.dataset.step));
});
const filters = document.querySelectorAll('[data-filter]');
filters.forEach(button => {
    button.onclick = () => {
        const chosen = button.dataset.filter;
        filters.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
        document.querySelectorAll('[data-category]').forEach(section => {
            section.hidden = chosen !== 'all' && chosen !== section.dataset.category;
        });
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
