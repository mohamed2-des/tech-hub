<?php

namespace App\Core\Traits;

trait Filterable
{
    public static array $filtersCols = [];
    public static array $multiFiltersCols = ['id'];

    public static $searchDate = null;

    public static function getFiltersCols()
    {
        return array_unique(static::$filtersCols);
    }

    public static function getMultiFiltersCols()
    {
        return array_unique(static::$multiFiltersCols);
    }

    public function searchWordsFilter($query)
    {
        $tableName = $this->getTable();
        return $query
            ->when(request()->search, function ($query) use ($tableName) {
                $searchCols = property_exists($this, 'searchCols') ? static::$searchCols : [];
                $query
                    ->where(function ($query) use ($tableName, $searchCols) {
                        foreach ($searchCols as $column) {
                            $query->orWhere("$tableName.$column", 'like', '%' . request()->search . '%');
                        }
                    });
            });
    }

    public function searchSelectFilter($query)
    {
        $tableName = $this->getTable();
        return $query
            ->where(function ($query) use ($tableName) {
                // فلترة الأعمدة العادية (قيمة واحدة)
                foreach (self::getFiltersCols() as $column) {
                    if (request($column) !== null) {
                        $query->where("$tableName.$column", request($column));
                    }
                }

                // فلترة الأعمدة متعددة القيم
                foreach (self::getMultiFiltersCols() as $column) {
                    if (request($column) !== null) {
                        $ids = is_array(request($column))
                            ? request($column)
                            : explode(',', request($column));

                        $query->whereIn("$tableName.$column", $ids);
                    }
                }
            });
    }

    public function searchDateFilter($query)
    {
        $tableName = $this->getTable();
        return $query->when(static::$searchDate, function ($query) use ($tableName) {
            $query
                ->when(request()->date_from, function ($q) use ($tableName) {
                    $q->whereDate("$tableName.date", '>=', request()->date_from);
                })
                ->when(request()->date_to, function ($q) use ($tableName) {
                    $q->whereDate("$tableName.date", '<=', request()->date_to);
                });
        });
    }

    public function scopeFilter($query)
    {
        $query = $this->searchWordsFilter($query);
        $query = $this->searchSelectFilter($query);
        return $this->searchDateFilter($query);
    }
}
