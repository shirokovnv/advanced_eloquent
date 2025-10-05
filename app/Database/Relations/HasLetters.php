<?php

declare(strict_types=1);

namespace App\Database\Relations;

use App\Models\Letter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Str;

class HasLetters extends Relation
{
    public function __construct(
        Model $parent,
        private readonly string $attribute,
    ) {
        parent::__construct($parent->newQuery(), new Letter());
    }

    public function getEager(): Collection
    {
        // Создаём коллекцию букв от 'А' до 'Я'
        $letters = collect(range(1040, 1071))->map(fn($code) => mb_chr($code, 'UTF-8'))->toArray();

        return new Collection($letters);
    }

    public function addConstraints()
    {
    }

    public function addEagerConstraints(array $models)
    {
    }

    public function initRelation(array $models, $relation): array
    {
        foreach ($models as $model) {
            $model->setRelation($relation, $this->related->newCollection());
        }

        return $models;
    }

    public function match(array $models, Collection $results, $relation): array
    {
        foreach ($models as $parent) {
            $collection = $parent->getRelation($relation);

            foreach ($results as $letter) {
                if (false !== mb_stripos($parent->getAttribute($this->attribute), $letter)) {
                    $collection->push($letter);
                }
            }
        }

        return $models;
    }

    public function getResults()
    {
        return $this->query->get();
    }
}
