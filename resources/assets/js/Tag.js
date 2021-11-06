class Tag {
    constructor() {
        this.initListeners();
        this.productTemplate = new window.App.Template(
            $(".templates .selector-product-list")
        );

        this.customerTemplate = new window.App.Template(
            $(".templates .selector-customer-list")
        );
    }

    initListeners() {
        $(document).on("click", ".delete-product", e => {
            let selector = '.product-list';
            this.deleteItem(e, selector);
        });
        $(document).on('change', '#type', e => this.toggleTemplate(e));
        $(document).on("select2:select", ".product-search", e =>
            this.onProductSelect(e)
        );
        $(document).on("click", ".delete-customer", e => {
            let selector = '.customer-list';
            this.deleteItem(e, selector);
        });
        $(document).on("select2:select", ".customer-search", e =>
            this.onCustomerSelect(e)
        );
    }

    toggleTemplate(event) {
        const $element = $(event.currentTarget);
        if($element.val() == 'product'){
            $('.assign-products').removeClass('d-none');
            $('.assign-customers').addClass('d-none');
        }else{
            $('.assign-products').addClass('d-none');
            $('.assign-customers').removeClass('d-none');
        }
    }

    onProductSelect(event) {
        const product = event.params.data;
        const productLength = $(".product-list-holder .product-list").length;

        $(".product-search").empty();

        if (product.id) {
            let data = {
                productLength,
                productId: product.id,
                productName: product.name
            };
            let $element = $(".product-list-holder").find('input[name^=product_ids]');
            if (!this.isItemAlreadyAdded(data.productId,$element)) {
                this.productTemplate.set(data);
                this.productTemplate.prependTo($(".product-list-holder"));
            }
        }
    }

    onCustomerSelect(event) {
        const customer = event.params.data;
        const customerLength = $(".customer-list-holder .customer-list").length;

        $(".customer-search").empty();
        if (customer.id) {
            let data = {
                customerLength,
                customerId: customer.id,
                firstName: customer.first_name,
                lastName: customer.last_name,
                mobileNumber : customer.mobile
            };
            let $element = $(".customer-list-holder").find('input[name^=customer_ids]');
            if (!this.isItemAlreadyAdded(data.customerId, $element)) {
                this.customerTemplate.set(data);
                this.customerTemplate.prependTo($(".customer-list-holder"));
            }
        }
    }

    isItemAlreadyAdded(id, $element) {
        const items = $element;
        let isItemExist = false;

        items.map((index, item) => {
            if ($(item).val() == id) {
                isItemExist = true;
            }
        });

        return isItemExist;
    }

    deleteItem(event, selector) {
        event.preventDefault();
        const $element = $(event.currentTarget);
        $element.closest(selector).remove();
    }
}

export default new Tag();
