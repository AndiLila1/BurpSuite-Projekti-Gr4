const photosDataEl = document.getElementById('photos-data');
const photosData = JSON.parse(photosDataEl?.textContent || '{}');
const idx = {};

Object.keys(photosData).forEach(key => {
    idx[key] = 0;
    setMainImg(key, 0);
});

function setMainImg(car, i) {
    const main = document.getElementById('mainPhoto-' + car);
    if (main && photosData[car]) main.src = photosData[car][i];

    const thumbs = document.querySelectorAll('#thumbs-' + car + ' img');
    thumbs.forEach((thumb, index) => thumb.classList.toggle('active', index === i));
}

function nextPhoto(car) {
    if (!photosData[car]) return;
    const total = photosData[car].length;
    idx[car] = (idx[car] + 1) % total;
    setMainImg(car, idx[car]);
}

function prevPhoto(car) {
    if (!photosData[car]) return;
    const total = photosData[car].length;
    idx[car] = (idx[car] - 1 + total) % total;
    setMainImg(car, idx[car]);
}

function jumpPhoto(car, i) {
    if (!photosData[car]) return;
    idx[car] = i;
    setMainImg(car, i);
}

let activeBrand = document.querySelector('.cars-section')?.dataset.activeBrand || '';

function filterBrand(brand) {
    const url = new URL(window.location.href);
    if (activeBrand === brand) {
        activeBrand = '';
        url.searchParams.delete('brand');
    } else {
        activeBrand = brand;
        url.searchParams.set('brand', brand);
    }
    window.location.href = url.toString();
}

function rezervoVetura(vetura_id, emri, cmimi) {
    document.cookie = 'makina_fundit=' + encodeURIComponent(emri) + '; max-age=2592000; path=/';
    document.cookie = 'makina_cmimi=' + encodeURIComponent(cmimi) + '; max-age=2592000; path=/';
    document.cookie = 'makina_vetura_id=' + vetura_id + '; max-age=2592000; path=/';
    document.cookie = 'rezervim_me_oferte=; max-age=0; path=/';
    document.cookie = 'oferta_ditet=; max-age=0; path=/';
    document.cookie = 'oferta_cmimi_total=; max-age=0; path=/';
    document.cookie = 'oferta_periudha=; max-age=0; path=/';

    fetch('ajax/kontroll_sesion.php')
        .then(response => response.json())
        .then(data => {
            if (data.has_dates) {
                window.location.href = 'KonfirmoRezervimin.php';
            } else {
                showMsg('Ploteso daten dhe lokacionin ne faqen kryesore fillimisht!', '#CBA046');
                setTimeout(() => window.location.href = 'index.php', 2000);
            }
        })
        .catch(() => {
            window.location.href = 'KonfirmoRezervimin.php';
        });
}

function showMsg(text, color) {
    const el = document.getElementById('ajax-msg');
    if (!el) return;

    el.textContent = text;
    el.style.background = color === '#CBA046' ? 'rgba(203,160,70,0.15)' : 'rgba(0,200,0,0.1)';
    el.style.border = '1px solid ' + color;
    el.style.color = color;
    el.style.display = 'block';
    setTimeout(() => el.style.display = 'none', 3000);
}
