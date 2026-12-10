<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioContent extends Model
{
    protected $table = 'portfolio_content';

    protected $fillable = [
        'key',
        'value',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    public static function getContent(string $key): array
    {
        $content = static::query()->where('key', $key)->first();

        return $content?->value ?? config("portfolio.{$key}");
    }
}
