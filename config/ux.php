<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Jiny UX Components Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for Jiny UX components.
    | You can customize the behavior and appearance of components here.
    |
    */

    'enabled' => true,

    /*
    |--------------------------------------------------------------------------
    | Component Prefix
    |--------------------------------------------------------------------------
    |
    | The prefix to use for all UX components. By default, components
    | are available as <x-component-name> in Blade templates.
    |
    */

    'prefix' => 'x',

    /*
    |--------------------------------------------------------------------------
    | Default CSS Classes
    |--------------------------------------------------------------------------
    |
    | Default CSS classes to apply to components. These can be overridden
    | on a per-component basis.
    |
    */

    'default_classes' => [
        'btn' => 'btn',
        'btn-primary' => 'btn btn-primary',
        'btn-secondary' => 'btn btn-secondary',
        'btn-success' => 'btn btn-success',
        'btn-danger' => 'btn btn-danger',
        'btn-warning' => 'btn btn-warning',
        'btn-info' => 'btn btn-info',
        'btn-light' => 'btn btn-light',
        'btn-dark' => 'btn btn-dark',
        'form-control' => 'form-control',
        'form-group' => 'form-group',
        'card' => 'card',
        'card-header' => 'card-header',
        'card-body' => 'card-body',
        'alert' => 'alert',
        'alert-success' => 'alert alert-success',
        'alert-danger' => 'alert alert-danger',
        'alert-warning' => 'alert alert-warning',
        'alert-info' => 'alert alert-info',
    ],

    /*
    |--------------------------------------------------------------------------
    | Icon Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for icons used in components.
    |
    */

    'icons' => [
        'enabled' => true,
        'library' => 'fontawesome', // fontawesome, bootstrap-icons, heroicons
        'prefix' => 'fas fa-',
        'default_icons' => [
            'save' => 'save',
            'reset' => 'undo',
            'delete' => 'trash',
            'edit' => 'edit',
            'create' => 'plus',
            'back' => 'arrow-left',
            'help' => 'question-circle',
            'info' => 'info-circle',
            'warning' => 'exclamation-triangle',
            'success' => 'check-circle',
            'error' => 'times-circle',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Form Configuration
    |--------------------------------------------------------------------------
    |
    | Default configuration for form components.
    |
    */

    'forms' => [
        'validation' => [
            'enabled' => true,
            'show_errors' => true,
            'error_class' => 'is-invalid',
            'success_class' => 'is-valid',
        ],
        'labels' => [
            'show_required_asterisk' => true,
            'required_class' => 'text-danger',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Component Defaults
    |--------------------------------------------------------------------------
    |
    | Default attributes for specific components.
    |
    */

    'components' => [
        'btn-save' => [
            'type' => 'submit',
            'class' => 'btn btn-success',
            'icon' => 'save',
            'text' => '저장',
        ],
        'btn-reset' => [
            'type' => 'reset',
            'class' => 'btn btn-secondary',
            'icon' => 'undo',
            'text' => '초기화',
        ],
        'btn-delete' => [
            'type' => 'button',
            'class' => 'btn btn-danger',
            'icon' => 'trash',
            'text' => '삭제',
        ],
        'switch' => [
            'on_text' => 'ON',
            'off_text' => 'OFF',
            'size' => 'normal', // small, normal, large
        ],
        'input-number' => [
            'min' => 0,
            'max' => 9999999,
            'step' => 1,
        ],
    ],

];