<?php
namespace App\Http\Middleware;
use App\Models\DataAccessKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class SensitiveAccess {
 public function handle(Request $request, Closure $next): Response {
  $user=$request->user();$accountAllowed=$user && in_array($user->role,['admin','dusun'],true);
  DataAccessKey::pruneExpired();
  $access=DataAccessKey::find(1);
  $keyAllowed=$access && $access->expires_at && $access->expires_at->gt(now()) && $request->session()->get('data_access_version')===$access->version && (int)$request->session()->get('data_access_expires_at',0)>now()->timestamp;
  if(!$accountAllowed && !$keyAllowed){$request->session()->forget(['data_access_version','data_access_expires_at']);return redirect()->guest(route('access.form'));}
  $response=$next($request);$response->headers->set('Cache-Control','private, no-store');$response->headers->set('X-Robots-Tag','noindex, nofollow');return $response;
 }
}
