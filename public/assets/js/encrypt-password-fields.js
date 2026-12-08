!function ($) {
    'use strict';
    $('#delete_form, .form-edit-add').submit(function(e){
        if(encryptFormFields($(this))) return true;
        e.preventDefault();
    });

    const encryptFormFields = ($form) => {
        $form.find(':input[type=password],:input[name=password_confirmation]').each(function(){
            var hash = LaravelEncrypt.encrypt($(this).val());
            $(this).val(hash);
        });
        return true;
    }

}.call(window, window.jQuery);