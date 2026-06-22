<?php

namespace Alexhalchenko\Uuid\Fieldtypes;

use Statamic\Facades\Addon;
use Statamic\Fields\Fieldtype;
use Statamic\Support\Str;

class Uuid extends Fieldtype
{
    protected $icon = 'fieldtype-text';

    // Reuse the built-in "text" CP component — no custom Vue/JS to break.
    protected $component = 'text';

    protected $configFields = [
        'prefix' => [
            'type' => 'text',
            'display' => 'Prefix',
            'instructions' => 'Override the default prefix for this field. Leave blank to use the addon default.',
        ],
        'format' => [
            'type' => 'select',
            'display' => 'Format',
            'instructions' => 'Override the default format for this field.',
            'options' => [
                'uuid' => 'UUID',
                'short' => 'Short ID',
            ],
        ],
    ];

    public function preProcess($data)
    {
        return $data ?: $this->generate();
    }

    public function process($data)
    {
        return $data ?: $this->generate();
    }

    protected function generate(): string
    {
        $settings = Addon::get('alexhalchenko/uuid')?->settings();

        $prefix = $this->config('prefix') ?: (string) ($settings?->get('prefix') ?? '');
        $format = $this->config('format') ?: ($settings?->get('format') ?? 'uuid');

        $id = $format === 'short'
            ? Str::lower(Str::random(8))
            : (string) Str::uuid();

        return $prefix.$id;
    }
}
