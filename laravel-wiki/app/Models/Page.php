<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pages';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'content',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * The name of the "created at" column.
     *
     * @var string|null
     */
    const CREATED_AT = 'created_at';

    /**
     * The name of the "updated at" column.
     *
     * @var string|null
     */
    const UPDATED_AT = 'updated_at';

    /**
     * Get the value of the model's created_at timestamp.
     *
     * @return int|null
     */
    public function getCreatedAtAttribute($value): ?int
    {
        return $value;
    }

    /**
     * Get the value of the model's updated_at timestamp.
     *
     * @return int|null
     */
    public function getUpdatedAtAttribute($value): ?int
    {
        return $value;
    }

    /**
     * Set the value of the model's created_at timestamp.
     *
     * @param  int|null  $value
     * @return void
     */
    public function setCreatedAtAttribute($value): void
    {
        $this->attributes['created_at'] = $value ?? time();
    }

    /**
     * Set the value of the model's updated_at timestamp.
     *
     * @param  int|null  $value
     * @return void
     */
    public function setUpdatedAtAttribute($value): void
    {
        $this->attributes['updated_at'] = $value ?? time();
    }

    /**
     * Get a fresh timestamp for the model.
     *
     * @return int
     */
    public function freshTimestamp(): int
    {
        return time();
    }

    /**
     * Get the format for database stored dates.
     *
     * @return string
     */
    public function getDateFormat(): string
    {
        return 'U';
    }
}

