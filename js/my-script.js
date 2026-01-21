
//Sticky Nav

$(document).on('scroll', function(){
   if($(this).scrollTop()>150){
       $('.main-header').addClass('sticky');
   }
    
    else{
        $('.main-header').removeClass('sticky');
    }
});

//ScrollTop
$(document).on('click','#scrollToTop',function(){
   $('html,body').animate({scrollTop:0},600); 
    return false;
});

//Hide&Show
$(document).scroll(function(){
    var scrollPos = $(this).scrollTop();
    if(scrollPos < 200){
        $('#scrollToTop').addClass('hide');
    }
    else{
       $('#scrollToTop').removeClass('hide'); 
    }
});


