const dataPranimit = document.querySelector('input[name="data_pranimit"]');
const oraPranimit = document.querySelector('input[name="ora_pranimit"]');
const dataDorezimit = document.querySelector('input[name="data_dorezimit"]');
const oraDorezimit = document.querySelector('input[name="ora_dorezimit"]');

const dataSot = document.getElementById('data-sot').value;
const oraTani = document.getElementById('ora-tani').value;

dataPranimit.addEventListener('change', function() {
    if (this.value === dataSot) {
        oraPranimit.min = oraTani;
        if (oraPranimit.value && oraPranimit.value < oraTani) {
            oraPranimit.value = oraTani;
        }
    } else {
        oraPranimit.min = "";
    }

    updateMinimumDorezimi();
});

oraPranimit.addEventListener('change', function() {
    updateMinimumDorezimi();
});

dataDorezimit.addEventListener('change', function() {
    updateOraDorezimit();
});

oraDorezimit.addEventListener('change', function() {
    updateOraDorezimit();
});

function pad(num) {
    return String(num).padStart(2, '0');
}

function formatDate(date) {
    return date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate());
}

function formatTime(date) {
    return pad(date.getHours()) + ':' + pad(date.getMinutes());
}

function getMinimumDorezimi() {
    if (!dataPranimit.value || !oraPranimit.value) {
        return null;
    }

    const minimum = new Date(dataPranimit.value + 'T' + oraPranimit.value);
    if (Number.isNaN(minimum.getTime())) {
        return null;
    }

    minimum.setHours(minimum.getHours() + 24);
    return minimum;
}

function updateMinimumDorezimi() {
    const minimum = getMinimumDorezimi();

    if (!minimum) {
        dataDorezimit.min = dataPranimit.value || dataSot;
        oraDorezimit.min = "";
        return;
    }

    const minDate = formatDate(minimum);
    dataDorezimit.min = minDate;

    if (!dataDorezimit.value || dataDorezimit.value < minDate) {
        dataDorezimit.value = minDate;
    }

    updateOraDorezimit();
}

function updateOraDorezimit() {
    const minimum = getMinimumDorezimi();

    if (!minimum || !dataDorezimit.value) {
        oraDorezimit.min = "";
        return;
    }

    const minDate = formatDate(minimum);
    const minTime = formatTime(minimum);

    if (dataDorezimit.value === minDate) {
        oraDorezimit.min = minTime;
        if (!oraDorezimit.value || oraDorezimit.value < minTime) {
            oraDorezimit.value = minTime;
        }
    } else {
        oraDorezimit.min = "";
    }
}
