
// Cookie helper functions
function setCookie(name, value, days) {
    var expires = "";
    if (days) {
        var date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + (value || "") + expires + "; path=/";
}

function getCookie(name) {
    var nameEQ = name + "=";
    var ca = document.cookie.split(';');
    for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}

function deleteCookie(name) {
    document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:01 GMT; path=/';
}

jQuery(document).ready(function ($) {
    // Respect global enabled flag passed from PHP
    if (typeof adminInfoModal !== 'undefined' && adminInfoModal.enabled !== '1') {
        return; // modal disabled globally
    }

    // Check if the modal has already been accepted via cookie
    if (getCookie('admin_info_modal_accepted') !== 'true') {
        $('#admin-info-modal').css({'display': 'flex','align-items': 'center','justify-content': 'center'}).hide().fadeIn();
    }

    $('#aim-close').on('click', function () {
        $('#admin-info-modal').fadeOut();
        // Set cookie to prevent showing again for 3 days
        setCookie('admin_info_modal_accepted', 'true', 3);
    });
});
