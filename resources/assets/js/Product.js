class Product {
    constructor() {
        //default state of all checkbox
        $('#js-all').prop('checked', false);
        //disable inputs for all unchecked boxes
        $("[id^='js-store']:not(:checked)").each((key, checkbox) => this.processRow(checkbox));
        this.initListeners();
    }

    initListeners() {
        $('#js-all').on('change', (e) => this.toggleCheckboxes(e));
        $("[id^='js-store']").on('change', (e) => this.processRow(e.currentTarget));
        $('.js-barcode-generate').on('click', () => this.generateLabels());
    }

    processRow(elem) {
        let isChecked = elem.checked;
        let $inputs = $(elem).closest('.js-store').find('input').not(elem);
        $inputs.each((key, input) => {
            $(input).attr('disabled', !isChecked);
        });
        let $selects = $(elem).closest('.js-store').find('select');
        $selects.each((key, select) => {
            $(select).attr('disabled', !isChecked);
        });
    }

    toggleCheckboxes(e){
        let isChecked = e.currentTarget.checked;
        $("[id^='js-store']").prop('checked', isChecked).trigger("change");
    }

    generateLabels() {
        let qty = $('.js-barcode-qty').val();
        if(qty % 2 == 0 && qty > 0) {
            let productId = '15117';
            const url = "/barcode/"+productId+"/"+qty;
            window.open(url, '_blank');
            $('#barcode-modal').modal('hide');
        }else {
            $('.js-barcode-qty').addClass('is-invalid');
            $('.js-barcode-qty').next('.invalid-feedback').text("Please enter qty in mutliples of 2");
        }

    }
}

export default new Product();
