
const users = [
    { email: "test@gmail.com", active: true },
    { email: "demo@yahoo.com", active: false }
];

const appConfig = {
    appName: "Rent a Car Luxury",
    year: new Date().getFullYear()
};

function isValidEmail(email) {
    return email.includes("@") && email.length > 5;
}

function kyqu() {
    const email = document.getElementById("emailInput").value.trim();

    if (email === "") {
        alert("Ju lutem shkruani email-in.");
        return;
    }

    if (!isValidEmail(email)) {
        alert("Ju lutem shkruani një email valid.");
        return;
    }

   
    const foundUser = users.filter(user => user.email === email);

    if (foundUser.length === 0) {
        alert("Ky email nuk ekziston në sistem.");
        return;
    }

    
    const domain = email.split("@")[1];

    alert(`Kyçja u krye me sukses!\nDomain: ${domain}`);
}

const modal = document.getElementById("resetModal");
const btnForgot = document.querySelector(".forgot");
const btnClose = document.querySelector(".close");
const btnSend = document.getElementById("sendReset");

btnForgot.addEventListener("click", function (e) {
    e.preventDefault();
    $("#resetModal").fadeIn(); 
});

btnClose.addEventListener("click", function () {
    $("#resetModal").fadeOut();
});

window.addEventListener("click", function (e) {
    if (e.target === modal) {
        $("#resetModal").fadeOut();
    }
});


btnSend.addEventListener("click", function () {
    const email = document.getElementById("resetEmail").value.trim();

    if (email === "") {
        alert("Ju lutem shkruani email-in!");
        return;
    }

    if (!isValidEmail(email)) {
        alert("Email jo valid!");
        return;
    }

    const emails = users.map(user => user.email);

   
    setTimeout(() => {
        if (emails.includes(email)) {
            alert("Instruksionet janë dërguar në email.");
        } else {
            alert("Nëse ekziston një llogari, instruksionet do të dërgohen.");
        }

        $("#resetModal").slideUp();
    }, 1000);
});


const activeUsers = users.reduce((total, user) => {
    return user.active ? total + 1 : total;
}, 0);

console.log("Programi u ngarkua");
console.log("Usera aktiv:", activeUsers);
