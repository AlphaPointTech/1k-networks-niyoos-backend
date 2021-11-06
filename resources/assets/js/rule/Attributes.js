const get = (type) => {
    return [
        {
            "text": "Miscellaneous",
            "children": [
                {
                    "id": "medium",
                    "text": "Medium",
                    "type": "select2",
                    "disabled": !['product', 'order', 'pricing'].includes(type)
                }
            ]
        },
        {
            "text": "Product",
            "children": [
                {
                    "id": "product",
                    "text": "Product",
                    "type": "select2",
                    "disabled": !['product', 'pricing', 'order'].includes(type)
                },
                {
                    "id": "group",
                    "text": "Group",
                    "type": "select2",
                    "disabled": !['product', 'pricing', 'order'].includes(type)
                },
                {
                    "id": "category",
                    "text": "Category",
                    "type": "select2",
                    "disabled": !['product', 'pricing', 'order'].includes(type)
                },
                {
                    "id": "tag",
                    "text": "Tags",
                    "type": "select2",
                    "disabled": !['product', 'pricing', 'order'].includes(type)
                },
                {
                    "id": "brand",
                    "text": "Brand",
                    "type": "select2",
                    "disabled": !['product', 'pricing', 'order'].includes(type)
                },
                {
                    "id": "mrp",
                    "text": "MRP",
                    "type": "number",
                    "disabled": !['product', 'pricing'].includes(type)
                },
                {
                    "id": "price",
                    "text": "Price",
                    "type": "number",
                    "disabled": !['product'].includes(type)
                },
                {
                    "id": "quantity",
                    "text": "Quantity",
                    "type": "number",
                    "disabled": !['product'].includes(type)
                },
            ]
        },
        {
            "text": "Order",
            "children": [
                {
                    "id": "total_quantity",
                    "text": "Total Quantity [Filtered]",
                    "type": "number",
                    "disabled": !['order'].includes(type)
                },
                {
                    "id": "total_amount",
                    "text": "Total Amount [Filtered]",
                    "type": "number",
                    "disabled": !['order'].includes(type)
                },
                {
                    "id": "cart_quantity",
                    "text": "Cart Quantity [Unfiltered]",
                    "type": "number",
                    "disabled": !['order'].includes(type)
                },
                {
                    "id": "cart_amount",
                    "text": "Cart Amount [Unfiltered]",
                    "type": "number",
                    "disabled": !['order'].includes(type)
                }
            ]
        },
        {
            "text": "Store",
            "children": [
                {
                    "id": "store",
                    "text": "Store",
                    "type": "select2",
                    "disabled": !['order', 'product', 'pricing'].includes(type)
                }
            ]
        }
    ];
}

export default { get };