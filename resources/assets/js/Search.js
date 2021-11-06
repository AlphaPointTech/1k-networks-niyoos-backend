export default class Search {
    constructor() {
        const searchElems = this.getSearchElems();
        searchElems.forEach(searchElem => {
            this.attachSelect2(searchElem);
        });
    }

    attachSelect2(searchElem) {
        $(searchElem.selector).select2({
            minimumInputLength: 2,
            placeholder: "Type to search",
            ajax: {
                url: searchElem.url,
                dataType: "json",
                processResults: data => this.processResults(data)
            }
        });
    }

    processResults(data) {
        data = $.map(data, function(obj) {
            obj.id = obj.id;
            obj.text = obj.name || `${obj.first_name}  ${obj.last_name} -- ${obj.mobile}`;
            return obj;
        });

        return {
            results: data
        };
    }

    //add more common searches here
    getSearchElems() {
        return [
            {
                selector: ".brand-search",
                url: "/search/brands"
            },
            {
                selector: ".category-search",
                url: "/search/categories"
            },
            {
                selector: ".tax-search",
                url: "/search/taxes"
            },
            {
                selector: ".fast-tag-search",
                url: "/search/fast-tags"
            },
            {
                selector: ".store-search",
                url: "/search/stores"
            },
            {
                selector: ".product-search",
                url: "/search/products"
            },
            {
                selector: ".customer-search",
                url: "/search/customers"
            },
            {
                selector: ".rule-search",
                url: "/search/rules"
            }
        ];
    }
}
