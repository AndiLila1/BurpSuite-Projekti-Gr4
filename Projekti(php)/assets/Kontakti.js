function kontrolloFormen() {
    const emri = document.getElementById("emri");
    const mbiemri = document.getElementById("mbiemri");
    const telefoni = document.getElementById("telefoni");
    const mesazhi = document.getElementById("mesazhi");


    let validEmri = true;
    let validMbiemri = true;
    let validTelefoni = true;

     const shkronjat = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz";
     const numrat = "0123456789";
     
     
     function eshteVetemShkronja(text) {
        for (let i = 0; i < text.length; i++) {
            if (!shkronjat.includes(text[i])) return false;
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

    if (!mesazhi.value.trim()) {
    mesazhi.style.border = "2px solid red";
    mesazhi.placeholder = "Shkruaj mesazhin";
    valid = false;
   } else {
    mesazhi.style.border = "1px solid rgba(203, 160, 70, 1)";
   }
    
}
$(document).ready(function () {
    $("#left1").slideDown(1000);
    $("#right1").slideDown(1000);
});