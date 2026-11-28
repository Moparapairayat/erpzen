<?php

namespace ErpZen\Lead\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use ErpZen\Lead\Models\Pipeline;

class DealStage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'order',
        'pipeline_id',
        'creator_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'pipeline_id' => 'integer',
        ];
    }



    public function pipeline()
    {
        return $this->belongsTo(Pipeline::class);
    }
}