$(document).ready(function() {
    $('body').on('touchstart click', '#app-language-select .lang-selector__item', function(e) {
        var tmp = $(e.currentTarget).find('input[name="use-only-language"]').first()?.val();
        if(typeof tmp != 'undefined' && tmp !==null){
            $.ajax({
                type: "POST",
                dataType: "json",
                url: window.location.origin+'/settings/',
                data: {"use-only-language" : tmp}
            }).done(function(resp) {
                if(resp == 'language-was-successfully-changed'){
                    window.location.href=window.location.href.replace(/#$/, '');
                    window.location.replace(window.location.pathname);
                    window.location = document.URL.replace(/#$/, '');
                    window.location.href=window.location.search.replace(/#$/, '');
                }
            });
        }
    });
});