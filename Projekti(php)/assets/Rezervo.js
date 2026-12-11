let activeBrand = "";

function filterCars(brand) {
  const all = document.getElementsByClassName("car-gallery-container");
  const carsArray = Array.from(all);

  if (activeBrand === brand) {
    activeBrand = "";
    carsArray.forEach((carBox) => (carBox.style.display = "flex"));
  } else {
    activeBrand = brand;
    carsArray.forEach((carBox) => {
      if (carBox.getAttribute("data-brand") === brand) {
        carBox.style.display = "flex";
      } else {
        carBox.style.display = "none";
      }
    });
  }
}

const logos = document.getElementsByClassName("brand-logo");
Array.from(logos).forEach((logo) => {
  logo.addEventListener("click", () => {
    const brand = logo.getAttribute("data-brand");
    filterCars(brand);
  });
});

const photos = {
  cayenne: [
    "Photos/PORSCHE.png",
    "Photos/PORSCHE (2).png",
    "Photos/PORSCHE (3).png",
    "Photos/PORSCHE (4).png",
    "Photos/PORSCHE (5).png",
    "Photos/PORSCHE (6).png",
  ],
  s8: [
    "Photos/S8.png",
    "Photos/S8 (2).png",
    "Photos/S8 (3).png",
    "Photos/S8 (4).png",
    "Photos/S8 (5).png",
    "Photos/S8 (6).png",
  ],
  m760e: [
    "Photos/BMW.png",
    "Photos/BMW (2).png",
    "Photos/BMW (3).png",
    "Photos/BMW (4).png",
    "Photos/BMW (5).png",
    "Photos/BMW (6).png",
  ],
  s63: [
    "Photos/S63 BRABUS.png",
    "Photos/S63 BRABUS (2).png",
    "Photos/S63 BRABUS (3).png",
    "Photos/S63 BRABUS (4).png",
    "Photos/S63 BRABUS (5).png",
    "Photos/S63 BRABUS (6).png",
  ],
  g63: [
    "Photos/G63 NIGHT.png",
    "Photos/G63 NIGHT (2).png",
    "Photos/G63 NIGHT (3).png",
    "Photos/G63 NIGHT (4).png",
    "Photos/G63 NIGHT (5).png",
    "Photos/G63 NIGHT (6).png",
  ],
  gt63p: [
    "Photos/GT63 SE PREMI.png",
    "Photos/GT63 SE PREMI (2).png",
    "Photos/GT63 SE PREMI (3).png",
    "Photos/GT63 SE PREMI (4).png",
    "Photos/GT63 SE PREMI (5).png",
    "Photos/GT63 SE PREMI (6).png",
  ],
  gt63f1: [
    "Photos/GT63 SE F1.png",
    "Photos/GT63 SE F1 (2).png",
    "Photos/GT63 SE F1 (3).png",
    "Photos/GT63 SE F1 (4).png",
    "Photos/GT63 SE F1 (5).png",
    "Photos/GT63 SE F1 (6).png",
  ],
  rs6perf: [
    "Photos/RS6 GREY.png",
    "Photos/RS6 GREY (2).png",
    "Photos/RS6 GREY (3).png",
    "Photos/RS6 GREY (4).png",
    "Photos/RS6 GREY (5).png",
    "Photos/RS6 GREY (6).png",
  ],
  rs6btm: [
    "Photos/RS6 MATT.jpg",
    "Photos/RS6 MATT (2).jpg",
    "Photos/RS6 MATT (3).jpg",
    "Photos/RS6 MATT (4).jpg",
    "Photos/RS6 MATT (5).jpg",
    "Photos/RS6 MATT (6).jpg",
  ],
  ghost: [
    "Photos/RR GHOST.png",
    "Photos/RR GHOST (2).png",
    "Photos/RR GHOST (3).png",
    "Photos/RR GHOST (4).png",
    "Photos/RR GHOST (5).png",
    "Photos/RR GHOST (6).png",
  ],
  revuelto: [
    "Photos/LAMBO.png",
    "Photos/LAMBO (2).png",
    "Photos/LAMBO (3).png",
    "Photos/LAMBO (4).png",
    "Photos/LAMBO (5).png",
    "Photos/LAMBO (6).png",
  ],
  sf90: [
    "Photos/FERRARI.png",
    "Photos/FERRARI (2).png",
    "Photos/FERRARI (3).png",
    "Photos/FERRARI (4).png",
    "Photos/FERRARI (5).png",
    "Photos/FERRARI (6).png",
  ],
};

const index = {};
const carNames = Object.keys(photos);

document.addEventListener("DOMContentLoaded", () => {
  carNames.forEach((car) => {
    index[car] = 0;
    setMainImg(car, 0);
  });
});

function setMainImg(car, i) {
  const main = document.getElementById("mainPhoto-" + car);
  if (main) {
    main.src = photos[car][i];
  }

  const thumbContainer = document.getElementById("thumbs-" + car);
  if (thumbContainer) {
    const thumbs = thumbContainer.getElementsByTagName("img");
    Array.from(thumbs).forEach((thumb, j) => {
      thumb.classList.toggle("active", j === i);
    });
  }
}

function nextPhoto(car) {
  const total = photos[car].length;
  index[car] = (index[car] + 1) % total;
  setMainImg(car, index[car]);
}

function prevPhoto(car) {
  const total = photos[car].length;
  index[car] = (index[car] - 1 + total) % total;
  setMainImg(car, index[car]);
}

function jumpPhoto(car, i) {
  index[car] = i;
  setMainImg(car, i);
}
