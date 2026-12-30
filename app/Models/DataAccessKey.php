<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DataAccessKey extends Model {
 protected $guarded=[];
 protected $hidden=['key_hash'];
 protected function casts(): array { return ['expires_at'=>'datetime']; }
 public static function pruneExpired(): int {
  return static::where(function($q){$q->whereNull('expires_at')->orWhere('expires_at','<=',now());})->delete();
 }
}
