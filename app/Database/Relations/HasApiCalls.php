<?php

declare(strict_types=1);

namespace App\Database\Relations;

use App\Models\Concerns\WithRandomDate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Http;

class HasApiCalls extends Relation
{
    use WithRandomDate;

    private const BASE_URL = 'https://jsonplaceholder.typicode.com';

    private array $eagerMatchIds = [];

    public function __construct(
        Model $parent,
        private readonly string $relatedClass,
        private readonly string $apiEndpoint,
        private readonly string $matchKey
    )
    {
        parent::__construct($parent->newQuery(), $parent);
    }

    public function addConstraints()
    {
    }

    public function addEagerConstraints(array $models)
    {
        $this->eagerMatchIds = collect($models)->pluck('id')->toArray();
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
        foreach ($models as $model) {
            $related = $results->filter(
                fn (Model $relatedModel) => $model->getKey() === $relatedModel->{$this->matchKey}
            );

            $model->setRelation($relation, $related);
        }

        return $models;
    }

    public function getEager(): EloquentCollection
    {
        return $this->getResults();
    }

    public function getResults(): EloquentCollection
    {
        $response = Http::get(self::BASE_URL . $this->apiEndpoint);

        if ($response->successful()) {
            $data = $response->json();

            $collection = new EloquentCollection(array_map(function ($item) {
                return new $this->relatedClass($item + ['date' => $this->randomDate(10) ]);
            }, $data));

            return $collection->filter(fn ($model) => in_array($model->{$this->matchKey}, $this->eagerMatchIds));
        }

        return new EloquentCollection();
    }
}
