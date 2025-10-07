<?php

declare(strict_types=1);

namespace App\Database\Relations;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

class HasManyByIds extends Relation
{
    public function __construct(
        Model $parent,
        string $relatedClass,
        private readonly string $foreignKey,
        private readonly string $localKey = 'id'
    )
    {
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
        $ids = collect($models)
            ->flatMap(fn($model) => explode(',', $model->{$this->foreignKey}))
            ->unique();

        $this->query->whereIn($this->localKey, $ids);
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
        $results = $results->keyBy($this->localKey);

        foreach ($models as $model) {
            $related = $this->related->newCollection();

            foreach (explode(',', $model->{$this->foreignKey}) as $fk) {
                if ($results->has($fk)) {
                    $related->push(clone $results->get($fk));
                }
            }

            $model->setRelation($relation, $related);
        }

        return $models;
    }

    public function getResults()
    {
        return $this->query->get();
    }
}
