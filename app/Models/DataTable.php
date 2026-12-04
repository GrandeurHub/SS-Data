<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;

/** One line of the "Available Data Tables on Rice Statistics" sheet shown under Directories. */
class DataTable extends Model
{
    use SoftDeletes;

    /** Every column an administrator can edit, in the order the table shows them. */
    public const FIELDS = [
        'no', 'title', 'tags', 'earliest', 'latest', 'time_scale', 'frequency',
        'dissemination', 'source', 'date_browsed', 'date_downloaded', 'url', 'remarks',
    ];

    protected $fillable = self::FIELDS;

    protected function casts(): array
    {
        return [
            'no' => 'integer',
            'date_browsed' => 'date:Y-m-d',
            'date_downloaded' => 'date:Y-m-d',
        ];
    }

    /** What the Directories table needs for one row. */
    public function toRow(): array
    {
        // attributesToArray() applies the casts, so dates come out as plain Y-m-d.
        return ['id' => $this->id] + Arr::only($this->attributesToArray(), self::FIELDS);
    }
}
