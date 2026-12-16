$(function() {
	"use strict";

    $('.single-select, .multiple-select').each(function() {
        var $select = $(this);

        $select.select2({
            theme: 'bootstrap4',
            width: $select.data('width') ? $select.data('width') : $select.hasClass('w-100') ? '100%' : 'style',
            placeholder: $select.data('placeholder'),
            allowClear: Boolean($select.data('allow-clear')),
        });
    });
});