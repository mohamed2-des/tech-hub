<?php

namespace App\Models;

use App\Core\Traits\Filterable;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\InteractsWithMedia;

class BaseModel extends Model implements HasMedia
{
    use Filterable , InteractsWithMedia , HasTranslations;

    protected bool $withGenerateCode = false;
    protected $codeName = 'code';
    protected $codeFormat = [
        'prefix' => '',
        'start' => 1,
        'digits' => 6,
        'end' => "#",
    ];

    protected function generateCode()
    {
        $format = $this->codeFormat;

        $prefix = $format['prefix'] ?? '';
        $digits = $format['digits'] ?? 4;
        $end = $format['end'] ?? '';

        $randomNumber = str_pad(
            random_int(0, pow(10, $digits) - 1), // cryptographically secure random int
            $digits,
            '0',
            STR_PAD_LEFT
        );
        return $prefix . $randomNumber . $end;
    }



    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if ($model->withGenerateCode) {
                $model->{$model->codeName} = $model->generateCode();
            }
        });
    }





}
