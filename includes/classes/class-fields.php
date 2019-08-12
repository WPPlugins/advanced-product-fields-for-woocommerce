<?php

namespace SW_WAPF\Includes\Classes {


    use SW_WAPF\Includes\Models\Field;

    class Fields
    {

        public static function get_field_types() {
            $types = array(
                array(
                    'id'    => 'text',
                    'title' => __('Text','sw-wapf'),
                    'pro'   => false,
                ),
                array(
                    'id'    => 'textarea',
                    'title' => __('Text Area','sw-wapf'),
                    'pro'   => false,
                ),
                array(
                    'id'    => 'number',
                    'title' => __('Number','sw-wapf'),
                    'pro'   => false,
                ),
                array(
                    'id'    => 'email',
                    'title' => __('E-mail','sw-wapf'),
                    'pro'   => false,
                ),
                array(
                    'id'    => 'url',
                    'title' => __('URL','sw-wapf'),
                    'pro'   => false,
                ),
                array(
                    'id'    => 'select',
                    'title' => __('Select','sw-wapf'),
                    'pro'   => false,
                ),
                array(
                    'id'    => 'true-false',
                    'title' => __('True/False','sw-wapf'),
                    'pro'   => false,
                ),
                array(
                    'id'    => 'checkboxes',
                    'title' => __('Checkboxes','sw-wapf'),
                    'pro'   => false,
                ),
                array(
                    'id'    => 'radio',
                    'title' => __('Radio buttons','sw-wapf'),
                    'pro'   => false,
                ),
                array(
                    'id'    => 'image-swatch',
                    'title' => __('Single-select image swatches','sw-wapf'),
                    'pro'   => true,
                ),
                array(
                    'id'    => 'multiimage-swatch',
                    'title' => __('Multi-select image swatches','sw-wapf'),
                    'pro'   => true,
                ),
                array(
                    'id'    => 'color-swatch',
                    'title' => __('Single-select color swatches','sw-wapf'),
                    'pro'   => true,
                ),
                array(
                    'id'    => 'multi-color-swatch',
                    'title' => __('Multi-select color swatches','sw-wapf'),
                    'pro'   => true,
                ),
            );

            $types = apply_filters('wapf/field_types', $types);

            return $types;

        }

        public static function get_field_options($type = 'wapf_product') {

            $options =  array(

                'true-false' => array(
                    array(
                        'type'          => 'text',
                        'id'            => "message",
                        'label'         => __('Message','sw-wapf'),
                        'description'   => __('Displays text alongside the checkbox.','sw-wapf'),
                    ),
                    array(
                        'type'          => 'select',
                        'options'       => array(
                            'checked'   => __('Checked','sw-wapf'),
                            'unchecked' => __('Unchecked', 'sw-wapf')
                        ),
                        'default'       => 'unchecked',
                        'id'            => "default",
                        'label'         => __('Default value','sw-wapf'),
                        'description'   => __('The pre-set value of the field when the page loads.','sw-wapf'),
                    ),
                    array(
                        'type'          => 'pricing',
                        'id'            => "pricing",
                        'label'         => __('Adjust pricing','sw-wapf'),
                        'description'   => __('Should the price of the product or cart change when the user interacts with this field?','sw-wapf'),
                    ),
                ),

                'text'      => array(
                    array(
                        'type'          => 'text',
                        'id'            => 'default',
                        'label'         => __('Default value','sw-wapf'),
                        'description'   => __('The pre-set value of the field when the page loads.','sw-wapf'),
                    ),
                    array(
                        'type'          => 'text',
                        'id'            => 'placeholder',
                        'label'         => __('Placeholder text','sw-wapf'),
                        'description'   => __('Appears within the input field','sw-wapf')
                    ),
                    array(
                        'type'          => 'pricing',
                        'id'            => "pricing",
                        'label'         => __('Adjust pricing','sw-wapf'),
                        'description'   => __('Should the price of the product or cart change when the user interacts with this field?','sw-wapf'),
                    ),
                ),

                'textarea'      => array(
                    array(
                        'type'          => 'textarea',
                        'id'            => 'default',
                        'label'         => __('Default value','sw-wapf'),
                        'description'   => __('The pre-set value of the field when the page loads.','sw-wapf'),
                    ),
                    array(
                        'type'          => 'text',
                        'id'            => 'placeholder',
                        'label'         => __('Placeholder text','sw-wapf'),
                        'description'   => __('Appears within the input field','sw-wapf')
                    ),
                    array(
                        'type'          => 'pricing',
                        'id'            => "pricing",
                        'label'         => __('Adjust pricing','sw-wapf'),
                        'description'   => __('Should the price of the product or cart change when the user interacts with this field?','sw-wapf'),
                    ),
                ),

                'number'      => array(
                    array(
                        'type'          => 'number',
                        'id'            => 'default',
                        'label'         => __('Default value','sw-wapf'),
                        'description'   => __('The pre-set value of the field when the page loads.','sw-wapf'),
                    ),
                    array(
                        'type'          => 'text',
                        'id'            => 'placeholder',
                        'label'         => __('Placeholder text','sw-wapf'),
                        'description'   => __('Appears within the input field','sw-wapf')
                    ),
                    array(
                        'type'          => 'number',
                        'id'            => 'minimum',
                        'label'         => __('Minimum value','sw-wapf'),
                        'placeholder'   => __('No minimum','sw-wapf')
                    ),
                    array(
                        'type'          => 'number',
                        'id'            => 'maximum',
                        'label'         => __('Maximum value','sw-wapf'),
                        'placeholder'   => __('No maximum','sw-wapf')
                    ),
                    array(
                        'type'          => 'pricing',
                        'id'            => "pricing",
                        'label'         => __('Adjust pricing','sw-wapf'),
                        'description'   => __('Should the price of the product or cart change when the user interacts with this field?','sw-wapf'),
                    ),
                ),

                'email'     => array(
                    array(
                        'type'          => 'email',
                        'id'            => 'default',
                        'label'         => __('Default value','sw-wapf'),
                        'description'   => __('The pre-set value of the field when the page loads.','sw-wapf'),
                    ),
                    array(
                        'type'          => 'text',
                        'id'            => 'placeholder',
                        'label'         => __('Placeholder text','sw-wapf'),
                        'description'   => __('Appears within the input field','sw-wapf')
                    ),
                    $type === 'wapf_product' ?
                    array(
                        'type'          => 'pricing',
                        'id'            => "pricing",
                        'label'         => __('Adjust pricing','sw-wapf'),
                        'description'   => __('Should the price of the product or cart change when the user interacts with this field?','sw-wapf'),
                    ) : array(),
                ),

                'url'       => array(
                    array(
                        'type'          => 'url',
                        'id'            => 'default',
                        'label'         => __('Default value','sw-wapf'),
                        'description'   => __('The pre-set value of the field when the page loads.','sw-wapf'),
                    ),
                    array(
                        'type'          => 'text',
                        'id'            => 'placeholder',
                        'label'         => __('Placeholder text','sw-wapf'),
                        'description'   => __('Appears within the input field','sw-wapf')
                    ),
                    array(
                        'type'          => 'pricing',
                        'id'            => "pricing",
                        'label'         => __('Adjust pricing','sw-wapf'),
                        'description'   => __('Should the price of the product or cart change when the user interacts with this field?','sw-wapf'),
                    ),
                ),

                'select'    => array(
                    array(
                        'type'                  => 'options',
                        'id'                    => 'options',
                        'label'                 => __('Options','sw-wapf'),
                        'description'           => __('Add the options for this select list.','sw-wapf'),
                        'multi_option'          => false,
                        'show_pricing_options'  => true
                    )
                ),

                'checkboxes'  => array(
                    array(
                        'type'                  => 'options',
                        'id'                    => 'options',
                        'label'                 => __('Options','sw-wapf'),
                        'description'           => __('Each option is a checkbox.','sw-wapf'),
                        'multi_option'          => true,
                        'show_pricing_options'  => true
                    ),

                ),

                'radio'  => array(
                    array(
                        'type'                  => 'options',
                        'id'                    => 'options',
                        'label'                 => __('Options','sw-wapf'),
                        'description'           => __('Each option is a radio button.','sw-wapf'),
                        'multi_option'          => false,
                        'show_pricing_options'  => true
                    ),

                ),

            );

            $options = apply_filters('wapf/field_options', $options);

            foreach($options as &$group) {
                foreach($group as &$option) {
                    $option['is_field_setting'] = true;
                }
            }

            return $options;

        }

        public static function get_pricing_options() {

            $options = array(
                'fixed'     => array( 'label' => __('Flat fee', 'sw-wapf'), 'pro' => false ),
                'qt'        => array( 'label' => __('Quantity based (Pro only)', 'sw-wapf'), 'pro' => true ),
                'percent'   => array( 'label' => __('Percentage based (Pro only)', 'sw-wapf'), 'pro' => true ),
            );

            return $options;
        }

        public static function sanitize_value(Field $field,$value) {

            switch($field->type) {
                case 'checkboxes'   :
                case 'radio'        :
                case 'select'       :
                    return join(', ', Enumerable::from((array) $value)->select(function($v) use ($field) {
                        $choice = Enumerable::from($field->options['choices'])->firstOrDefault(function($choice) use($v) {
                            return $choice['slug'] === $v;
                        });
                        if($choice)
                            return esc_html($choice['label']);

                            return '';
                    })->toArray());
                case 'textarea'     : return sanitize_textarea_field(trim($value));
                case 'number'       : return filter_var(Helper::normalize_string_decimal($value),FILTER_SANITIZE_NUMBER_FLOAT,FILTER_FLAG_ALLOW_FRACTION);
                case 'true-false'   : return $value == '1' ? 'true' : 'false';
                case 'email'        : return sanitize_email(trim($value));
                default             : return sanitize_text_field(trim($value));
            }
        }

        public static function get_raw_field_value_from_request(Field $for_field, $clone_index = 0) {

            $field_name = 'field_' . $for_field->id . ($clone_index > 0 ? ('_clone_'.$clone_index):'');

            if(!isset($_REQUEST['wapf']) || !isset($_REQUEST['wapf'][$field_name]))
                return '';

            return $_REQUEST['wapf'][$field_name];
        }

        public static function pricing_value(Field $field, $base_price, $qty, $raw_value, $is_clone = false) {
            // Bail early
            if(empty($raw_value))
                return 0;

            // Checkbox wasn't checked.
            if($field->type === 'true-false' && $raw_value == '0')
                return 0;

            // If this isn't quantity pricing and it's a clone, skip pricing as we have already set the pricing on the 1st (main) item

            // It's a choice field, pricing is on the choices.
            if(!empty($field->options['choices'])) {

                $total = 0;

                foreach ((array) $raw_value as $rv) {

                    $choice = Enumerable::from($field->options['choices'])->firstOrDefault(function($choice) use($rv) {
                        return $choice['slug'] === $rv;
                    });

                    if(!$choice || $choice['pricing_type'] === 'none')
                        continue;

                    $total += self::do_pricing($choice['pricing_type'],$choice['pricing_amount'],$base_price,$qty);
                }

                return $total;

            }

            // Field is "normal" pricing field/
            return self::do_pricing($field->pricing->type,$field->pricing->amount,$base_price,$qty);

        }

        public static function value_to_string(Field $field, $raw_value, $include_price_label = true) {

            if($include_price_label) {

                // Pricing field has options. We'll append the pricing indication to the labels.
                if(!empty($field->options['choices'])) {
                    // Raw value is an array with the option text
                    $labels = array();

                    foreach ((array) $raw_value as $rv) {

                        $choice = Enumerable::from($field->options['choices'])->firstOrDefault(function($choice) use($rv) {
                            return $choice['slug'] === $rv;
                        });

                        if(!$choice)
                            continue;

                        if($choice['pricing_type'] === 'none')
                            $labels[] = $choice['label'];
                        else $labels[] = sprintf('%s (%s)', esc_html($choice['label']), Helper::format_pricing_hint($choice['pricing_type'],$choice['pricing_amount']));

                    }

                    return join(', ', $labels);
                }

                return sprintf('%s (%s)', self::sanitize_value($field,$raw_value), Helper::format_pricing_hint($field->pricing->type,$field->pricing->amount));
            }

            return self::sanitize_value($field,$raw_value);

        }

        private static function do_pricing($pricing_type, $amount, $base_price, $qty) {
            // Fixed fee
            return (float) $amount/$qty;
        }

    }
}