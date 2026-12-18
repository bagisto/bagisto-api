<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiResource;
use Illuminate\Database\Eloquent\Model;

#[ApiResource(
    shortName: 'CustomerInvoiceItem',
    operations: [],
    graphQlOperations: [],
)]
class CustomerInvoiceItem extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'invoice_items';

    /**
     * The attributes cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'int',
        'invoice_id' => 'int',
        'order_item_id' => 'int',
        'parent_id' => 'int',
        'sku' => 'string',
        'name' => 'string',
        'description' => 'string',
        'qty' => 'int',
        'price' => 'float',
        'base_price' => 'float',
        'total' => 'float',
        'base_total' => 'float',
        'tax_amount' => 'float',
        'base_tax_amount' => 'float',
        'discount_percent' => 'float',
        'discount_amount' => 'float',
        'base_discount_amount' => 'float',
        'additional' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Convert the invoice item to an array that includes every property.
     */
    public function toArray(): array
    {
        $array = parent::toArray();
        $array['id'] = $this->id;
        $array['sku'] = $this->sku;
        $array['name'] = $this->name;
        $array['qty'] = $this->qty;
        $array['price'] = $this->price;
        $array['base_price'] = $this->base_price;
        $array['total'] = $this->total;
        $array['base_total'] = $this->base_total;
        $array['tax_amount'] = $this->tax_amount;
        $array['discount_amount'] = $this->discount_amount;

        return $array;
    }
}
