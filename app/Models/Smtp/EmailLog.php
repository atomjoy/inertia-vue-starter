<?php

namespace App\Models\Smtp;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// $contact->load(['emailLogs.user', 'emailLogs.attachments']);
class EmailLog extends Model
{
	protected $fillable = [
		'user_id',
		'contact_id',
		'message_id',
		'subject',
		'body_text',
		'body_html',
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function contact(): BelongsTo
	{
		return $this->belongsTo(Contact::class);
	}

	public function attachments(): HasMany
	{
		return $this->hasMany(EmailAttachment::class);
	}
}
