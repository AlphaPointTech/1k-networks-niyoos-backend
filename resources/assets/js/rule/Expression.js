import Template from "../Template";
import Attributes from "./Attributes";
import Selector from "./Selector";

export default class Expression {
    constructor(rule, objs, index) {
        this.rule = rule;
        this.objs = objs;
        const data = { index };
        if (objs.length > 0) {
            data.name = objs[0].name;
            data.operator = objs[0].operator;
        }
        this.data = data;
        this.init();
        this.attachListeners();
    }

    init() {
        const template = new Template($('#template-expression'));
        template.set({ ...this.data });
        this.$node = template.$node;
    }

    remove() {
        this.$node.remove();
        this.rule.removeExpression(this);
    }

    attachListeners() {
        const $select2Name = this.$node.find('.select2-expression-name');
        $select2Name.select2({ data: Attributes.get(this.rule.data.type) });
        if (this.data.name) {
            $select2Name.val(this.data.name).change();
        }
        $select2Name.on('select2:select', (e) => this.onAttributeChanged($select2Name.select2('data')[0]));
        $select2Name.trigger('select2:select');
        this.$node.find('.btn-remove-expression').on('click', () => this.remove());
    }

    onAttributeChanged(attribute) {
        const data = { ...this.data };
        if (attribute.type == 'number') {
            data.value = this.objs[0]?.value || 0;
            data.max_value = this.objs[0]?.max_value || null;
        }
        const template = new Template($('#template-selector-' + attribute.type));
        template.set(data);
        template.replaceIn(this.$node.find('.values-wrapper'));
        this.$valuesNode = template.$node;
        if (attribute.type == "select2") {
            const selector = new Selector(this.$valuesNode.find('select'), attribute.id);
            selector.setSelected(attribute.id, this.objs);
        }
    }
}