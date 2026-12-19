<?php

namespace App\Traits\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

trait HasUserRestriction
{
	/**
	 * Filtruj gdy użytkownik nie posaiada roli z tablicy.
	 */
	public function scopeRestrictForOwner(Builder $query, array $exceptRoles = ['admin', 'superadmin']): Builder
	{
		if (!Auth::check()) {
			return $query;
		}

		$table = $this->getTable();

		// Nie filtruj użytkownika gdy ma rolę z tablicy.
		return $query->unless(Auth::user()->hasRole($exceptRoles), function ($query) use ($table) {
			return $query->where(function ($subQuery) use ($table) {
				$subQuery->where("{$table}.user_id", Auth::id());
				if (Schema::hasColumn($table, 'backup_user_id')) {
					$subQuery->orWhere("{$table}.backup_user_id", Auth::id());
				}
			});
		});
	}

	/**
	 * Filtruj gdy użytkownik posiada rolę z tablicy.
	 */
	public function scopeRestrictForRoles(Builder $query, array $onlyRoles = ['trader'], array $bypassRoles = ['admin', 'superadmin']): Builder
	{
		if (!Auth::check()) {
			return $query;
		}

		if (Auth::user()->hasRole($bypassRoles)) {
			return $query;
		}

		$table = $this->getTable();

		// Filtruj jeśli użytkownik posiada rolę z tablicy.
		return $query->when(Auth::user()->hasRole($onlyRoles), function ($query) use ($table) {
			return $query->where(function ($subQuery) use ($table) {
				$subQuery->where("{$table}.user_id", Auth::id());
				if (Schema::hasColumn($table, 'backup_user_id')) {
					$subQuery->orWhere("{$table}.backup_user_id", Auth::id());
				}
			});
		});
	}
}
