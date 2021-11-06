let mix = require("laravel-mix");

mix.setPublicPath(path.normalize("public/web"))
    .sass("resources/assets/scss/app.scss", "public/web/css")
    .sass("resources/assets/scss/grid.scss", "public/web/css")
    .options({
        processCssUrls: false
    })
    .scripts(
        [
            "resources/assets/js/inc/functions/app.js",
            "resources/assets/js/inc/functions/vendors.js",
            "resources/assets/js/inc/actions.js",
            "resources/assets/js/grid.js"
        ],
        "public/web/js/theme.js"
    )

    .js("resources/assets/js/App.js", "public/web/js/app.js")
    .js("resources/assets/js/Product.js", "public/web/js/product.js")
    .js("resources/assets/js/Tag.js", "public/web/js/tag.js")
    .js("resources/assets/js/AppComponent.js", "public/web/js/appcomponent.js")

    .js("resources/assets/js/rule/Rule.js", "public/web/js/rule.js")

    .version()
    .disableNotifications();
