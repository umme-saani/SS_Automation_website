!function ($) {
    'use strict';

    if($('form[name="get_in_touch"],form[name="contact_us"]').length){
        $('form[name="get_in_touch"],form[name="contact_us"]').submit(function(){
            if(validateLeadGen($(this))){
                var that = this;
                //ajax call
                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function (resp) {
                        console.log(resp);
                        that.reset();
                        $.notify(resp.message,{autoHide: true,className:"success"});
                    },
                    error: function (request, status, error) {
                        console.log(request.responseJSON.message);
                        //console.log(error);
                        $.notify(error+' - '+request.responseJSON.message,{autoHide: true,className:"error"});
                    }
                });
            }
            return false;
        });
    }

    var hasError = false,
    setError = function($inputElement){
        hasError = true;
        $inputElement.addClass('error');
        $inputElement.focus();
        $.notify('Please enter a valid ' + $inputElement.attr('placeholder'),{autoHide: true,className:"error"});
        //alert('Please enter a valid ' + $inputElement.prev('label').text());
    },
    validateLeadGen = function($formElement){
        var nameOnly = /^[a-zA-Z\s]*$/;
        var emailOnly = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        var mobileOnly = /^\d{10}$/;

        hasError = false;
        $formElement.find('input,textarea').removeClass('error');

        $formElement.find('input').each(function(){

            if($(this).hasClass('required')){
                if( $(this).hasClass('name') && ($(this).val() == '' || !nameOnly.test($(this).val())) ){
                    setError($(this));
                }

                if($(this).hasClass('email') && ($(this).val() == '' || !$(this).val().match(emailOnly)) ){
                    setError($(this));
                }

                if($(this).hasClass('mobile') && ($(this).val() == '' || !$(this).val().match(mobileOnly)) ){
                    setError($(this));
                }

                if( $(this).hasClass('address') && ($(this).val() == '') ){
                    setError($(this));
                }
            }

        });

        $formElement.find('textarea').each(function(){

            if($(this).val() == '' && $(this).hasClass('required')){
                setError($(this));
            }

        });

        return !hasError;
    };


}.call(window, window.jQuery);