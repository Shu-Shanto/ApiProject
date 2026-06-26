<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeValueResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'value'      => $this->value,
            'meta'       => $this->meta,
            'sort_order' => $this->sort_order,
            'status'     => $this->status,

            // Relationship
            'attribute' => new AttributeResource(
                $this->whenLoaded('attribute')
            ),

            'created_at' => $this->created_at?->format('d M, Y h:i A'),
            'updated_at' => $this->updated_at?->format('d M, Y h:i A'),
        ];
    }
}