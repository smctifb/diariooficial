$(document).ready(function() {
    var sigTrigger = localStorage.getItem('sigTrigger');
    if (typeof sigTrigger === 'undefined' || sigTrigger === null) {
        sigTrigger = '';
    }else{
        sigTrigger = JSON.parse(sigTrigger);
        if(sigTrigger.isRedirect === true){
            sigTrigger.isRedirect = false;
            localStorage.setItem('sigTrigger', JSON.stringify(sigTrigger));
            setTimeout(function(){
                window.location.href = sigTrigger.url;
            }, 1200);
        }
    }
});
