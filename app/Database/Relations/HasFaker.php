<?php

declare(strict_types=1);

namespace App\Database\Relations;

use Closure;
use Faker\Factory;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

class HasFaker extends Relation
{
    public function __construct(
        Model $parent,
        string $relatedClass,
        private readonly int $min,
        private readonly int $max,
        private Closure $factory,
    ) {
        if ($min <= 0 || $max <= 0) {
            throw new \InvalidArgumentException('Minimum and maximum value must be positive integers.');
        }

        if ($min > $max) {
            throw new \InvalidArgumentException('Minimum and maximum value must be ordered correctly.');
        }

        /** @var Model $related */
        $related = new $relatedClass;
        $query = $related->newQuery();

        parent::__construct($query, $parent);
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

    public function match(array $models, EloquentCollection $results, $relation): array
    {
        foreach ($models as $parent) {
            $collection = $this->getResults();
            $parent->setRelation($relation, $collection);
        }

        return $models;
    }

    public function getResults()
    {
        $faker = Factory::create('ru_RU');
        $collection = $this->related->newCollection();
        $count = random_int($this->min, $this->max);

        for ($i = 0; $i < $count; $i++) {
            $attributes = call_user_func($this->factory, $faker, $i);
            $collection->push($this->related->newInstance($attributes));
        }

        return $collection;
    }
}
