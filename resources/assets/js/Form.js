export default class Form {
    constructor() {
        this.initListeners();
    }

    initListeners() {
        $(document).on('submit', '.form', (e) => this.onSubmitTriggered(e));
    }

    onSubmitTriggered(e) {
        e.preventDefault();
        const $form = $(e.currentTarget);
        let valid = true;

        $('[required]').each(function() {
            if ($(this).is(':invalid') || !$(this).val()) valid = false;
        })

        if (!valid) {
            alert("error please fill all fields!");
            return false;
        }

        if (valid && !$form.hasClass('locked')) {
            this.submit($form);
        }
    }

    lock($form) {
        $form.addClass('locked');
        $form.find('.form-control').removeClass('is-invalid');
        $form.find('.invalid-feedback').text('');
        $form.find('button[type=submit]').prop('disabled', true);
    }

    unlock($form) {
        $form.removeClass('locked');
        $form.find('button[type=submit]').prop('disabled', false);
    }

    submit($form) {
        this.lock($form);
        $form.trigger('form:submitting');
        let data = {};
        let contentType = "application/x-www-form-urlencoded; charset=UTF-8";
        if ($form.hasClass('form-multipart')) {
            data = new FormData($form[0]);
            contentType = false;//"multipart/form-data";
        } else {
            data = $form.serialize();
        }
        const request = $.ajax({
            url: $form.prop('action'),
            data: data,
            method: $form.prop('method'),
            processData: false,
            contentType: contentType
        });

        request.done(response => this.onSuccess($form, response));
        request.fail(error => this.onFailure($form, error));
        request.always(() => this.unlock($form));
    }

    onSuccess($form, response) {
        if (response.message) {
            localStorage.setItem("message", response.message);
        }
        let destination = $form.data('destination');
        $form.trigger('form:success', response);
        if (destination != undefined && destination != "") {
            let regex = /#(\S+)#/;
            let match;
            while (match = regex.exec(destination)) {
                let path = match[1].split('.');
                let value = response;
                for (let i = 0; i < path.length; i++)
                    value = value[path[i]];
                destination = destination.replace(match[0], value == undefined ? "" : value);
                match = regex.exec(destination);
            }
            window.location = destination;
        } else {
            location.reload();
        }
    }

    onFailure($form, error) {
        $form.trigger('form:failed', error);
        if (error.status == 500) {
            App.notify("Server Error! Please contact the tech support.", 'danger', 'zmdi zmdi-alert-triangle mr-2', 'bottom', 'center');
        }
        if(error.status == 400){
            App.notify(error.responseJSON.message,'danger', 'zmdi zmdi-alert-triangle mr-2', 'bottom', 'center');
        }

        if (error.status == 422) {
            // App.notify("Input Errors!",'warning','zmdi zmdi-alert-triangle mr-2', 'bottom', 'right');
            const errors = error.responseJSON.errors;
            Object.keys(errors).forEach((key) => {
                const classKey = key.replace(/\.(.+?)(?=\.|$)/g, (m, s) => `[${s}]`);
                const $elem = $form.find('[name="' + classKey + '"]');
                $elem.addClass('is-invalid');
                $elem.next('.select2').addClass('is-invalid');
                $elem.siblings('.invalid-feedback').text(errors[key]);
            });
        }
    }
}
