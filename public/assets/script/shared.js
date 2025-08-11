$(document).ready(function(){
    $('.cancel').click(function(){
        $('#offcanvas').removeClass('animate__slideInRight').addClass('animate__slideOutRight');
        $("#offcanvas").one('animationend', function() {
            $(this).addClass("d-none").removeClass("animate__animated animate__slideOutRight");
          });
    });

    $('.menuBtn').click(function(){
        $('#offcanvas').removeClass('animate__slideOutRight');
        $('#offcanvas').addClass('animate__animated animate__slideInRight');
        $('#offcanvas').removeClass('d-none');
       

    });

    

    $(".alert").fadeTo(3000, 0).slideUp(500, function () {
        $(this).remove();
    });
    
      
});