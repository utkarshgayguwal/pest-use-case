<?php

namespace App\Filters;

class CategoryFilter extends QueryFilter
{
    public function name($value)
{
    return $this->builder->where('name', 'LIKE', "%{$value}%");
}

    public function description($value)
{
    return $this->builder->where('description', 'LIKE', "%{$value}%");
}
}