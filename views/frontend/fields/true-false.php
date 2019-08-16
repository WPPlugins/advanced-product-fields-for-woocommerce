<?php
/** @var array $model */
?>
<div class="wapf-checkable">
    <input type="hidden" value="0" name="wapf[field_<?php echo $model['field']->id;?>]" />
    <label class="wapf-checkbox-label" for="wapf_field_<?php echo $model['field']->id; ?>">
        <input id="wapf_field_<?php echo $model['field']->id; ?>" type="checkbox" value="1" <?php echo $model['field_attributes']; ?> />
        <?php if(!empty($model['field']->options['message'])){ ?>
            <span class="wapf-label-text">
                <?php echo esc_html($model['field']->options['message']) . ($model['field']->pricing_enabled() ? ' <span class="wapf-pricing-hint">('. \SW_WAPF\Includes\Classes\Helper::format_pricing_hint($model['field']->pricing->type, $model['field']->pricing->amount) .')</span>' : ''); ?>
            </span>
        <?php } ?>
    </label>
</div>