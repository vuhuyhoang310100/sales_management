<?php

namespace Modules\Authorization\app\Providers;

use Illuminate\Support\ServiceProvider;

class AuthorizationServiceProvider extends ServiceProvider
{
	public function boot()
	{
		$this->loadRoutesFrom(__DIR__ . '/../../routes/web.php');
	}

	public function register()
	{
		// register bindings if needed
	}
}