<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'slug'           => $this->slug,
            'type'           => $this->type,
            'is_filterable'  => $this->is_filterable,
            'is_required'    => $this->is_required,
            'status'         => $this->status,

            // Only if loaded
            'values' => AttributeValueResource::collection(
                $this->whenLoaded('values')
            ),

            'created_at' => $this->created_at?->format('d M, Y h:i A'),
            'updated_at' => $this->updated_at?->format('d M, Y h:i A'),
        ];
    }
}