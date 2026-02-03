/* Simple Recipes – Admin JS */
(function ($) {
    'use strict';

    /* ---- Ingredient rows ---- */

    function getNextIndex() {
        var max = -1;
        $('#sr-ingredients-body .sr-ingredient-row').each(function () {
            var name = $(this).find('.sr-input-qty').attr('name') || '';
            var match = name.match(/sr_ingredients\[(\d+)\]/);
            if (match) {
                var idx = parseInt(match[1], 10);
                if (idx > max) max = idx;
            }
        });
        return max + 1;
    }

    function reindexRows() {
        $('#sr-ingredients-body .sr-ingredient-row').each(function (i) {
            $(this).find('input, select').each(function () {
                var name = $(this).attr('name');
                if (name) {
                    $(this).attr('name', name.replace(/sr_ingredients\[\d+\]/, 'sr_ingredients[' + i + ']'));
                }
            });
        });
    }

    // Add ingredient
    $(document).on('click', '#sr-add-ingredient', function () {
        var tmpl = $('#sr-ingredient-template').html();
        var idx = getNextIndex();
        var row = tmpl.replace(/\{\{INDEX\}\}/g, idx);
        $('#sr-ingredients-body').append(row);
    });

    // Remove ingredient
    $(document).on('click', '.sr-remove-ingredient', function () {
        var $tbody = $('#sr-ingredients-body');
        if ($tbody.find('.sr-ingredient-row').length > 1) {
            $(this).closest('.sr-ingredient-row').remove();
            reindexRows();
        }
    });

    // Sortable
    $(function () {
        $('#sr-ingredients-body').sortable({
            handle: '.sr-drag-handle',
            placeholder: 'ui-sortable-placeholder',
            axis: 'y',
            update: function () {
                reindexRows();
            }
        });
    });

    /* ---- Auto-calculate total time ---- */

    function updateTotal() {
        var prep = parseInt($('#sr_prep_time').val(), 10) || 0;
        var cook = parseInt($('#sr_cook_time').val(), 10) || 0;
        var addl = parseInt($('#sr_additional_time').val(), 10) || 0;
        var total = prep + cook + addl;

        if (total <= 0) {
            $('#sr-total-time').text('—');
            return;
        }

        var h = Math.floor(total / 60);
        var m = total % 60;
        var parts = [];
        if (h > 0) parts.push(h + 'h');
        if (m > 0) parts.push(m + 'min');
        $('#sr-total-time').text(parts.join(' '));
    }

    $(document).on('input change', '.sr-time-input', updateTotal);

})(jQuery);
