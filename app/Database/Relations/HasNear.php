<?php

declare(strict_types=1);

namespace App\Database\Relations;

use App\Geo\Distance;
use App\Models\Concerns\Locatable;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

class HasNear extends Relation
{
    public function __construct(
        Model&Locatable $parent,
        Model&Locatable $related,
        private Distance $threshold,
    ) {
        parent::__construct($related->newQuery(), $parent);
    }

    /** @param Model&Locatable[] $models */
    public function addEagerConstraints(array $models): void
    {
        $this->query->where(function(Builder $query) use ($models) {
            foreach ($models as $parent) {
                $distance_expr = <<<SQL
					ST_Distance_Sphere(
						`location`,
						point({$parent->coordinates()->longitude}, {$parent->coordinates()->latitude})
					)
				SQL;
                $query->orWhereRaw("{$distance_expr} < {$this->threshold}");
            }
        });
    }

    /**
     * @param Model&Locatable[] $models
     * @param EloquentCollection<int,Model&Locatable> $results
     * @param string $relation
     * @return Model&Locatable[]
     */
    public function match(array $models, EloquentCollection $results, $relation): array
    {
        foreach ($models as $parent) {
            $collection = $this->related->newCollection();

            foreach ($results as $related) {
                if ($parent->distance($related)->lte($this->threshold)) {
                    $collection->push(clone $related);
                }
            }

            $parent->setRelation($relation, $collection);
        }

        return $models;
    }

    public function addConstraints()
    {
    }

    public function initRelation(array $models, $relation)
    {
        foreach ($models as $model) {
            $model->setRelation($relation, $this->related->newCollection());
        }

        return $models;
    }

    public function getResults()
    {
        $this->query->get();
    }
}
