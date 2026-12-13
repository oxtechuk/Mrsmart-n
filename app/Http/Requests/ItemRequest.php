<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class ItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        \Log::info('ItemRequest Authorize called.');
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        \Log::info('ItemRequest Rules called.', ['data' => $this->all()]);


        $type_required = $this->item_type == 'digital' || $this->item_type == 'license' ? '' : 'required';



        $check_link = $this->file_type == 'link' ? 'required' : '';
        if($this->item_type == 'digital'){
            if($this->item){
                $check_file = '';
            }else{
                $check_file = $this->item_type == 'digital' && $this->file_type == 'file' ? 'required' : '';
            }
        }elseif($this->item_type == 'license'){
            if($this->item){
                $check_file = '';
            }else{
                $check_file = $this->item_type == 'license' && $this->file_type == 'file' ? 'required' : '';
            }
        }else{
            $check_file = '';
        }
        $id = $this->item ? ',' . $this->item->id : '';
        $required = $this->item ? '' : 'required|';


        // If this is a variation product (is_type=variable), relax some fields
        $isVariationRequest = $this->input('is_type') === 'variable';

        return [
            'name'            => 'required|max:255',
            'slug'            => ['nullable', 'unique:items,slug' . $id, 'regex:/^[a-zA-Z0-9-]+$/'],
            'category_id'     => 'required',
            'details'         => 'nullable',
            'link'            => $check_link,
            'file'            => $check_file ? $check_file . '|file|mimes:zip' : 'nullable',
            'sort_details'    => 'nullable',
            'sort_details_ar' => 'nullable',
            'details_ar'      => 'nullable',
            'regular_price'   => $isVariationRequest ? 'nullable|max:50' : 'required|max:50',
            'sale_price'      => 'nullable|max:50',
            'stock'           => 'nullable|numeric|max:9999999999',
            'tax_id'          => 'nullable',
            'photo'           => $isVariationRequest
                ? 'nullable|mimes:jpeg,jpg,png,svg'
                : ($this->item ? 'nullable|mimes:jpeg,jpg,png,svg' : 'required|mimes:jpeg,jpg,png,svg'),
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {

        return [
            'name.required'            =>  __('Name field is required.'),
            'tax_id.required'          =>  __('Tax field is required.'),
            'category_id.required'     =>  __('Category field is required.'),
            'brand_id.required'        =>  __('Brand field is required.'),
            'slug.required'            =>  __('Slug field is required.'),
            'slug.unique'              =>  __('This slug has already been taken.'),
            'details.required'         =>  __('Description field is required.'),
            'sort_details.required'    =>  __('Sort Description field is required.'),
            'regular_price.required'  =>  __('Regular Price field is required.'),
            'stock.required'           =>  __('Stock field is required.'),
            'photo.required'           =>  __('Image field is required.'),
            'photo.mimes'              =>  __('Image type must be jpg,jpeg,png,svg.')
        ];
    }

}
