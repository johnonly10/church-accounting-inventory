// Messages and confirmations for the staff, leader and profile pages.
// Same functions as the public SwalKit in components/sweet-alert.blade.php.
window.SwalKit = (function ($) {
    'use strict';

    function escapeHtml(value) {
        return $('<div>').text(value === undefined || value === null ? '' : value).html();
    }

    function fire(options) {
        return Swal.fire($.extend(true, {
            buttonsStyling: false,
            reverseButtons: true,
            customClass: {
                popup: 'staff-dialog',
                confirmButton: 'staff-btn staff-btn--primary',
                cancelButton: 'staff-btn staff-btn--plain'
            }
        }, options));
    }

    // A small message in the corner that leaves on its own.
    function success(message, options) {
        return Swal.fire($.extend(true, {
            toast: true,
            position: 'top-end',
            icon: 'success',
            titleText: String(message || 'Saved'),
            showConfirmButton: false,
            showCloseButton: true,
            timer: 4000,
            customClass: { popup: 'staff-toast' }
        }, options));
    }

    function error(message, options) {
        return fire($.extend(true, {
            titleText: 'This could not be done',
            text: String(message || 'Please try again.'),
            confirmButtonText: 'OK'
        }, options));
    }

    function loading(title) {
        return fire({
            titleText: title || 'Please wait',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: function () {
                Swal.showLoading();
            }
        });
    }

    function confirm(settings, details) {
        var name = details.name ? '<strong>' + escapeHtml(details.name) + '</strong><br>' : '';

        return fire($.extend(true, {
            titleText: settings.title + '?',
            html: name + settings.note,
            showCancelButton: true,
            focusCancel: true,
            confirmButtonText: settings.button,
            cancelButtonText: 'Cancel',
            customClass: { confirmButton: 'staff-btn ' + (settings.danger ? 'staff-btn--danger' : 'staff-btn--primary') }
        }, details.opts)).then(function (result) {
            if (result.isConfirmed && typeof details.onConfirm === 'function') details.onConfirm(result);
            return result;
        });
    }

    function lower(entity) {
        return String(entity || 'record').toLowerCase();
    }

    function confirmArchive(details) {
        return confirm({
            title: 'Archive this ' + lower(details.entity),
            note: 'It leaves this list and moves to Archived. You can restore it later.',
            button: 'Archive'
        }, details);
    }

    function confirmRestore(details) {
        return confirm({
            title: 'Restore this ' + lower(details.entity),
            note: 'It goes back to the active list.',
            button: 'Restore'
        }, details);
    }

    function confirmForceDelete(details) {
        return confirm({
            title: 'Delete this ' + lower(details.entity) + ' permanently',
            note: 'It cannot be recovered after this.',
            button: 'Delete permanently',
            danger: true
        }, details);
    }

    function bind(ask, defaultSelector) {
        return function (entity, selector, getName, onSubmit) {
            $(document).on('click', selector || defaultSelector, function (event) {
                event.preventDefault();

                var $button = $(this);
                var form = $button.closest('form');
                var row = $button.closest('tr');
                var name = typeof getName === 'function'
                    ? getName($button)
                    : row.data('label') || row.find('.name').text().trim();

                ask({
                    entity: entity,
                    name: name,
                    onConfirm: function () {
                        loading();
                        if (typeof onSubmit === 'function') return onSubmit(form, $button);
                        form.get(0).submit();
                    }
                });
            });
        };
    }

    return {
        fire: fire,
        success: success,
        error: error,
        loading: loading,
        confirmArchive: confirmArchive,
        confirmRestore: confirmRestore,
        confirmForceDelete: confirmForceDelete,
        bindArchive: bind(confirmArchive, '.archive'),
        bindRestore: bind(confirmRestore, '.restore'),
        bindForceDelete: bind(confirmForceDelete, '.force-delete')
    };
})(jQuery);
