<?php

namespace App\Models;

use DateTime;
use DateTimeZone;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Facades\DB;
use ReflectionClass;

class Model extends EloquentModel
{
    protected $guarded = ['id', 'chain_id'];

    public static $map = [
        'store' => Store::class,
        'product' => Product::class,
        'brand' => Brand::class,
        'category' => Category::class,
        'tag' => Tag::class
    ];

    public static function getClass()
    {
        return get_called_class();
    }

    public static function getConstants($key)
    {
        $key = strtoupper($key);
        $class = new ReflectionClass(static::getClass());
        $constants = array_filter($class->getConstants(), function ($constant) use ($key) {
            return substr($constant, 0, strlen($key)) == $key;
        }, ARRAY_FILTER_USE_KEY);
        return array_combine($constants, $constants);
    }

    public static function getConstantsWithIndices($key, int $startPosition = 0)
    {
        $key = strtoupper($key);
        $class = new ReflectionClass(static::getClass());
        $constants = array_filter($class->getConstants(), function ($constant) use ($key) {
            return substr($constant, 0, strlen($key)) == $key;
        }, ARRAY_FILTER_USE_KEY);
        $indices = range($startPosition, count($constants)-1);
        return array_combine($indices, $constants);
    }


    public static function getEnum($column)
    {
        $table = (new static)->getTable();
        $type = DB::select(DB::raw("SHOW COLUMNS FROM $table WHERE Field = '{$column}'"))[0]->Type;
        preg_match('/^enum\((.*)\)$/', $type, $matches);
        $enum = array();
        foreach (explode(',', $matches[1]) as $value) {
            $v = trim($value, "'");
            $enum = array_add($enum, $v, $v);
        }
        return $enum;
    }

    public function getCreatedAtLocalAttribute()
    {
        return (new DateTime($this->created_at))
            ->setTimezone(new DateTimeZone(config('app.timezone_local')))
            ->format("Y-m-d H:i a");
    }

    public function getUpdatedAtLocalAttribute()
    {
        return (new DateTime($this->updated_at))
            ->setTimezone(new DateTimeZone(config('app.timezone_local')))
            ->format("Y-m-d H:i a");
    }

    public function getLocalDate($date)
    {
        return (new DateTime($date))
            ->setTimezone(new DateTimeZone(config('app.timezone_local')))
            ->format("Y-m-d H:i a");
    }
}
