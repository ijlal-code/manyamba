<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
/** Bagian tambahan buatan admin, serta penanda bagian bawaan yang dihapus dari beranda. */
class HomeSection extends Model {
 /** Bagian bawaan yang boleh dihapus; sorotan dan kaki halaman adalah bingkai beranda. */
 public const REMOVABLE = ['jelajahi','profil','pemerintahan','layanan','kesehatan','potensi','dokumentasi','rumah','dokumen'];
 protected $guarded = [];
 protected function casts(): array { return ['is_custom'=>'boolean','is_hidden'=>'boolean']; }
 public static function hiddenKeys(): array { return static::where('is_hidden',true)->pluck('key')->all(); }
 public static function custom(): Collection { return static::where('is_custom',true)->orderBy('id')->get(); }
}
