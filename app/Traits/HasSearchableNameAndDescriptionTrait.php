<?php

namespace App\Traits;

trait HasSearchableNameAndDescriptionTrait
{
    public function setSearchableNameAndDescription($name, $description): void
    {
        $this->searchable_name = '';
        $this->searchable_description = '';

        $name = is_array($name) ? $name : (array) $name;
        foreach ($name as $value) {
            if (is_string($value) && $value !== '') {
                $this->searchable_name .= $value . ' ';
            }
        }

        $description = is_array($description) ? $description : (array) $description;
        foreach ($description as $value) {
            if (is_string($value) && $value !== '') {
                $this->searchable_description .= $value . ' ';
            }
        }

        $this->searchable_name = trim($this->searchable_name);
        $this->searchable_description = trim($this->searchable_description);
    }
}
