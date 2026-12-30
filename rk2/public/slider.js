const slides = document.querySelectorAll('.slide');
if (slides.length) {
    let index = 0;
    let timer;
    const play = document.querySelector('#play');

    function change(step) {
        slides[index].hidden = true;
        index = (index + step + slides.length) % slides.length;
        slides[index].hidden = false;
    }

    function toggle() {
        if (timer) {
            clearInterval(timer);
            timer = null;
            play.textContent = '▶';
            play.setAttribute('aria-label', 'Запустить');
        } else {
            timer = setInterval(() => change(1), 5000);
            play.textContent = 'Ⅱ';
            play.setAttribute('aria-label', 'Пауза');
        }
    }

    document.querySelector('#prev').onclick = () => change(-1);
    document.querySelector('#next').onclick = () => change(1);
    play.onclick = toggle;
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
        play.textContent = '▶';
        play.setAttribute('aria-label', 'Запустить');
    } else {
        toggle();
    }
}
