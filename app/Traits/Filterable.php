<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

trait Filterable
{
    /**
     * Nazwa tabeli modelu np. 'users'
     */
    public function getModelTableName(Builder $query): string
    {
        return $query->getModel()->getTable() ?? 'users';
    }

    /**
     * Nazwa column modelu
     */
    public function getModelColumns(Builder $query): array
    {
        $table = $query->getModel()->getTable();

        return Schema::getColumnListing($table);
    }

    /**
     * Główny, zaawansowany scope do filtrów i sortowania
     */
    public function scopeSearchFilters(Builder $query, array $filters, array $searchableFields = ['id', 'name', 'slug', 'email', 'username', 'title', 'description', 'status', 'question', 'price', 'content', 'excerpt']): Builder
    {
        return $query
            ->filterByStatus($filters['status'] ?? null)
            ->filterBySearch($filters['search'] ?? null, $searchableFields)
            ->filterByDateRange($filters['date_from'] ?? null, $filters['date_to'] ?? null)
            ->filterByRoles($filters['roles'] ?? null)
            ->filterByVerified($filters['filter_verified'] ?? null)
            ->filterByTwoFactor($filters['filter_2fa'] ?? null)
            ->filterByPriceRange($filters['price_from'] ?? null, $filters['price_to'] ?? null)
            ->sortByNull($filters['sort_by'] ?? null, $filters['sort_dir'] ?? null);
    }

    /**
     * Filtr statusu obsługuje zarówno zwykłą kolumnę, jak i relację eloquent
     */
    public function scopeFilterByStatus(Builder $query, mixed $status, $columnName = 'status'): Builder
    {
        if (blank($status)) {
            return $query;
        }

        $model = $query->getModel();

        if (method_exists($model, 'status')) {
            return $query->whereHas('status', function ($q) use ($status, $columnName) {
                is_array($status)
                    ? $q->whereIn($columnName, $status)
                    : $q->where($columnName, $status);
            });
        }

        $tableName = $this->getModelTableName($query);
        $columns = $this->getModelColumns($query);

        if (!in_array('status', $columns)) {
            return $query;
        }

        return is_array($status)
            ? $query->whereIn("{$tableName}.status", $status)
            : $query->where("{$tableName}.status", $status);
    }

    /**
     * Filtr wyszukiwania tekstowego
     */
    public function scopeFilterBySearch(Builder $query, ?string $search, array $searchableFields = ['name', 'email', 'username', 'title', 'description']): Builder
    {
        if (blank($search)) {
            return $query;
        }

        $tableName = $this->getModelTableName($query);
        $columns = $this->getModelColumns($query);

        return $query->where(function ($q) use ($search, $tableName, $searchableFields, $columns) {
            foreach ($searchableFields as $field) {
                if (in_array($field, $columns)) {
                    $q->orWhere("{$tableName}.{$field}", 'like', "%{$search}%");
                }
            }
        });
    }

    /**
     * Filtr verified
     */
    public function scopeFilterByVerified(Builder $query, mixed $filter_verified): Builder
    {
        $columns = $this->getModelColumns($query);

        if (!in_array('email_verified_at', $columns)) {
            return $query;
        }

        return $query->when($filter_verified, function ($query, $verified) {
            if ($verified === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($verified === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        });
    }

    /**
     * Filtr 2fa
     */
    public function scopeFilterByTwoFactor(Builder $query, mixed $filter_2fa): Builder
    {
        $columns = $this->getModelColumns($query);

        if (!in_array('two_factor_confirmed_at', $columns)) {
            return $query;
        }

        return $query->when($filter_2fa, function ($query, $twoFactor) {
            if ($twoFactor === 'enabled') {
                $query->whereNotNull('two_factor_confirmed_at');
            } elseif ($twoFactor === 'disabled') {
                $query->whereNull('two_factor_confirmed_at');
            }
        });
    }

    /**
     * Filtr zakresu dat
     */
    public function scopeFilterByDateRange(Builder $query, ?string $dateFrom, ?string $dateTo): Builder
    {
        $tableName = $this->getModelTableName($query);

        $query->when($dateFrom, function ($q, $from) use ($tableName) {
            $q->whereDate("{$tableName}.created_at", '>=', $from);
        });

        $query->when($dateTo, function ($q, $to) use ($tableName) {
            $q->whereDate("{$tableName}.created_at", '<=', $to);
        });

        return $query;
    }

    /**
     * Filtr zakresu kwot
     */
    public function scopeFilterByPriceRange(Builder $query, ?string $priceFrom, ?string $priceTo, string $column = 'price'): Builder
    {
        $tableName = $this->getModelTableName($query);

        $query->when($priceFrom, function ($q, $from) use ($tableName, $column) {
            $q->where("{$tableName}.{$column}", '>=', $from);
        });

        $query->when($priceTo, function ($q, $to) use ($tableName, $column) {
            $q->where("{$tableName}.{$column}", '<=', $to);
        });

        return $query;
    }

    /**
     * Filtr ról (Dowolna z wybranych ról - OR)
     */
    public function scopeFilterByRoles(Builder $query, mixed $roles): Builder
    {
        if (blank($roles)) {
            return $query;
        }

        if (method_exists($query->getModel(), 'hasNamedRole')) {
            return $query->role($roles);
        }

        return $query->whereHas('roles', function ($q) use ($roles) {
            is_array($roles)
                ? $q->whereIn('name', $roles)
                : $q->where('name', $roles);
        });
    }

    /**
     * Filtr ról (Wszystkie wybrane role jednocześnie - AND)
     */
    public function scopeFilterByRolesAll(Builder $query, mixed $roles): Builder
    {
        if (blank($roles)) {
            return $query;
        }

        $rolesArray = is_array($roles) ? array_values($roles) : [$roles];

        if (method_exists($query->getModel(), 'hasNamedRole')) {
            foreach ($rolesArray as $role) {
                $query->role($role);
            }
            return $query;
        }

        foreach ($rolesArray as $role) {
            $query->whereHas('roles', function ($q) use ($role) {
                $q->where('name', $role);
            });
        }

        return $query;
    }

    /**
     * Standardowe sortowanie wyników
     */
    public function scopeSortBy(Builder $query, ?string $sortBy, ?string $sortDir): Builder
    {
        $tableName = $this->getModelTableName($query);
        $columns = $this->getModelColumns($query);

        $column = $sortBy ?? 'created_at';
        $sortDir = strtolower($sortDir ?? 'desc') === 'asc' ? 'asc' : 'desc';

        if (in_array($column, $columns)) {
            return $query->orderBy("{$tableName}.{$column}", $sortDir);
        }

        return $query;
    }

    /**
     * Sortowanie wyników z obsługą wartości NULL na końcu
     */
    public function scopeSortByNull(Builder $query, ?string $sortBy, ?string $sortDir): Builder
    {
        $tableName = $this->getModelTableName($query);
        $columns = $this->getModelColumns($query);

        $sortDir = strtolower($sortDir ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $column = $sortBy ?? 'id';

        if (!in_array($column, $columns)) {
            return $query;
        }

        request()->merge(['sort_by' => $sortBy, 'sort_dir' => $sortDir]);

        $query->reorder();

        if (in_array($column, ['email_verified_at', 'two_factor_confirmed_at'])) {
            return $query
                ->orderByRaw("{$tableName}.{$column} IS NULL ASC")
                ->orderBy("{$tableName}.{$column}", $sortDir);
        }

        return $query->orderBy("{$tableName}.{$column}", $sortDir);
    }
}
