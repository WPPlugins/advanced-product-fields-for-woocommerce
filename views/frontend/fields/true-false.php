<?php
/** @var array $model */
?>

<input type="hidden" value="0" name="wapf[field_<?php echo $model['field']->id;?>]" />
<input type="checkbox" value="1" <?php echo $model['field_attributes']; ?> />
<?php if(!empty($model['field']->options['message'])){ ?>
<label class="wapf-checkbox-label" for="wapf_field_<?php echo $model['field']->id; ?>">
    <?php echo esc_html($model['field']->options['message']); ?>
</label>
<?php } ?>