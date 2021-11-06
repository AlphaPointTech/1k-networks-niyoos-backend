export default class Template {
    constructor(selector) {
        this.selector = selector;
    }

    set(data) {
        let html = "";
        if (Array.isArray(data)) {
            data.forEach(item => (html += this.createHtml(item)));
        } else {
            html = this.createHtml(data);
        }
        this.$node = $(html);
        this.updateSelect();
        this.attachListeners();
    }

    updateSelect() {
        this.$node.find("select").each(function () {
            const value = $(this).data("value");
            if (value != undefined) {
                $(this).val(value).trigger("change");
            }
        });
    }

    attachListeners() {
        this.$node
            .find(".mobile-picker")
            .each((index, input) => App.attachMobilePicker(input));
    }

    createHtml(data) {
        const regex = /<%\s*(\S+)\s*%>/;
        let html = $(this.selector).html();
        let match;
        while ((match = regex.exec(html))) {
            const keys = match[1].split(".");
            let value = data;
            keys.forEach(key => {
                if (value != undefined) {
                    value = value[key];
                }
            });
            html = html.replace(match[0], value == undefined ? "" : value);
            match = regex.exec(html);
        }
        return html;
    }

    appendTo($container) {
        $container.append(this.$node);
    }

    prependTo($container) {
        $container.prepend(this.$node);
    }

    replaceIn($container) {
        $container.html(this.$node);
    }

    replaceWith($localNode) {
        $localNode.replaceWith(this.$node);
    }
}
