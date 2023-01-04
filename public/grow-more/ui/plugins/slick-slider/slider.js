$(document).ready(function () {
    $('.slider').slick({
        centerMode: true,
        infinite: true,
        centerPadding: '60px',
        slidesToShow: 3,
        arrows: true,
        speed: 500,
        responsive: [{
                breakpoint: 1025,
                settings: {
                    centerMode: true,
                    centerPadding: '50px',
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 800,
                settings: {
                    centerMode: false,
                    centerPadding: '40px',
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 600,
                settings: {
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 1
                }
            }
        ]
    });
});