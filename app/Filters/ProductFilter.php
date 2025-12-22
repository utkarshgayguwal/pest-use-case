<?php

namespace App\Filters;

class ProductFilter extends QueryFilter
{
    public function name($value)
{
    return $this->builder->where('name', 'LIKE', "%{$value}%");
}

    public function description($value)
{
    return $this->builder->where('description', 'LIKE', "%{$value}%");
}

    public function price($value)
{
    if (str_contains($value, ',')) {
        $values = explode(',', $value);
        return $this->builder->whereBetween('price', $values);
    }
    return $this->builder->where('price', $value);
}

    public function stock($value)
{
    if (str_contains($value, ',')) {
        $values = explode(',', $value);
        return $this->builder->whereBetween('stock', $values);
    }
    return $this->builder->where('stock', $value);
}
}