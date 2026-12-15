<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = [
        'user_id', 'application_type', 'title', 'original_name', 'file_path', 'mime_type', 'file_size',
        'sha256_hash', 'status', 'verification_code', 'certificate_issued_at', 'reviewed_by', 'review_note',
        'teacher_reviewed_by', 'teacher_review_note', 'teacher_reviewed_at',
        'registrar_reviewed_by', 'registrar_review_note', 'registrar_reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'certificate_issued_at' => 'datetime',
            'teacher_reviewed_at' => 'datetime',
            'registrar_reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function teacherReviewer(): BelongsTo { return $this->belongsTo(User::class, 'teacher_reviewed_by'); }
    public function registrarReviewer(): BelongsTo { return $this->belongsTo(User::class, 'registrar_reviewed_by'); }
}
