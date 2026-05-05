<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class StoreSetting extends Model
{
    protected $fillable = [
        'store_name',
        'store_address',
        'store_phone',
        'store_logo',
        'email',
        'receipt_footer',
        'receipt_paper_size',
        'currency',
        'timezone',
        'tax_percent',
        'receipt_options',
    ];

    protected function casts(): array
    {
        return [
            'tax_percent' => 'integer',
            'receipt_options' => 'array',
        ];
    }

    public static function current(): self
    {
        return self::query()->first() ?? new self([
            'store_name' => 'SOLATIP',
            'store_address' => 'Solusi POS Terpadu',
            'receipt_footer' => 'Terima kasih',
            'receipt_paper_size' => '80',
            'currency' => 'IDR',
            'timezone' => 'Asia/Jakarta',
        ]);
    }

    public function logoUrl(): ?string
    {
        return $this->store_logo ? Storage::url($this->store_logo) : null;
    }
}
