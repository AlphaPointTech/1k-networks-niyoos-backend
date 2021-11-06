class AppComponent {
    constructor() {
        this.activeComponents = [];
        this.searchParams = new URLSearchParams(window.location.search);
        this.activePage = 'home';
        this.activeStore = null;

        this.initDraggables();
        this.initListeners();
        this.initConfigurations();
    }

    initListeners() {
        // - Fixing checkbox default functionality of "on" or "off" with "1" or "0"
        $(document).on('change', 'input[type=checkbox]', function() {
            this.value = this.checked ? 1 : 0;
        }).change();

        $(document).on('show.bs.collapse', '.collapse', (event) => this.onCollapseOpen(event, $(event.currentTarget)));
        $(document).on('hide.bs.collapse', '.collapse', (event) => this.onCollapseClose(event, $(event.currentTarget)));
        $(document).on('change', '.change-active-page', (event) => this.onPageSelectChange(event, $(event.currentTarget)));
        $(document).on('change', '.change-active-store', (event) => this.onStoreSelectChange(event, $(event.currentTarget)));
        $(document).on('show.bs.modal', '#addImageModal', (event) => this.onImageModalOpen(event, $(event.currentTarget), $(event.relatedTarget)));
        $(document).on('click', '[data-toggle="lightbox"]', (event) => this.onImagePreviewOpen(event, $(event.currentTarget)));
        $(document).on('show.bs.modal', '#addUnitModal', (event) => this.onUnitModalAddOpen(event, $(event.currentTarget), $(event.relatedTarget)));
        $(document).on('change', '.unit-type-select', (event) => this.onUnitModalSelectChange(event, $(event.currentTarget)));
        $(document).on('show.bs.modal', '.editUnitModal', (event) => this.onUnitModalEditOpen(event, $(event.relatedTarget)));
        $(document).on('click', ".delete-button", (event) => this.onDelete(event, $(event.currentTarget)));
        $(document).on('change', '.component-type', (event) => this.onComponentSelectChange(event, $(event.currentTarget)));
    }

    initConfigurations () {
        if (this.searchParams.has('active')) {
            let params = this.searchParams.get('active'),
                activeValues = JSON.parse(params);

            this.activeComponents = activeValues;

            this.expandCollapsed(this.activeComponents);
        }

        if (this.searchParams.has('page')) {
            let params = this.searchParams.get('page');
            this.activePage = params;
        }

        if (this.searchParams.has('store')) {
            let params = this.searchParams.get('store');
            this.activeStore = params;
        }
        
        this.toggleComponents();
    }

    initDraggables () {
        $('.draggable__components').sortable({
            handle: '.component-drag',
            animation: 150,
            selectedClass: 'is-selected',
            fallbackTolerance: 3,
            multiDrag: true,
            onUpdate: function (event) {
                if (event && event.to) {
                    let form = {};

                    Array.from($('.draggable__components .draggable__component-list')).forEach(
                        (element, index, array) => {
                            form[index] = $(element).attr('data-id');
                        }
                    );

                    $.ajax({
                        type: 'PUT',
                        async: true,
                        url: "/app-components/order",
                        data: JSON.stringify({
                            orders: form
                        }),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        cache: false,
                        success: (response) => {
                            console.log('component updated', {response});
                            // - TODO: Add toast
                        },
                        error: (e) => {
                            console.log("ERROR : ", e);
                            // - TODO: Add toast
                            throw new Error('Something went wrong. Please try again');
                        },
                    });
            }
            }
        });

        $('.draggable__units').sortable({
            handle: '.unit-drag',
            animation: 150,
            selectedClass: 'is-selected',
            fallbackTolerance: 3,
            multiDrag: true,
            onUpdate: function (event) {
                if (event && event.to) {
                    let form = {},
                        component_id = $(event.to).attr('data-component_id');

                    Array.from($(`.draggable__units.units-${component_id} .list`)).forEach(
                        (element, index, array) => {
                            form[index] = $(element).attr('data-id');
                        }
                    );

                    $.ajax({
                        type: 'PUT',
                        async: true,
                        url: "/app-component-units/order",
                        data: JSON.stringify({
                            orders: form
                        }),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        cache: false,
                        success: (response) => {
                            console.log('unit updated', {response});
                            // - TODO: Add toast
                        },
                        error: (e) => {
                            // - TODO: Add toast
                            console.log("ERROR : ", e);
                            throw new Error('Something went wrong. Please try again');
                        },
                    });
                }
            }
        });
    }

    // - TODO: IMPROVE THIS
    onUnitModalEditOpen (event, $element) {
        $('select.search-products').select2({
            minimumInputLength: 2,
            disabled: false,
            multiple: false,
            allowClear: true,
            dropdownParent: $element,
            ajax: {
                type: "GET",
                url: "/app-components/suggest",
                params: {
                    contentType: "application/json; charset=utf-8",
                },
                dataType: 'json',
                data: function(params, data) {
                    return {
                        term: params.term,
                        // unitable_id:
                    };
                },
                processResults: function(data) {
                    data = $.map(data, function(obj) {
                        obj.id = obj.id;
                        obj.text = obj.name;
                        return obj;
                    });

                    return {
                        results: data
                    };
                }
            }
        });
    };

    onPageSelectChange (event, $element) {
        this.activePage = $element.find('option:selected').val();
        this.toggleComponents();
        this.UpdateQueryStringParams('page');
    };

    onStoreSelectChange (event, $element) {
        this.activeStore = $element.find('option:selected').val();
        this.toggleComponents();
        this.UpdateQueryStringParams('store');
    }

    onCollapseOpen (event, $element) {
        const id = $element.data('id');

        if (id) {
            let index = this.activeComponents.indexOf(id);

            if (index === -1) {
                this.activeComponents.push(id);
                this.UpdateQueryStringParams('component');
            }
        }
    }

    onCollapseClose (event, $element) {
        const id = $element.data('id');

        if (id) {
            let index = this.activeComponents.indexOf(id);

            if (index !== -1) {
                this.activeComponents.splice(index, 1);
                this.UpdateQueryStringParams("component");
            }
        }
    };

    UpdateQueryStringParams (type) {
        if ('URLSearchParams' in window) {
            if (type === "component") {
                this.searchParams.set("active", JSON.stringify(this.activeComponents));
                var newRelativePathQuery = window.location.pathname + '?' + this.searchParams.toString();
                history.pushState(null, '', newRelativePathQuery);
            } 

            if (type === "page") {
                this.searchParams.set("page", this.activePage);
                var newRelativePathQuery = window.location.pathname + '?' + this.searchParams.toString();
                history.pushState(null, '', newRelativePathQuery);
            }

            if (type === "store") {
                this.searchParams.set("store", this.activeStore);
                var newRelativePathQuery = window.location.pathname + '?' + this.searchParams.toString();
                history.pushState(null, '', newRelativePathQuery);
            }
        }
    } 
    
    toggleComponents () {
        $(".draggable__component-list").hide();
         
        if (this.activePage) {
            $(`.draggable__component-list.for-${this.activePage}`).show();
         
            if (this.activeStore && this.activeStore != "0") {
                $(".draggable__component-list").hide();
                $(`.draggable__component-list.for-${this.activePage}.for-store-${this.activeStore}`).show();
            }
        }
    }

    onImagePreviewOpen (event, $element) {
        event.preventDefault();
        $element.ekkoLightbox();
    };

    onImageModalOpen (event, $modal, $element) {
        let id = $element.data('type_id'),
            type = $element.data('type'),
            imageableIdInput = $modal.find('.modal-body input[name="imageable_id"]'),
            imageableTypeSelect = $modal.find('.modal-body input[name="imageable_type"]');
        
        imageableIdInput.val(id);

        if (type === 'component') { 
            imageableTypeSelect.val('App\\Models\\AppComponent\\AppComponent');
        } else if (type === 'unit') {
            imageableTypeSelect.val('App\\Models\\AppComponent\\AppObject');
        }
    }

    onUnitModalAddOpen (event, $modal, $button) {
        let id = $button.data('type_id'),
            $form = $modal.find('.modal-body form'),
            componentIdInput = $modal.find('.modal-body input[name="component_id"]');

            $form.attr('data-type_id', id);
            componentIdInput.val(id);
    };

    onUnitModalSelectChange (event, $element) {
        let type = $element.find('option:selected').val(),
            inputFieldsBlock = $element.closest("form").find('.search-data-fields');

        switch(type) {
            case 'product':
                inputFieldsBlock.html('').append(
                    `
                    <input type="hidden" name="unitable_type" value="App\\Models\\Product" />
                    
                    <div class="form-group">
                        <label for="products" class="col-form-label">Search Products:</label>
                        <select id="products" class="form-control search-products" name="unitable_id" style="width:100%"></select>
                    </div>
                    `
                );

                this.onUnitModalEditOpen(event, $('#addUnitModal'));
                break;
            case 'object':
                inputFieldsBlock.html('').append(
                    `
                    <input type="hidden" name="unitable_type" value="App\\Models\\AppComponent\\AppObject" />

                    <div class="form-group">
                        <label for="deeplink" class="col-form-label">Deep Link:</label>
                        <input type="text" class="form-control" id="deeplink" name="deeplink" value="" />
                    </div>
                    `
                );
                break;
            default:
                inputFieldsBlock.html('');
        }
    }

    async onDelete (event, $element) {
        let id = $element.attr('data-id'),
            type = $element.attr('data-type'),
            type_id = $element.attr('data-type_id');
        
        let isConfirmed = confirm("Are you sure you want to delete?");

        if (isConfirmed) {
            $element.attr('disabled', true);

            await $.ajax({
                type: "DELETE",
                url: $element.attr('data-target'),
                cache: false,
                success: () => this.removeElementFromDOM(id, type, type_id),
                error: (e) => console.log("DELETE ERROR : ", e),
                complete: () => $element.attr('disabled', false),
            });
        }
    };

    removeElementFromDOM (id, type, type_id) {
        switch (type) {
            case 'component':
                $(`#component-list-${id}`).remove();
                break;
            case 'component-image':
                $(`#component-list-${type_id} #image-${id}`).remove();
                $(`#editImage-${type_id}-${id}`).remove();
                break;
            case 'unit':
                $(`#collapse-${type_id} #list-${id}`).remove();
                $(`#editUnit-${type_id}-${id}`).remove();
                break;
            case 'unit-image':
                $(`#list-${type_id} #image-${id}`).remove();
                break;
            default:
                console.log('Not specified');
        }
    };

    expandCollapsed (active) {
        if (active && active.length) {
            $.each(active, function (key, value) {
                let $element = $(`#collapse-${value}`);
                if ($element.length) $element.collapse('show');
            });
        }
    };

    onComponentSelectChange (event, $element) {
        let value = $element.find(":selected").text(),
            inputsColumnBlock = $element.closest('form').find('.row-column-fields');

        switch (value) {
            case 'grid': 
                inputsColumnBlock.html('').append(`
                    <div class="col-6">
                        <div class="form-group">
                            <label for="columns-{{ $item->id }}" class="col-form-label">Number of Columns:</label>
                            <input type="number" class="form-control" id="columns-{{ $item->id }}" name="columns" value="{{ $item->columns }}" min="0" required />
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label for="rows-{{ $item->id }}" class="col-form-label">Number of Rows:</label>
                            <input type="number" class="form-control" id="rows-{{ $item->id }}" name="rows" value="{{ $item->rows }}" min="0" required />
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label for="orientation" class="col-form-label">Orientation:</label>
                            <select class="form-control form-control-sm" id="orientation" name="orientation">
                                <option value="vertical">Vertical</option>
                                <option value="horizontal">Horizontal</option>
                            </select>
                        </div>
                    </div>
                `);
                break;
            case 'carousel':
                inputsColumnBlock.html('').append(`
                    <div class="col-12">
                        <div class="form-group">
                            <label for="duration-{{ $item->id }}" class="col-form-label">Duration:</label>
                            <input type="number" class="form-control" id="duration-{{ $item->id }}" name="duration" value="{{ $item->duration }}" min="0" />
                        </div>
                    </div>
                `);
                break;
            default: 
                inputsColumnBlock.html('').append('');
        }
    }
}

export default new AppComponent();
