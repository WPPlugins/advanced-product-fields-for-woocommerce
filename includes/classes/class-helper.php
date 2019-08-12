<?php

namespace SW_WAPF\Includes\Classes {

    class Helper
    {

        public static function get_all_roles() {

            $roles = get_editable_roles();

            return Enumerable::from($roles)->select(function($role, $id) {
                return array('id' => $id,'text' => $role['name']);
            })->toArray();
        }

        public static function cpt_to_string($cpt){

            return __('Product','sw-wapf');

        }

        /**
         * Converts an object or array to a string suitable to print in a HTML attribute.
         * @param $thing Object or array
         * @return string
         */
        public static function thing_to_html_attribute_string($thing){

            $encoded = wp_json_encode($thing);
            return function_exists('wc_esc_json') ? wc_esc_json($encoded) : _wp_specialchars($encoded, ENT_QUOTES, 'UTF-8', true);

        }

        public static function format_pricing_hint($type, $amount) {

            if(empty($amount))
                $amount = 0;

            $price_display_options = Woocommerce_Service::get_price_display_options();

            $price_output = sprintf(
                $price_display_options['format'],
                $price_display_options['symbol'],
                number_format($amount,$price_display_options['decimals'], $price_display_options['decimal'],$price_display_options['thousand'])
            );

            $sign = '+';

            return sprintf('%s%s',$sign,$price_output);

        }

        /**
         * Normalize string decimal
         *
         * Changes 'xx.xxx,xx' to 'xxxxx.xx'
         *
         */
        public static function normalize_string_decimal($number)
        {
            return preg_replace('/\.(?=.*\.)/', '', (str_replace(',', '.', $number)));
        }

    }
}