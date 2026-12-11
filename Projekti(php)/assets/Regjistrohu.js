function kontrolloFormen() {
const emri = document.getElementById("emri");
const mbiemri = document.getElementById("mbiemri");
const pass = document.getElementById("password");
const confirmPass = document.getElementById("confirmPassword");
const qyteti = document.getElementById("Qyteti");
const telefoni = document.getElementById("telefoni");

const shkronjat = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz";
const numrat = "0123456789";
const simbolet = "!@#$%^&*()_+-={}[]|\\:;\"'<>,.?/~`"; 

let validEmri = true;
let validMbiemri = true;
let validPass = true;
let validQyteti = true;
let validTelefoni = true;

function eshteVetemShkronja(text) {
for (let i = 0; i < text.length; i++) {
if (!shkronjat.includes(text[i])) return false;
}
return true;
}

function eshteVetemShkronjaDheNumra(text) {
for (let i = 0; i < text.length; i++) {
if (!shkronjat.includes(text[i]) && !numrat.includes(text[i])) return false;
if (simbolet.includes(text[i])) return false; 
}
return true;
}
function eshteNumriTelefonit(text) {
if (!text[0].includes("+")) return false;
for (let i = 1; i < text.length; i++) {
if (!numrat.includes(text[i])) return false;
}
return true;
}

if (!emri.value) {
validEmri = false;
emri.placeholder = "Shkruaj emrin";
emri.style.border = "2px solid red";
} else if (!eshteVetemShkronja(emri.value)) {
validEmri = false;
emri.value = "";
emri.placeholder = "Nuk lejohen numrat ose simbolet";
emri.style.border = "2px solid red";
} else {
emri.placeholder = "Emri";
emri.style.border = "1px solid rgba(203, 160, 70, 1)";
}
if (!mbiemri.value) {
validMbiemri = false;
mbiemri.placeholder = "Shkruaj mbiemri";
mbiemri.style.border = "2px solid red";
} else if (!eshteVetemShkronja(mbiemri.value)) {
validMbiemri = false;
mbiemri.value = "";
mbiemri.placeholder = "Nuk lejohen numrat ose simbolet";
mbiemri.style.border = "2px solid red";
} else {
mbiemri.placeholder = "Mbiemri";
mbiemri.style.border = "1px solid rgba(203, 160, 70, 1)";
}
if (!pass.value || !confirmPass.value) {
validPass = false;
pass.placeholder = "Fjalëkalimi";
confirmPass.placeholder = "Konfirmo fjalëkalimin";
pass.style.border = "2px solid red";
confirmPass.style.border = "2px solid red";
} else if (!eshteVetemShkronjaDheNumra(pass.value)) {
validPass = false;
pass.value = "";
confirmPass.value = "";
pass.placeholder = "Vetëm shkronja dhe numra lejohen";
confirmPass.placeholder = "Konfirmo fjalëkalimin";
pass.style.border = "2px solid red";
confirmPass.style.border = "2px solid red";
} else if (pass.value !== confirmPass.value) {
validPass = false;
pass.value = "";
confirmPass.value = "";
pass.placeholder = "Fjalëkalimi nuk përputhet";
confirmPass.placeholder = "Konfirmo saktë fjalëkalimin";
pass.style.border = "2px solid red";
confirmPass.style.border = "2px solid red";
} else {
pass.placeholder = "Fjalëkalimi";
confirmPass.placeholder = "Konfirmo fjalëkalimin";
pass.style.border = "1px solid rgba(203, 160, 70, 1)";
confirmPass.style.border = "1px solid rgba(203, 160, 70, 1)";
}


if (!qyteti.value) {
validQyteti = false;
qyteti.placeholder = "Shkruaj qytetin";
qyteti.style.border = "2px solid red";
} else if (!eshteVetemShkronja(qyteti.value)) {
validQyteti = false;
qyteti.value = "";
qyteti.placeholder = "Vetëm shkronja lejohen";
qyteti.style.border = "2px solid red";
} else {
qyteti.style.border = "1px solid rgba(203, 160, 70, 1)";
}
if (!telefoni.value) {
validTelefoni = false;
telefoni.placeholder = "Shkruaj numrin";
telefoni.style.border = "2px solid red";
} else if (!eshteNumriTelefonit(telefoni.value)) {
validTelefoni = false;
telefoni.value = "";
telefoni.placeholder = "Numri duhet të fillojë me + dhe vetëm numra";
telefoni.style.border = "2px solid red";
} else {
telefoni.style.border = "1px solid rgba(203, 160, 70, 1)";
}

if (validEmri && validMbiemri && validPass && validQyteti && validTelefoni) {
window.location.href = "Kyqu.html";
}


}

function setupLicensePreview() {
    const fileInput = document.getElementById('fileInput');
    const previewWrapper = document.getElementById('licensePreviewWrapper');
    const previewImg = document.getElementById('licensePreview');
    const removeButton = document.getElementById('removeLicense');
    const uploadingIndicator = document.getElementById('uploadingIndicator');
    const ngarkoButton = document.getElementById('image3');

    if (!fileInput || !previewWrapper || !previewImg) {
        return;
    }

    fileInput.addEventListener('change', function () {
        const file = fileInput.files[0];
        if (!file) {
            previewWrapper.hidden = true;
            previewImg.hidden = true;
            uploadingIndicator.hidden = true;
            previewImg.src = '';
            if (removeButton) removeButton.hidden = true;
            return;
        }

        uploadingIndicator.hidden = false;
        if (removeButton) removeButton.hidden = false;
        ngarkoButton.disabled = true;

        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            alert('Lejohet vetëm JPG/PNG.');
            fileInput.value = '';
            previewWrapper.hidden = true;
            previewImg.hidden = true;
            uploadingIndicator.hidden = true;
            previewImg.src = '';
            if (removeButton) removeButton.hidden = true;
            ngarkoButton.disabled = false;
            return;
        }

        const reader = new FileReader();
        reader.onload = function (event) {
            previewImg.src = event.target.result;
            previewImg.hidden = false;
            previewWrapper.hidden = false;
            uploadingIndicator.hidden = true;
            ngarkoButton.disabled = false;
        };
        reader.readAsDataURL(file);
    });

    if (removeButton) {
        removeButton.addEventListener('click', function () {
            fileInput.value = '';
            previewWrapper.hidden = true;
            previewImg.hidden = true;
            uploadingIndicator.hidden = true;
            previewImg.src = '';
            removeButton.hidden = true;
            ngarkoButton.disabled = false;
        });
    }
}

$(document).ready(function () {
$("#cointainer1").slideDown(800);
$("#cointainer2").slideDown(1000);
    setupLicensePreview();
});