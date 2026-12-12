<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Request;
use App\Services\Media\MediaUrlService;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Models\Product;

class ProductListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $status      = $this->status;
        $productType = $this->product_type;
        $cert        = $this->latestDocument;

        return [
            'id'      => $this->id,
            'sku'     => $this->sku,
            'name'    => $this->name,

            ...$this->imageUrls(),

            'unit'            => $this->unit,
            'shelf_life_days' => $this->shelf_life_days,

            'category_id'   => $this->category_id,
            'category_name' => $this->category?->name,

            'product_type_value' => $productType->value,
            'product_type_label' => $productType->label(),

            'status_value' => $status->value,
            'status_label' => $status->label(),
            'status_badge' => $status->badgeClass(),

            'compliance_document_name' => $cert?->documentType?->name,
            'compliance_expired'       => (bool) $cert?->isExpired(),
            'compliance_expiring'      => (bool) $cert?->isExpiringWithinDays(30),

            'created_at' => $this->created_at?->format('d/m/Y'),

            'edit_url'   => route('backend.products.edit', $this->resource),
            'delete_url' => route('backend.products.destroy', $this->resource),
            'can_delete' => true,
        ];
    }

    private function imageUrls(): array
    {
        $media = $this->getFirstMedia(Product::GALLERY_COLLECTION);

        if (! $media) {
            $url = $this->image_url ?: null;

            return ['thumb_url' => $url, 'image_url' => $url];
        }

        $urls = app(MediaUrlService::class);

        return [
            'thumb_url' => $urls->url($media, 'thumb') ?: null,
            'image_url' => $urls->url($media, 'medium') ?: null,
        ];
    }
}
