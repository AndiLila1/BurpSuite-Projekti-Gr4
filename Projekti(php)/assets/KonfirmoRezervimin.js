const konfirmoWrap = document.querySelector('.konfirmo-wrap');
const cmimiEUR = Number(konfirmoWrap?.dataset.cmimiEur || 0);
const needUsd = konfirmoWrap?.dataset.needUsd === '1';
const needGbp = konfirmoWrap?.dataset.needGbp === '1';

if (needUsd || needGbp) {
    fetch('https://api.exchangerate-api.com/v4/latest/EUR')
        .then(r => r.json())
        .then(data => {
            const rates = data.rates || {};

            if (needUsd) {
                const usdEl = document.getElementById('usd-val');
                if (usdEl && rates.USD) {
                    usdEl.innerHTML = '$' + Math.round(cmimiEUR * rates.USD).toLocaleString();
                }
            }

            if (needGbp) {
                const gbpEl = document.getElementById('gbp-val');
                if (gbpEl && rates.GBP) {
                    gbpEl.innerHTML = '&pound;' + Math.round(cmimiEUR * rates.GBP).toLocaleString();
                }
            }
        })
        .catch(() => {
            ['usd-val', 'gbp-val'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.innerHTML = '<span class="currency-unavailable">N/A</span>';
            });
        });
}

document.getElementById('form-konfirmo')?.addEventListener('submit', function() {
    const btn = document.getElementById('btn-konfirmo');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = 'Duke konfirmuar... <span class="loader"></span>';
    }
});
