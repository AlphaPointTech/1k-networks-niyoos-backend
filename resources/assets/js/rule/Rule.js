import Action from './Action';
import Expression from './Expression';
class Rule {

    constructor() {
        this.data = ruleData;
        this.actionData = actionData;
        this.attributes = attributes;
        this.expressions = [];
        this.lastExpressionIndex = -1;
        this.action = new Action(this, this.actionData);
        this.attachListeners();
        this.init();
    }

    init() {
        $('#card-basic').find(`input[name=type][value=${this.data.type}]`).prop('checked', true);
        this.action.onRuleTypeChanged();
        Object.keys(this.attributes).forEach(attribute => {
            const operators = this.attributes[attribute];
            Object.keys(operators).forEach(operator => {
                const objs = operators[operator];
                this.addExpression(objs);
            });
        });
    }

    addExpression(objs) {
        this.lastExpressionIndex++;
        const expression = new Expression(this, objs, this.lastExpressionIndex);
        this.expressions.push(expression);
        $('.expressions').append(expression.$node);
    }

    removeExpression(expression) {
        delete this.expressions[expression.index];
    }

    attachListeners() {
        $('#card-basic').find(`input[name=type]`).on('change', (e) => {
            if (e.target.checked) {
                this.onTypeChanged(e.target.value);
            }
        });
        $('.btn-expression').on('click', () => this.addExpression([]));
    }

    onTypeChanged(type) {
        this.data.type = type;
        this.action.onRuleTypeChanged();
    }
}

export default new Rule();