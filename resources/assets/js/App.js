import Form from "./Form";
import Template from "./Template";
import Search from "./Search";

class App {
    constructor() {
        this.form = new Form();
        this.Template = Template;
        this.search = new Search();
        this.initListeners();
        this.init();
    }

    initListeners() {
        $('button[type=submit]').on('click', function(){
            const action = $(this).data('action');
            if(action){ $(action).submit(); }
        });
    }

    init() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        if (localStorage.getItem("message")) {
            this.notify(localStorage.getItem("message"),'success','zmdi zmdi-alert-triangle mr-2', 'bottom', 'right');
            localStorage.clear();
        }
    }

    notify(message, type, icon, from, align) {
        const place_from = (from === undefined) ? "bottom" : from;
        const place_align = (align === undefined) ? "center" : align;

        $.notify({
            icon: icon,
            message: message,
        }, {
            element: 'body',
            type: type, //info, success, warning, danger
            allow_dismiss: true,
            placement: {
                from: place_from, // top, bottom
                align: place_align // left, right, center
            },
            offset: {
                x: 15, // Keep this as default
                y: 15 // Unless there'll be alignment issues as this value is targeted in CSS
            },
            spacing: 10,
            z_index: 1031,
            delay: 2500,
            timer: 1500,
            url_target: '_blank',
            mouse_over: false,
            // animate: {
            //     enter: animIn,
            //     exit: animOut
            // }
        });
    }
}

window.App = new App;
