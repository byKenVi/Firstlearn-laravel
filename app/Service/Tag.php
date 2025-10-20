<?php

namespace App\Service;

class Tag
{
    protected string $row;
    public function __construct(string $row)
    {
        $this->row = $row;
    }
    public function toarray(): array
    {
        $nvrow = str_replace("|", ",", $this->row);
        $nvrow = explode(",", $nvrow);
        $nvrow = array_filter(array_map('trim', $nvrow));
        return array_values(array_unique($nvrow));
    }
}

