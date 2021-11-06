-- Before Laravel Migrations
drop table log_razorpay;
ALTER TABLE cart_item_rules DROP FOREIGN KEY cart_item_rules_cart_item_id_foreign;
ALTER TABLE cart_items DROP FOREIGN KEY cart_items_cart_id_foreign;


-- After Laravel Migrations
update carts set id=uuid();
update cart_items set id=uuid();
update cart_item_discounts set id=uuid();

update expressions e join conditions c on e.condition_id=c.id set e.rule_id=c.rule_id;
update rules r join rule_targets t on t.rule_id=r.id set r.product_id=t.value;
ALTER TABLE expressions DROP COLUMN condition_id;
drop table rule_targets;
drop table conditions;