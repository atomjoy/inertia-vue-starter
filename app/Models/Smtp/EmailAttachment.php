<?php

namespace App\Models\Smtp;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

// $contact->load(['emailLogs.user', 'emailLogs.attachments']);
class EmailAttachment extends Model
{
	protected $fillable = [
		'email_log_id',
		'filename',
		'path',
		'size',
	];

	protected $casts = [
		'size' => 'integer',
	];

	public function emailLog(): BelongsTo
	{
		return $this->belongsTo(EmailLog::class);
	}

	public function getUrlAttribute(): string
	{
		return Storage::disk('local')->url($this->path);
	}
}
