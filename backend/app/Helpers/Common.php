<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class Common
{
    public static function Slug($string)
    {
        $string = preg_replace('/[!@#$%^&*()_.\-+=?><|":;\,\'\/~`}{\][\\\]/', '_', $string);
        $string = preg_replace('/\s+/', ' ', $string);
        $string = str_replace(' ', '_', $string);
        $string = preg_replace('/_{2,}/', '_', $string);
        $string = rtrim($string, '_');
        $string = ltrim($string, '_');
        return Str::lower($string);
    }

    public static function ImageUpload($image, $imageUrl)
    {
        $imageManager = new ImageManager(new Driver());
        $img = $imageManager->read($image->getRealPath());
        $img->toWebp(90)->save(public_path($imageUrl));
    }

    public static function ImageUploadSize($image, $width, $height, $imageUrl)
    {
        $imageManager = new ImageManager(new Driver());
        $img = $imageManager->read($image->getRealPath());
        $img->resize($width, $height, function ($constraints) {
            $constraints->aspectRatio();
        })->toWebp(90)->save(public_path($imageUrl));
    }

    public static function numberFormat($number, $decimals = 0)
    {
        $exploded = explode('.', number_format($number, $decimals, '.', ''));
        $integer = $exploded[0];
        $decimal = $exploded[1] ?? '00';

        $lastThree = substr($integer, -3);
        $restUnits = substr($integer, 0, -3);

        if ($restUnits != '') {
            $restUnits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $restUnits) . ',';
        }

        return $restUnits . $lastThree . '.' . $decimal;
    }

    public static function getDiscountPrice($price, $discount)
    {
        if ($discount > 0) {
            $discountAmount = ($price * $discount) / 100;
            return Common::numberFormat($price - $discountAmount, 2);
        }
        return $price;
    }
}
