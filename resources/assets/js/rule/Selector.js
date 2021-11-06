export default class Selector {
    constructor($node, type) {
        this.$node = $node;
        switch (type) {
            case 'product':
                this.attachGenericSelect2("/search/products");
                break;

            case 'group':
                this.attachGenericSelect2("/search/groups");
                break;

            case 'tag':
                this.attachGenericSelect2("/search/tags");
                break;

            case 'category':
                this.attachGenericSelect2("/search/categories");
                break;

            case 'brand':
                this.attachGenericSelect2("/search/brands");
                break;

            case 'medium':
                this.attachMediumSelect2();
                break;

            case 'store':
                this.attachGenericSelect2("/search/stores");
                break;
        }
    }

    getMediums() {
        return [
            { id: 'consumer', text: 'Consumer' },
            { id: 'pos', text: 'POS' }
        ];
    }

    attachGenericSelect2(endpoint) {
        this.$node.select2({
            minimumInputLength: 2,
            ajax: {
                url: endpoint,
                dataType: 'json',
                processResults: (data) => { return { results: data }; }
            },
            templateResult: (obj) => this.defaultTemplate(obj.id, obj.text || obj.name),
            templateSelection: (obj) => obj.text || obj.name
        });
    }

    attachProductSelect2() {
        this.$node.select2({
            minimumInputLength: 2,
            ajax: {
                url: '/search/products',
                dataType: 'json',
                processResults: (data) => { return { results: data }; }
            },
            templateResult: (obj) => this.defaultTemplate(obj.id, obj.text || `${obj.name} [${obj.value}]`),
            templateSelection: (obj) => obj.text || `${obj.name} [${obj.value}]`
        });
    }

    attachMediumSelect2() {
        let mediums = this.getMediums();
        this.$node.select2({ data: mediums });
    }

    defaultTemplate(id, text) {
        if (!id) {
            return text;
        }
        let html = '<div class="padding-10">';
        html += `<h5>${text}</h5>`;
        html += '</div>';

        return $(html);
    };

    setSelected(type, values) {
        if (values.length > 0) {
            const data = [];
            values.forEach(value => {
                let optionData = {};
                if (value.attribute) {
                    optionData = { id: value.attribute.id, text: value.attribute.name, name: value.attribute.name };
                }
                switch (type) {
                    case 'action-product':
                        optionData = { id: value.id, text: value.name, name: value.name };
                        break;
                    case 'medium':
                        optionData = this.getMediums().find((medium) => medium.id === value.value);
                        break;
                }
                data.push(optionData);
                if (type != 'medium') {
                    this.appendOption(optionData);
                }
            });
            if (type == 'medium') {
                this.$node.val(data.map(medium => medium.id)).trigger('change');
            }
            this.$node.trigger({ type: 'select2:select', params: { data: data } });
        }
    }

    appendOption(value) {
        const option = new Option(value.text, value.id, true, true);
        this.$node.append(option).trigger('change');
    }
}
