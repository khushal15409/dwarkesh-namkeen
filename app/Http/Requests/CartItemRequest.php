<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\Services\Catalogue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** One cart line from a product card, the product page or the cart: product slug, pack and packs. */
class CartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Adding needs at least one pack; updating to 0 removes the line.
        $min = $this->isMethod('patch') ? 0 : 1;

        return [
            'id' => ['required', 'string', 'max:80'],
            'w' => ['required', 'integer', Rule::in(Product::WEIGHTS)],
            'q' => ['sometimes', 'integer', 'min:'.$min, 'max:99'],
        ];
    }

    /** Adding needs a product and pack that are on sale now. */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->isMethod('post') && ! $validator->errors()->any() && ! $this->product()?->sells($this->weight())) {
                $validator->errors()->add('id', __('dn.pd.notfound'));
            }
        }];
    }

    public function product(): ?Product
    {
        return app(Catalogue::class)->product($this->string('id')->toString());
    }

    public function weight(): int
    {
        return $this->integer('w');
    }

    public function quantity(): int
    {
        return $this->integer('q', 1);
    }
}
