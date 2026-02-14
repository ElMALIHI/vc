var randnumb = Math.floor(Math.random() * 20);

var images = ["city1.jpg", "city2.jpg", "city3.jpg", "city4.jpg", "city5.jpg", "city6.jpg", "city7.jpg", "city8.jpg", "city9.jpg", "city10.jpg", "city11.jpg", "city12.jpg", "city13.jpg", "city14.jpg", "city15.jpg", "city16.jpg", "city17.jpg", "city18.jpg", "city19.jpg", "city20.jpg"];
$(function () {

    $("#indbgr").css("background-image", "url(assets/img/" + images[randnumb] + ")");
    setInterval(function () {
		randnumb = Math.floor(Math.random() * 20);

        $("#indbgr").css("background-image", "url(assets/img/" + images[randnumb] + ")");
                
    }, 6500);
});

window.onerror = function(message, url, lineNumber) {  
    return true;
};

$(document).ready(function() {
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('.go-top').fadeIn();
        } else {
            $('.go-top').fadeOut();
        }
    });

    $('.go-top').click(function() {
        $('#back-to-top').tooltip('hide');
        $('body,html').animate({
            scrollTop: 0
        }, 800);
        return false;
    });

    $('.go-top').tooltip('show');

    $('[data-toggle="tooltip"]').tooltip();
    
    $('.carousel').carousel({
        wrap: false
    });
    
});