<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
class AppServiceProvider extends ServiceProvider {
 public function register(): void {}
 public function boot(): void { Gate::define('manage-village',fn(User $user)=>$user->role==='admin'); Gate::define('view-documents',fn(User $user)=>in_array($user->role,['admin','dusun'],true)); \Illuminate\Support\Facades\View::composer('layout', function($view){ $view->with('settings', \App\Models\VillageSetting::pluck('value','key'))->with('hiddenSections', \App\Models\HomeSection::hiddenKeys()); }); }
}
