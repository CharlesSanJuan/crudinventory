document.addEventListener('DOMContentLoaded', function() {
    var indicators = document.querySelectorAll('.gallery-indicator');
    var carousel = document.getElementById('imageSlider');
    carousel.addEventListener('slide.bs.carousel', function (e) {
        indicators.forEach(function(ind, idx) {
            ind.classList.toggle('active', idx === e.to);
        });
    });
    indicators[0].classList.add('active');
});
