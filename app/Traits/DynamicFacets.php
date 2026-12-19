<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait DynamicFacets
{
	/**
	 * Uniwersalne pobieranie faset dla dowolnego modelu i kolumny (np. status, type, category).
	 *
	 * @param string|Model $model Klasa modelu (np. \App\Models\Lead::class)
	 * @param string $column Nazwa kolumny do fasetowania (default: 'status')
	 */
	public function getFacets($model, string $column = 'status')
	{
		$query = $model::query();

		return $query->select($column, DB::raw('count(*) as count'))
			->groupBy($column)->get()
			->keyBy($column)->map(fn($item) => [
				'value' => $item->{$column},
				'label' => ucfirst($item->{$column}),
				'count' => $item->count,
			]);
	}

	/**
	 * Uniwersalne pobieranie faset z uwzględnieniem dynamicznego wyszukiwania po wskazanych kolumnach.
	 *
	 * @param Request $request Obiekt żądania z parametrem 'search'
	 * @param string|Model $model Klasa modelu (np. \App\Models\Lead::class)
	 * @param string $column Nazwa kolumny do fasetowania (np. 'status')
	 * @param array $searchColumns Tablica kolumn, po których ma filtrować wyszukiwarka
	 */
	public function getFacetsWithSearch(Request $request, $model, string $column = 'status', array $searchColumns = ['name', 'email'])
	{
		$search = $request->input('search');
		$query = $model::query();

		return $query->select($column, DB::raw('count(*) as count'))
			->when(!empty($search), function ($q) use ($search, $searchColumns) {
				$q->where(function ($sub) use ($search, $searchColumns) {
					foreach ($searchColumns as $index => $searchColumn) {
						if ($index === 0) {
							$sub->where($searchColumn, 'like', "%{$search}%");
						} else {
							$sub->orWhere($searchColumn, 'like', "%{$search}%");
						}
					}
				});
			})
			->groupBy($column)
			->get()
			->map(fn($item) => [
				'value' => $item->{$column},
				'label' => ucfirst($item->{$column}),
				'count' => $item->count,
			]);
	}

	/**
	 * Uniwersalne fasetowanie ze złączeniem na czystą nazwę tabeli (bez modelu relacji).
	 *
	 * @param string $model Klasa głównego modelu (np. \App\Models\Lead::class)
	 * @param string $relationTable Nazwa tabeli powiązanej (np. 'statuses' lub 'lead_statuses')
	 * @param string $foreignKey Klucz obcy w głównej tabeli (np. 'status_id')
	 * @param string $labelColumn Kolumna z tabeli relacji ('lead_statuses') używana jako etykieta (default: 'name')
	 */
	public function getRelationFacets(string $model, string $relationTable, string $foreignKey, string $labelColumn = 'name')
	{
		$mainTable = (new $model)->getTable();

		return $model::query()
			->join($relationTable, "{$mainTable}.{$foreignKey}", '=', "{$relationTable}.id")
			->select(
				"{$relationTable}.id",
				"{$relationTable}.{$labelColumn} as label_value",
				DB::raw('count(*) as count')
			)
			->groupBy("{$relationTable}.id", "{$relationTable}.{$labelColumn}")
			->get()
			->keyBy('id')
			->map(fn($item) => [
				'value' => $item->id,
				'label' => ucfirst($item->label_value),
				'count' => $item->count,
			]);
	}

	/**
	 * Uniwersalne fasetowanie zwracające strukturę oraz dane z tabeli relacji.
	 */
	public function getRelationFacetsRaw(string $model, string $relationTable, string $foreignKey, string $labelColumn = 'name')
	{
		$counts = $model::query()
			->select($foreignKey, DB::raw('count(*) as count'))
			->whereNotNull($foreignKey)->groupBy($foreignKey)
			->get()->pluck('count', $foreignKey);

		$relationItems = DB::table($relationTable)->whereIn('id', $counts->keys())->get();

		return $relationItems->map(fn($item) => [
			'value' => $item->id,
			'label' => ucfirst($item->{$labelColumn} ?? ''),
			'count' => $counts[$item->id] ?? 0,
			'raw'   => (array) $item,
		]);
	}
}
