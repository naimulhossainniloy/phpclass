<script>
const slides = document.querySelectorAll('.slide');
const pills = document.querySelectorAll('.pill');
const current = document.getElementById('cur');
const duration = 5000;
let index = 0;
let timer;

function goTo(nextIndex) {
    if (slides.length === 0) return;

    slides.forEach((slide) => slide.classList.remove('active'));
    pills.forEach((pill) => pill.classList.remove('active'));

    index = (nextIndex + slides.length) % slides.length;
    slides[index].classList.add('active');

    const pill = pills[index];
    if (pill) {
        pill.style.setProperty('--pill-duration', `${duration}ms`);
        void pill.offsetWidth;
        pill.classList.add('active');
    }

    if (current) {
        current.textContent = String(index + 1).padStart(2, '0');
    }
}

function startAuto() {
    clearInterval(timer);
    timer = setInterval(() => goTo(index + 1), duration);
}

goTo(0);
startAuto();
</script>