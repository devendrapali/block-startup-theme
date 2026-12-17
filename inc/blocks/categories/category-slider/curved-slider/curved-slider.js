gsap.registerPlugin(Flip);

let wheel = document.querySelector(".wheel"),
  images = gsap.utils.toArray(".wheel__card"),
  cards = gsap.utils.toArray(".wheel__card"),
  header = document.querySelector(".curved-header"),
  currentCard;

// gsap.to(".arrow", { y: 5, ease: "power1.inOut", repeat: -1, yoyo: true });

function setup() {
  const gap = 110;
  const cardWidth = images[0].offsetWidth;
  const totalCards = images.length;
  const circumference = totalCards * (cardWidth + gap);
  const radius = circumference / (2 * Math.PI);
  gsap.set(wheel, { width: radius * 2, height: radius * 2 });

  const center = radius;
  const slice = 360 / totalCards;
  const DEG2RAD = Math.PI / 180;

  gsap.set(images, {
    x: (i) => center + radius * Math.sin(i * slice * DEG2RAD),
    y: (i) => center - radius * Math.cos(i * slice * DEG2RAD),
    rotation: (i) => i * slice,
    xPercent: -50,
    yPercent: -50,
  });
}
setup();
window.addEventListener("resize", setup);

// cards.forEach(card => card.addEventListener("click", onClickCard));
header.addEventListener("click", closeCurrentCard);

function closeCurrentCard() {
  if (currentCard) {
    let img = header.querySelector("img"),
      state = Flip.getState(img);
    currentCard.appendChild(img);
    Flip.from(state, { ease: "power1.inOut", scale: true });
    currentCard = null;
  }
}

function onClickCard(e) {
  let card = e.currentTarget,
    image = card.querySelector("img");
  if (card !== currentCard) {
    closeCurrentCard();
    currentCard = card;
    let state = Flip.getState(image);
    header.appendChild(image);
    Flip.from(state, {
      duration: 0.6,
      scale: true,
      ease: "power1.inOut",
    });
  } else {
    closeCurrentCard();
  }
}

// --- Manual rotation and active card tracking ---
let currentRotation = 0;
const rotationStep = 360 / images.length;
let activeIndex = 0;

const prevBtn = document.querySelector(".wheel-btn.prev");
const nextBtn = document.querySelector(".wheel-btn.next");

prevBtn.addEventListener("click", () => rotateWheel(-1));
nextBtn.addEventListener("click", () => rotateWheel(1));

updateActiveCard();

function rotateWheel(direction) {
  activeIndex += direction;

  if (activeIndex >= images.length) activeIndex = 0;
  if (activeIndex < 0) activeIndex = images.length - 1;

  currentRotation = -rotationStep * activeIndex;

  gsap.to(wheel, {
    rotation: currentRotation,
    duration: 1,
    ease: "power2.inOut",
    onUpdate: updateActiveCard,
    onComplete: updateActiveCard,
  });
}

// --- Update active card visually ---
function updateActiveCard() {
  const slice = 360 / images.length;
  let normalizedRotation = ((currentRotation % 360) + 360) % 360;

  let closestIndex = 0;
  let closestDiff = 9999;

  images.forEach((card, i) => {
    let cardAngle = (i * slice + normalizedRotation) % 360;
    if (cardAngle < 0) cardAngle += 360;

    let diff = Math.min(cardAngle, 360 - cardAngle);
    if (diff < closestDiff) {
      closestDiff = diff;
      closestIndex = i;
    }
  });
  images.forEach((card, i) => {
    card.classList.toggle("site-curved-active", i === closestIndex);
  });
}
