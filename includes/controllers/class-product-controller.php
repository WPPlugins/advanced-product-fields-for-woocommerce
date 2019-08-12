<?php

namespace SW_WAPF\Includes\Controllers {

    use SW_WAPF\Includes\Classes\Enumerable;
    use SW_WAPF\Includes\Classes\Field_Groups;
    use SW_WAPF\Includes\Classes\Fields;
    use SW_WAPF\Includes\Classes\Html;
    use SW_WAPF\Includes\Models\Field;

    if (!defined('ABSPATH')) {
        die;
    }

    class Product_Controller
    {

        public function __construct()
        {
            /*
             * Order of execution:
             * 'validate_cart_data'
             * 'add_fields_to_cart_item'
             * 'split_cart_items_by_quantity'
             */

            // Before the "add to cart" button, display the fields for product pages.
            add_action('woocommerce_before_add_to_cart_button',             array($this, 'display_field_groups' ));

            // Validate data in cart
            add_filter('woocommerce_add_to_cart_validation',                array($this, 'validate_cart_data'), 10, 3);

            // Adjust cart item pricing for fields with pricing logic.
            add_action('woocommerce_before_calculate_totals',               array($this,'adjust_cart_item_pricing'));

            // Add the meta data of the fields to the cart item. and set options pricing if need be
            add_filter( 'woocommerce_add_cart_item_data',                   array( $this, 'add_fields_to_cart_item' ), 10, 3 );

            // Display custom cart item data in cart and checkout.
            add_filter('woocommerce_get_item_data',                         array($this,'display_fields_on_cart_and_checkout'),10, 2);

            // Save / Display custom field value as custom order item meta data.
            add_action( 'woocommerce_checkout_create_order_line_item',      array($this,'create_order_line_item'), 20, 4);

            // Change "add to cart" text when options need to be selected
            add_filter('woocommerce_product_add_to_cart_text',              array($this, 'change_add_to_cart_text'), 10, 2);

            // User has to select options so adding to cart via ajax isn't possible.
            add_filter('woocommerce_product_supports',                      array($this, 'check_product_support'), 10, 3);

            // Products with options shouldn't have an add to cart url (other than the product page URL)
            add_filter('woocommerce_product_add_to_cart_url',               array($this, 'set_add_to_cart_url'), 10, 2);

        }

        public function set_add_to_cart_url($url, $product) {

            // Leave external/affiliate links alone.
            if($product->get_type() === 'external')
                return $url;

            if(Field_Groups::product_has_field_group($product))
                return $product->get_permalink();

            return $url;
        }

        public function check_product_support($support, $feature, $product)
        {
            if($feature === 'ajax_add_to_cart' && Field_Groups::product_has_field_group($product) )
                $support = false;

            return $support;
        }

        public function change_add_to_cart_text($text, $product) {

            // Bail early if not in stock.
            if(!$product->is_in_stock())
                return $text;

            if (in_array($product->get_type(), array('grouped', 'external')))
                return $text;

            if( Field_Groups::product_has_field_group($product) )
                return esc_html(get_option('wapf_add_to_cart_text',__('Select options','mabe-wapf-pro')));

            return $text;

        }

        public function validate_cart_data($passed, $product_id, $qty) {

            // Bail if no relevant data passed, or already passed (re-order?)
            if(empty($_REQUEST['wapf']) || !isset($_REQUEST['wapf_field_groups']))
                return $passed;

            // Something ain't right.
            if(!is_array($_REQUEST['wapf']))
                return $passed;

            $field_groups = Field_Groups::get_by_ids(explode(',',sanitize_text_field($_REQUEST['wapf_field_groups'])));
            // Merge all fields into one array
            $fields = Enumerable::from($field_groups)->merge(function($x){return $x->fields; })->toArray();

            foreach($fields as $field) {
                /** @var Field $field */
                if($field->required) {

                    $value = Fields::get_raw_field_value_from_request($field);

                    // Field is required but doesn't exist
                    if(empty($value)) {
                        wc_add_notice(__('The field "' . esc_html($field->label) . '" is required.', 'sw-wapf'), 'error');
                        return false;
                    }

                }
                // TODo: if number, check for "min" and "max", if supplied.
            }

            return $passed;

        }

        /*
        function display_meta_key( $display_key, $meta, $item) {

            return str_replace('wapf_','',$display_key);
        }*/

        public function create_order_line_item($item, $cart_item_key, $values, $order) {

            if (empty($values['wapf']))
                return;

            foreach ($values['wapf'] as $field) {

                // Hack so that empty order lines would also be shown in backend.
                if(!empty($field['value']))
                    $item->add_meta_data( $field['label'], $field['value']);
            }

        }

        /*
        public function display_fields_on_order_received($meta, $instance) {

            if(empty($meta) || !is_array($meta))
                return $meta;

            // Always display meta data on the order detail screen in the Woo backend.
            if(is_admin())
                return $meta;

            // If we're on "order received" page
            if(is_wc_endpoint_url('order-received')) {

                // And we want to see the item meta data, then print the formatted data.
                if(get_option('wapf_settings_show_in_order','yes') === 'yes')
                    // remove empties
                    return $meta;

                // We don't want to see our item meta data so filter it out.
                return Enumerable::from($meta)->where(function($x) {
                    return substr($x->key, 0, strlen('wapf_')) !== 'wapf_';
                })->toArray();

            }

            // Default
            return $meta;

        }*/

        public function display_field_groups() {

            global $product;
            if(!$product)
                return;

            // No external fields for grouped/external products
            if(in_array($product->get_type(),array('grouped','external')))
                return;

            // Global field groups
            $field_groups = Field_Groups::get_valid_field_groups('product');

            // "local" field group as set on the product itself.
            $product_field_group = get_post_meta($product->get_id(),'_wapf_fieldgroup', true);

            if($product_field_group)
                array_unshift($field_groups, maybe_unserialize($product_field_group));

            if(empty($field_groups))
                return;

            $group_ids = array();

            echo '<div class="wapf-wrapper">';
            foreach ($field_groups as $field_group) {

                $variation_rules = array();

                // If it's a variable product
                if($product->is_type('variable')) {
                    // Variable products don't have their own product URL, rather - they are children of a parent product and selecting them happens on the frontend.
                    // So we may have to show/hide fields on the frontend for variable products - so we need the rules that have subject "product_variation".

                    // Get all valid rule groups for this field group.
                    $valids = Field_Groups::get_valid_rule_groups($field_group);

                    $variation_rules = [];

                    // Format the rules about variations for output in HTML attribute so we can take care of it on the frontend.
                    // Result is like this: [ [rule1,rul2,...] [rule1,...] ] Rules within an array should be checked with AND. Arrays should be checked in OR fashion.
                    foreach ($valids as $rule_group) {
                        $filtered_rules = Enumerable::from($rule_group->rules)->where(function($rule) {
                            return $rule->subject === 'product_variation';
                        })->select(function($rule){
                            return array(
                                'condition' => $rule->condition,
                                'values'     => Enumerable::from((array)$rule->value)->select(function($value) {
                                    return intval($value['id']);
                                })->toArray()
                            );
                        })->toArray();

                        if(!empty($filtered_rules))
                            $variation_rules[] = $filtered_rules;
                    }

                }

                $group_ids[] = $field_group->id;

                $data = array(
                    'has_variation_logic'   => !empty($variation_rules),
                    'variation_rules'       => $variation_rules
                );

                echo Html::field_group($field_group, $data);

            }

            echo '<input type="hidden" value="'.implode(',',$group_ids).'" name="wapf_field_groups"/>';
            echo '</div>';
            Html::product_totals($product);

        }

        public function add_fields_to_cart_item($cart_item_data, $product_id, $variation_id) {

            // Bail if no relevant data passed, or already passed
            if(empty($_REQUEST['wapf']) || isset($cart_item_data['wapf']) || !isset($_REQUEST['wapf_field_groups']))
                return $cart_item_data;

            // Something ain't right.
            if(!is_array($_REQUEST['wapf']))
                return $cart_item_data;

            $field_groups = Field_Groups::get_by_ids(explode(',', sanitize_text_field($_REQUEST['wapf_field_groups'])));

            // Merge all fields into one array
            $fields = Enumerable::from($field_groups)->merge(function($x){return $x->fields; })->toArray();

            // Needed for qty based fields.
            $quantity = empty($_REQUEST['quantity']) ? 1 : wc_stock_amount($_REQUEST['quantity']);

            $wapf_data = array();

            foreach($_REQUEST['wapf'] as $raw_field_id => $field_value) {

                $field_id = str_replace('field_','',$raw_field_id);

                $is_clone = strpos($field_id,'clone_') !== false;

                // Skip clones
                if($is_clone)
                    continue;

                /** @var Field $field */
                $field = Enumerable::from($fields)->firstOrDefault(function ($x) use ($field_id) {
                    return $x->id === $field_id;
                });

                if(!$field)
                    continue;

                $wapf_data[] = self::to_cart_fields($field, $product_id, $variation_id, 0, $quantity);

            }
            $wapf_data['clones'] = array();

            if(!empty($wapf_data))
                $cart_item_data['wapf'] = $wapf_data;

            return $cart_item_data;

        }

        public function adjust_cart_item_pricing($cart_obj) {

            if (is_admin() && ! defined('DOING_AJAX'))
                return;

            foreach( $cart_obj->get_cart() as $key=>$item ) {

                if(empty($item['wapf']))
                    continue;

                $product = wc_get_product($item['variation_id'] ? $item['variation_id'] : $item['product_id']);
                $base = wc_get_price_to_display($product);
                $options_total = 0;

                foreach ($item['wapf'] as $field) {
                     if(isset($field['pricing']) && $field['pricing'] !== false)
                        $options_total = $options_total + $field['pricing'];
                }

                if($options_total > 0)
                    $item['data']->set_price($base + $options_total);

            }

        }

        public function display_fields_on_cart_and_checkout($item_data, $cart_item) {

            // Bail early
            if(empty($cart_item['wapf']) || !is_array($cart_item['wapf']) )
                return $item_data;

            if (!is_array($item_data))
                $item_data = array();

            if((is_cart() && get_option('wapf_settings_show_in_cart','yes') === 'yes') || (is_checkout() && get_option('wapf_settings_show_in_checkout','yes') === 'yes') ) {

                foreach($cart_item['wapf'] as $field) {
                    // Skip empty items.

                    if(empty($field['value']))
                        continue;

                    $item_data[] = array(
                        'key'   => $field['label'], // Append "wapf_" so we know it's from our plugin later on.
                        'value' => $field['value']
                    );

                }
            }
            return $item_data;

        }

        #region Private Helpers

        private function to_cart_fields(Field $field, $product_id, $variation_id, $clone_idx = 0, $quantity = 1) {

            $raw_value = Fields::get_raw_field_value_from_request($field, $clone_idx);

            // Pricing
            $price_addition = 0;

            // Calculate the price in two cases: 1) when this is a pricing-enabled field and not a clone.
            // or 2) when this is a clone and also a quantity based fied.
            // If it's a clone and not a quantity based field, the pricing will already be added to the main item (so shouldn't be added again to the clone)
            if( $field->pricing_enabled() ) {
                $product = wc_get_product($variation_id ? $variation_id : $product_id);
                $base = wc_get_price_to_display($product);
                $price_addition = Fields::pricing_value($field, $base,$quantity, $raw_value, $clone_idx > 0);
            }

            return array(
                'id'        => $field->id,
                'value'     => Fields::value_to_string($field, $raw_value, $price_addition > 0),
                'pricing'   => $price_addition,
                'label'     => esc_html($field->label),
            );
        }

        #endregion

    }
}