<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Memoir extends Model
{
    protected $fillable = [
        'reference','author_id','author_name','depositor_id','supervisor_id','supervisor_name','status_changed_by',
        'filiere_id','academic_year_id','title','abstract','pdf_path','cover_path','pages','status','rejection_reason',
        'embargo_until','download_disabled','restricted_access','submitted_at','validated_at','published_at',
        'status_changed_at','reads_count'
    ];

    protected $casts = [
        'embargo_until' => 'date',
        'download_disabled' => 'boolean',
        'restricted_access' => 'boolean',
        'submitted_at' => 'datetime',
        'validated_at' => 'datetime',
        'published_at' => 'datetime',
        'status_changed_at' => 'datetime',
    ];

    public function author(): BelongsTo { return $this->belongsTo(User::class, 'author_id'); }
    public function supervisor(): BelongsTo { return $this->belongsTo(User::class, 'supervisor_id'); }
    public function depositor(): BelongsTo { return $this->belongsTo(User::class, 'depositor_id'); }
    public function statusChangedBy(): BelongsTo { return $this->belongsTo(User::class, 'status_changed_by'); }
    public function filiere(): BelongsTo { return $this->belongsTo(Filiere::class); }
    public function academicYear(): BelongsTo { return $this->belongsTo(AcademicYear::class); }
    public function keywords(): HasMany { return $this->hasMany(MemoirKeyword::class); }
    public function favoritedBy(): BelongsToMany { return $this->belongsToMany(User::class, 'favorites')->withTimestamps(); }

    public function scopePublished($q) { return $q->where('status', 'valide'); }

    public function authorDisplayName(): string
    {
        return $this->author_name ?: ($this->author?->name ?? 'Auteur non renseigné');
    }

    public function authorInitials(): string
    {
        $parts = preg_split('/\s+/', trim($this->authorDisplayName()));
        return strtoupper(mb_substr($parts[0] ?? '', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
    }

    public function statusLabel(): string
    {
        return match($this->status) {
            'soumis' => 'Soumis',
            'en_verification' => 'En vérification',
            'valide' => 'Validé',
            'rejete' => 'Rejeté',
            default => ucfirst($this->status),
        };
    }

    public function initials(): string
    {
        $stop = ['le','la','les','de','des','du','et','l','d','sur','par','dans','au','aux','cas','en'];
        $words = preg_split('/\s+/', preg_replace('/[«»:’\'(),–-]/u',' ', $this->title));
        $letters = [];
        foreach ($words as $w) {
            if ($w === '' || in_array(mb_strtolower($w), $stop, true)) continue;
            if (preg_match('/[A-Za-zÀ-ÿ]/u', mb_substr($w,0,1))) $letters[] = mb_strtoupper(mb_substr($w,0,1));
            if (count($letters) === 2) break;
        }
        return implode('', $letters);
    }
}
