const slider = document.getElementById("slider");

if (slider && slider.children.length > 0) {
    let currentIndex = 0;
    const slideCount = slider.children.length;
    let isTouching = false;

    const goToSlide = (index) => {
        currentIndex = (index + slideCount) % slideCount;
        slider.scrollTo({
            left: currentIndex * slider.offsetWidth,
            behavior: "smooth"
        });
    };

    window.moveSlide = (step) => {
        goToSlide(currentIndex + step);
    };

    setInterval(() => {
        if (!isTouching) {
            goToSlide(currentIndex + 1);
        }
    }, 5000);

    slider.addEventListener("touchstart", () => {
        isTouching = true;
    }, { passive: true });

    slider.addEventListener("touchend", () => {
        isTouching = false;
        currentIndex = Math.round(slider.scrollLeft / slider.offsetWidth);
    }, { passive: true });

    slider.addEventListener("scroll", () => {
        if (!isTouching) {
            currentIndex = Math.round(slider.scrollLeft / slider.offsetWidth);
        }
    });
}
