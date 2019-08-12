<?php

namespace SW_WAPF\Includes\Models {

    use SW_WAPF\Includes\Classes\Enumerable;
    use SW_WAPF\Includes\Classes\Helper;

    if (!defined('ABSPATH')) {
        die;
    }

    class Field
    {

        /** @var string */
        public $id;

        /** @var string */
        public $key;

        /** @var string */
        public $label;

        /** @var string */
        public $description;

        /** @var string */
        public $type;

        /** @var bool */
        public $required;

        /** @var mixed[] */
        public $options;

        /** @var Conditional[] */
        public $conditionals;

        /** @var string */
        public $class;

        /** @var int */
        public $width;

        /** @var FieldPricing */
        public $pricing;

        public function __construct()
        {
            $this->label = '';
            $this->options = [];
            $this->conditionals = [];
            $this->pricing = new FieldPricing();
        }

        public function pricing_enabled() {

            // For fields with "choices" like select list, radio buttons and checkboxes.
            if(!empty($this->options['choices']))
                return Enumerable::from($this->options['choices'])->any(function($choice){
                    return isset($choice['pricing_type']) && $choice['pricing_type'] !== 'none';
                });

            return $this->pricing->enabled;

        }

    }
}