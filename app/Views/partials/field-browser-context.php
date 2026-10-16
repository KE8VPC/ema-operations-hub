<?php $fieldBrowserContext=\App\Core\FieldBrowserContext::current(); ?>
<script src="<?=\App\Core\View::e(\App\Core\Url::to('public/assets/field-context.js?v=1'))?>" data-field-context="<?=\App\Core\View::e(json_encode($fieldBrowserContext,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_THROW_ON_ERROR))?>"></script>
