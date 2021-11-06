import Template from "../Template";
import Selector from "./Selector";

export default class Action {
    constructor(rule, data) {
        this.rule = rule;
        this.data = data;
        this.attachListeners();
        let offer = ":first";
        if (this.data.type) {
            offer = `[value=${this.data.type}]`;
        }
        $(`#action-card .offer input${offer}`).trigger('click');
    }

    attachListeners() {
        $('#action-card .offer input').on('change', (e) => {
            if (e.target.checked) {
                this.onOfferChanged(e.target.value);
            }
        });
    }

    onRuleTypeChanged() {
        const type = this.rule.data.type;
        $(`#action-card .offer input`).prop('disabled', true);
        $('#action-card .offer').addClass('d-none');

        $(`#action-card .offer.offer-${type} input`).prop('disabled', false);
        $(`#action-card .offer.offer-${type}`).removeClass('d-none');
    }

    onOfferChanged(type) {
        const data = this.data;
        const actionName = type == "free" ? "free" : "price";
        const template = new Template($(`#template-action-${actionName}`));
        template.set(data);
        template.replaceIn($('#action'));
        const $actionNode = template.$node;
        const selector = new Selector($actionNode.find('.selector-product'), 'product');
        if (data.products) {
            selector.setSelected('action-product', data.products);
        }
    }
}