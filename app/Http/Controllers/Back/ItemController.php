<?php

namespace App\Http\Controllers\Back;

use App\{
    Models\Item,
    Models\Gallery,
    Http\Requests\ItemRequest,
    Http\Controllers\Controller,
    Http\Requests\GalleryRequest,
    Repositories\Back\ItemRepository
};
use App\Helpers\ImageHelper;
use App\Models\Category;
use App\Models\ChieldCategory;
use App\Models\Currency;
use App\Models\Subcategory;
use App\Models\SubChildCategory;
use App\Models\GrandChildCategory;
use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\CampaignItem;
use App\Models\DeliveryPartner;
use DB;
use App\Models\EstimatedDelivery;
use App\Models\ReturnPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ItemController extends Controller
{
    private $repository;


    /**
     * Constructor Method.
     *
     * Setting Authentication
     *
     * @param  \App\Repositories\Back\ItemRepository $repository
     *
     */
    public function __construct(ItemRepository $repository)
    {
        $this->middleware('auth:admin');
        $this->middleware('adminlocalize');
        $this->repository = $repository;
    }

    private function clearCache()
    {
        $languages = \App\Models\Language::all();
        foreach ($languages as $lang) {
            Cache::forget('homepage_data_' . $lang->name);
        }
    }


    public function summernoteUpload(Request $request) {
        $name = ImageHelper::uploadSummernoteImage($request->file('image'), 'images/summernote');

        return response()->json([
            'success' => true,
            'image' => asset('storage/images/summernote/' . $name)
        ]);
    }


    public function add()
    {
        return view('back.item.add');
    }

    /** Simple Product — standalone create page */
    public function createSimple()
    {
        return view('back.item.create_simple', [
            'curr'               => Currency::where('is_default', 1)->first(),
            'brands'             => \App\Models\Brand::whereStatus(1)->get(),
            'taxes'              => \App\Models\Tax::whereStatus(1)->get(),
            'estimated_deliveries' => EstimatedDelivery::whereStatus(1)->get(),
            'return_policies'    => ReturnPolicy::whereStatus(1)->get(),
            'delivery_partners'  => DeliveryPartner::whereStatus(1)->get(),
        ]);
    }

    /** Variation Product — standalone create page */
    public function createVariation()
    {
        return view('back.item.create_variation', [
            'curr'               => Currency::where('is_default', 1)->first(),
            'brands'             => \App\Models\Brand::whereStatus(1)->get(),
            'taxes'              => \App\Models\Tax::whereStatus(1)->get(),
            'estimated_deliveries' => EstimatedDelivery::whereStatus(1)->get(),
            'return_policies'    => ReturnPolicy::whereStatus(1)->get(),
            'delivery_partners'  => DeliveryPartner::whereStatus(1)->get(),
            'all_attributes'     => Attribute::with('options')->get()->groupBy('name'),
        ]);
    }

    /** Store Variation Product — handles variation images inline */
    public function storeVariation(ItemRequest $request)
    {
        $regular = $request->regular_price;
        $sale = $request->sale_price;
        if ($sale) {
            $request->merge(['discount_price' => $sale, 'previous_price' => $regular]);
        } else {
            $request->merge(['discount_price' => $regular, 'previous_price' => null]);
        }

        \Log::info('StoreVariation Request:', $request->all());
        $item_id = $this->repository->store($request);
        $item    = Item::findOrFail($item_id);

        // Save attributes + options with color & image
        $attributesInput = $request->input('attributes', []);
        if (!empty($attributesInput)) {
            \Log::info('Saving attributes for item ' . $item->id, ['count' => count($attributesInput)]);
            $curr = Currency::where('is_default', 1)->first();
            $totalStock = 0;
            $isUnlimited = false;

            foreach ($attributesInput as $aIdx => $attrData) {
                if (empty($attrData['group_name'])) continue;

                $attribute = Attribute::create([
                    'item_id' => $item->id,
                    'name'    => $attrData['group_name'],
                    'name_ar' => $attrData['group_name_ar'] ?? null,
                ]);

                if (!empty($attrData['options'])) {
                    foreach ($attrData['options'] as $oIdx => $optionData) {
                        if (empty($optionData['name'])) continue;

                        $optImg = null;
                        $fileKey = "opt_img_{$aIdx}_{$oIdx}";
                        if ($request->hasFile($fileKey)) {
                            $file   = $request->file($fileKey);
                            $optImg = time() . '_opt_' . $aIdx . '_' . $oIdx . '.' . $file->getClientOriginalExtension();
                            $file->move(public_path('storage/images/variations'), $optImg);
                        }

                        $stockVal = (isset($optionData['stock']) && $optionData['stock'] !== '') ? (int)$optionData['stock'] : -1;

                        AttributeOption::create([
                            'attribute_id' => $attribute->id,
                            'name'         => $optionData['name'],
                            'name_ar'      => $optionData['name_ar'] ?? null,
                            'price'        => isset($optionData['price']) && $optionData['price'] !== '' ? (float)$optionData['price'] / $curr->value : 0,
                            'stock'        => $stockVal,
                            'color'        => !empty($optionData['color']) ? $optionData['color'] : null,
                            'image'        => $optImg,
                        ]);

                        if ($stockVal == -1) {
                            $isUnlimited = true;
                        } else {
                            $totalStock += $stockVal;
                        }
                    }
                }
            }
            $item->stock   = $isUnlimited ? -1 : max($totalStock, 1);
            $item->is_type = 'variable';
            $item->save();
        }

        return redirect()->route('back.item.index')->withSuccess(__('Variation Product Added Successfully.'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $item_type = $request->has('item_type') ? ($request->item_type ? $request->item_type : '') : '';
        $is_type = $request->has('is_type') ? ($request->is_type ? $request->is_type : '') : '';
        $category_id = $request->has('category_id') ? ($request->category_id ? $request->category_id : '') : '';
        $orderby = $request->has('orderby') ? ($request->orderby ? $request->orderby : 'desc') : 'desc';

        $datas = Item::when($item_type, function ($query, $item_type) {
            return $query->where('item_type', $item_type);
        })
            ->when($is_type, function ($query, $is_type) {
                if ($is_type != 'outofstock') {
                    return $query->where('is_type', $is_type);
                } else {
                    return $query->whereStock(0)->whereItemType('normal');
                }
            })
            ->when($category_id, function ($query, $category_id) {
                return $query->where('category_id', $category_id);
            })
            ->when($orderby, function ($query, $orderby) {
                return $query->orderby('id', $orderby);
            })
            ->get();

        return view('back.item.index', [
            'datas' => $datas
        ]);
    }

    /**
     * Show the form for get subcategory a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getsubCategory(Request $request)
    {

        if ($request->category_id) {
            $data = Category::findOrFail($request->category_id);
            $data = $data->subcategory;
        } else {
            $data = [];
        }

        return response()->json(['data' => $data]);
    }

    /**
     * Show the form for get subcategory a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getChildCategory(Request $request)
    {

        if ($request->subcategory_id) {
            $data = Subcategory::findOrFail($request->subcategory_id);
            $data = $data->childcategory;
        } else {
            $data = [];
        }

        return response()->json(['data' => $data]);
    }

    public function getSubChildCategory(Request $request)
    {
        if ($request->childcategory_id) {
            $data = ChieldCategory::findOrFail($request->childcategory_id);
            $data = $data->subchildcategory;
        } else {
            $data = [];
        }

        return response()->json(['data' => $data]);
    }

    public function getGrandChildCategory(Request $request)
    {
        if ($request->subchildcategory_id) {
            $data = SubChildCategory::findOrFail($request->subchildcategory_id);
            $data = $data->grandchildcategory;
        } else {
            $data = [];
        }

        return response()->json(['data' => $data]);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('back.item.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ItemRequest $request)
    {
        $regular = $request->regular_price;
        $sale = $request->sale_price;
        if ($sale) {
            $request->merge(['discount_price' => $sale, 'previous_price' => $regular]);
        } else {
            $request->merge(['discount_price' => $regular, 'previous_price' => null]);
        }

        // Format Highlighted Features for Trendyol Layout
        if ($request->has('highlight_labels') && $request->has('highlight_values')) {
            $features = [];
            $labels = $request->highlight_labels;
            $values = $request->highlight_values;
            foreach ($labels as $index => $label) {
                if (!empty($label) && !empty($values[$index])) {
                    $features[] = [
                        'label' => $label,
                        'value' => $values[$index]
                    ];
                }
            }
            $request->merge(['highlighted_features' => $features]);
        } else {
            $request->merge(['highlighted_features' => null]);
        }

        // Clean Delivery Partners array
        if ($request->has('delivery_partners')) {
            $partners = array_filter($request->delivery_partners, function($value) { return !is_null($value) && $value !== ''; });
            $request->merge(['delivery_partners' => count($partners) > 0 ? array_values($partners) : null]);
        }

        $input = $request->all();

        // Handle Video Upload
        if ($request->video_type == 'file' && $request->hasFile('video_file')) {
            $video = $request->file('video_file');
            $request->validate([
                'video_file' => 'max:150000|mimes:mp4,mov,ogg,qt'
            ]);
            $videoName = time() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('storage/videos'), $videoName);
            $input['video'] = $videoName;
            $input['video_type'] = 'file';
        } elseif ($request->video_type == 'link') {
            $input['video_type'] = 'link';
            // $input['video'] is already set from the form input named 'video' if it's a link
        } else {
            // If nothing selected or uploaded, keep default or empty
            if (!$request->video) {
                $input['video'] = null;
                $input['video_type'] = 'link'; // Default
            }
        }


        // Override Repository Store to inject our modified input or just manually set it on the model after.
        // Repository store uses $request directly usually. Let's see...
        // The repository reads $request->all() usually.
        // Since we can't easily modify the $request object sent to repository without re-instantiating,
        // it's safer to let repository do its thing then update the item with our video data.

        $input = $request->all();
        $item_id = $this->repository->store($request);
        $item = Item::findOrFail($item_id);

        // Update Part Info & Video
        $updateData = [
            'part_number' => $request->part_number,
            'oem_number' => $request->oem_number,
            'vin_compatibility' => $request->vin_compatibility,
            'estimated_delivery' => $request->estimated_delivery,
            'shipped_from' => $request->shipped_from,
            'sold_by_store' => $request->sold_by_store,
            'custom_return_policy' => $request->custom_return_policy,
            'delivery_partners' => $request->delivery_partners,
            'highlighted_features' => $request->highlighted_features,
        ];

        if (isset($input['video'])) {
            $updateData['video'] = $input['video'];
            $updateData['video_type'] = $input['video_type'];
        }

        $item->update($updateData);

        // Save Compatibilities
        if ($request->has('compatibility')) {
            foreach ($request->compatibility as $row) {
                if (isset($row['model_id'])) {
                    $modelId = $row['model_id'];
                    $years = isset($row['years']) ? $row['years'] : [];

                    if (empty($years)) {
                        \App\Models\Compatibility::create([
                            'item_id' => $item->id,
                            'car_model_id' => $modelId,
                            'year_id' => null
                        ]);
                    } else {
                        foreach ($years as $yearId) {
                            \App\Models\Compatibility::create([
                                'item_id' => $item->id,
                                'car_model_id' => $modelId,
                                'year_id' => $yearId
                            ]);
                        }
                    }
                }
            }
        }

        // Handle Attributes & Variations Inline
        $attributesInput = $request->input('attributes', []);
        if (!empty($attributesInput)) {
            $curr = Currency::where('is_default', 1)->first();
            $totalVariationStock = 0;
            $isUnlimited = false;
            foreach ($attributesInput as $aIdx => $attrData) {
                if (!empty($attrData['group_name'])) {
                    $attribute = Attribute::create([
                        'item_id' => $item->id,
                        'name' => $attrData['group_name'],
                        'name_ar' => isset($attrData['group_name_ar']) ? $attrData['group_name_ar'] : null,
                    ]);

                    if (!empty($attrData['options'])) {
                        foreach ($attrData['options'] as $oIdx => $optionData) {
                            if (!empty($optionData['name'])) {
                                $optImg = null;
                                $fileKey = "opt_img_{$aIdx}_{$oIdx}";
                                if ($request->hasFile($fileKey)) {
                                    $file   = $request->file($fileKey);
                                    $optImg = time() . '_opt_' . $aIdx . '_' . $oIdx . '.' . $file->getClientOriginalExtension();
                                    $file->move(public_path('storage/images/variations'), $optImg);
                                }

                                $stockVal = (isset($optionData['stock']) && $optionData['stock'] !== '') ? (int)$optionData['stock'] : -1;
                                
                                AttributeOption::create([
                                    'attribute_id' => $attribute->id,
                                    'name' => $optionData['name'],
                                    'name_ar' => isset($optionData['name_ar']) ? $optionData['name_ar'] : null,
                                    'price' => isset($optionData['price']) && $optionData['price'] !== '' ? (float)$optionData['price'] / $curr->value : 0,
                                    'stock' => $stockVal,
                                    'color' => !empty($optionData['color']) ? $optionData['color'] : null,
                                    'image' => $optImg,
                                ]);
                                
                                if ($stockVal == -1) {
                                    $isUnlimited = true;
                                } else {
                                    $totalVariationStock += $stockVal;
                                }
                            }
                        }
                    }
                }
            }
            $item->stock   = $isUnlimited ? -1 : max($totalVariationStock, 1);
            $item->is_type = 'variable';
            $item->status  = 1;
            $item->save();
        }


        if ($request->is_button == 0) {
            $this->clearCache();
            return redirect()->route('back.item.index')->withSuccess(__('Product Added Successfully.'));
        } else {
            $this->clearCache();
            return redirect(route('back.item.edit', $item_id))->withSuccess(__('Product Added Successfully.'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Item $item)
    {
        $all_attributes = Attribute::with('options')->get()->groupBy('name');

        return view('back.item.edit', [
            'item' => $item,
            'curr' => Currency::where('is_default', 1)->first(),
            'social_icons' => json_decode($item->social_icons, true),
            'social_links' => json_decode($item->social_links, true),
            'specification_name' => json_decode($item->specification_name, true),
            'specification_description' => json_decode($item->specification_description, true),
            'is_campaign' => CampaignItem::whereItemId($item->id)->exists(),
            'estimated_deliveries' => EstimatedDelivery::whereStatus(1)->get(),
            'return_policies' => ReturnPolicy::whereStatus(1)->get(),
            'delivery_partners' => DeliveryPartner::whereStatus(1)->get(),
            'all_attributes' => $all_attributes
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\ItemRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function update(ItemRequest $request, Item $item)
    {
        $regular = $request->regular_price;
        $sale = $request->sale_price;
        if ($sale) {
            $request->merge(['discount_price' => $sale, 'previous_price' => $regular]);
        } else {
            $request->merge(['discount_price' => $regular, 'previous_price' => null]);
        }

        // Format Highlighted Features for Trendyol Layout
        if ($request->has('highlight_labels') && $request->has('highlight_values')) {
            $features = [];
            $labels = $request->highlight_labels;
            $values = $request->highlight_values;
            foreach ($labels as $index => $label) {
                if (!empty($label) && !empty($values[$index])) {
                    $features[] = [
                        'label' => $label,
                        'value' => $values[$index]
                    ];
                }
            }
            $request->merge(['highlighted_features' => $features]);
        } else {
            $request->merge(['highlighted_features' => null]);
        }

        // Clean Delivery Partners array
        if ($request->has('delivery_partners')) {
            $partners = array_filter($request->delivery_partners, function($value) { return !is_null($value) && $value !== ''; });
            $request->merge(['delivery_partners' => count($partners) > 0 ? array_values($partners) : null]);
        }

        $input = $request->all();

        // Handle Video Upload
        if ($request->video_type == 'file' && $request->hasFile('video_file')) {
            $video = $request->file('video_file');
            $request->validate([
                'video_file' => 'max:150000|mimes:mp4,mov,ogg,qt'
            ]);

            // Delete old valid if it was a file
            if ($item->video_type == 'file' && $item->video && file_exists(public_path('storage/videos/' . $item->video))) {
                @unlink(public_path('storage/videos/' . $item->video));
            }

            $videoName = time() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('storage/videos'), $videoName);
            $input['video'] = $videoName;
            $input['video_type'] = 'file';
        } elseif ($request->video_type == 'link') {
            $input['video_type'] = 'link';
            // $input['video'] from request used.
            // If switching from file to link, might want to delete old file?
            if ($item->video_type == 'file' && $request->video_type == 'link' && $item->video && file_exists(public_path('storage/videos/' . $item->video))) {
                @unlink(public_path('storage/videos/' . $item->video));
            }
        } else {
            // Keep old values if nothing changed, or handle removal?
            // Usually if not sent, we keep old.
            // But if video_type is sent, we respect it.
            if (!$request->video && $request->video_type == 'link') {
                $input['video'] = null;
            }
        }

        $this->repository->update($item, $request);

        // Update Part Info & Video
        $updateData = [
            'part_number' => $request->part_number,
            'oem_number' => $request->oem_number,
            'vin_compatibility' => $request->vin_compatibility,
        ];
        if (isset($input['video'])) {
            $updateData['video'] = $input['video'];
            $updateData['video_type'] = $input['video_type'];
        } elseif ($request->video_type == 'link' && !$request->video) {
            $updateData['video'] = null;
            $updateData['video_type'] = 'link';
        }

        $item->update($updateData);

        // Sync Compatibilities: Delete old and add new
        $item->compatibilities()->delete();

        if ($request->has('compatibility')) {
            foreach ($request->compatibility as $row) {
                if (isset($row['model_id'])) {
                    $modelId = $row['model_id'];
                    $years = isset($row['years']) ? $row['years'] : [];

                    if (empty($years)) {
                        \App\Models\Compatibility::create([
                            'item_id' => $item->id,
                            'car_model_id' => $modelId,
                            'year_id' => null
                        ]);
                    } else {
                        foreach ($years as $yearId) {
                            \App\Models\Compatibility::create([
                                'item_id' => $item->id,
                                'car_model_id' => $modelId,
                                'year_id' => $yearId
                            ]);
                        }
                    }
                }
            }
        }

        // Campaign Logic (Update)
        if ($request->has('is_campaign') && $request->is_campaign == 1) {
            if (!CampaignItem::whereItemId($item->id)->exists()) {
                CampaignItem::create([
                    'item_id' => $item->id,
                    'status' => 1,
                    'is_feature' => 0
                ]);
            }
        } else {
            CampaignItem::whereItemId($item->id)->delete();
        }

        // ============= ATTRIBUTES & VARIATIONS SYNC =============
        $attributesInput = $request->input('attributes', []);
        if (!empty($attributesInput)) {
            // Delete existing attributes and options for this item to re-sync
            $existingAttributes = Attribute::where('item_id', $item->id)->get();
            foreach ($existingAttributes as $attr) {
                AttributeOption::where('attribute_id', $attr->id)->delete();
                $attr->delete();
            }

            $curr = Currency::where('is_default', 1)->first();
            $totalVariationStock = 0;
            $isUnlimited = false;

            foreach ($attributesInput as $aIdx => $attrData) {
                if (empty($attrData['group_name'])) continue;

                $attribute = Attribute::create([
                    'item_id' => $item->id,
                    'name'    => $attrData['group_name'],
                    'name_ar' => $attrData['group_name_ar'] ?? null,
                ]);

                if (!empty($attrData['options'])) {
                    foreach ($attrData['options'] as $oIdx => $optionData) {
                        if (empty($optionData['name'])) continue;

                        $optImg = null;
                        $fileKey = "opt_img_{$aIdx}_{$oIdx}";
                        if ($request->hasFile($fileKey)) {
                            $file   = $request->file($fileKey);
                            $optImg = time() . '_opt_' . $aIdx . '_' . $oIdx . '.' . $file->getClientOriginalExtension();
                            $file->move(public_path('storage/images/variations'), $optImg);
                        } elseif (!empty($optionData['image'])) {
                            $optImg = $optionData['image'];
                        }

                        $stockVal = isset($optionData['stock']) && $optionData['stock'] !== '' ? (int)$optionData['stock'] : -1;
                        AttributeOption::create([
                            'attribute_id' => $attribute->id,
                            'name'         => $optionData['name'],
                            'name_ar'      => $optionData['name_ar'] ?? null,
                            'price'        => isset($optionData['price']) && $optionData['price'] !== '' ? (float)$optionData['price'] / $curr->value : 0,
                            'stock'        => $stockVal,
                            'color'        => !empty($optionData['color']) ? $optionData['color'] : null,
                            'image'        => $optImg,
                        ]);

                        if ($stockVal == -1) {
                            $isUnlimited = true;
                        } else {
                            $totalVariationStock += $stockVal;
                        }
                    }
                }
            }

            $item->stock   = $isUnlimited ? -1 : max($totalVariationStock, 1);
            $item->is_type = 'variable';
            $item->status  = 1;
            $item->save();

        } elseif (!$request->has('has_variations')) {
             // Toggle is OFF — clear all attributes
             $existingAttributes = Attribute::where('item_id', $item->id)->get();
             foreach ($existingAttributes as $attr) {
                 AttributeOption::where('attribute_id', $attr->id)->delete();
                 $attr->delete();
             }
        }

        if ($request->is_button == 0) {
            return redirect()->route('back.item.index')->withSuccess(__('Product Updated Successfully.'));
        } else {
            return redirect()->back()->withSuccess(__('Product Updated Successfully.'));
        }
    }

    /**
     * Change the status for editing the specified resource.
     *
     * @param  int  $id
     * @param  int  $status
     * @return \Illuminate\Http\Response
     */
    public function status(Item $item, $status)
    {
        $item->update(['status' => $status]);
        return redirect()->back()->withSuccess(__('Status Updated Successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Item $item)
    {
        $this->repository->delete($item);
        return redirect()->back()->withSuccess(__('Product Deleted Successfully.'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function galleries(Item $item)
    {
        return view('back.item.galleries', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\GalleryRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function galleriesUpdate(GalleryRequest $request)
    {
        $this->repository->galleriesUpdate($request);
        return redirect()->back()->withSuccess(__('Gallery Information Updated Successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function galleryDelete(Gallery $gallery)
    {
        $this->repository->galleryDelete($gallery);
        return redirect()->back()->withSuccess(__('Successfully Deleted From Gallery.'));
    }


    public function highlight(Item $item)
    {
        return view('back.item.highlight', [
            'item' => $item
        ]);
    }
    public function highlight_update(Item $item, Request $request)
    {
        $this->repository->highlight($item, $request);
        return redirect()->route('back.item.index')->withSuccess(__('Product Updated Successfully.'));
    }




    // ---------------- DIGITAL PRODUCT START ---------------//

    public function deigitalItemCreate()
    {
        return view('back.item.digital.create', [
            'curr' => Currency::where('is_default', 1)->first()
        ]);
    }

    public function deigitalItemStore(ItemRequest $request)
    {
        $this->repository->store($request);
        return redirect()->route('back.item.index')->withSuccess(__('New Product Added Successfully.'));
    }

    public function deigitalItemEdit($id)
    {
        $item = Item::findOrFail($id);

        return view('back.item.digital.edit', [
            'item' => $item,
            'curr' => Currency::where('is_default', 1)->first(),
            'social_icons' => json_decode($item->social_icons, true),
            'social_links' => json_decode($item->social_links, true),
            'specification_name' => json_decode($item->specification_name, true),
            'specification_description' => json_decode($item->specification_description, true),
        ]);
    }


    // ---------------- LICENSE PRODUCT START ---------------//

    public function licenseItemCreate()
    {
        return view('back.item.license.create', [
            'curr' => Currency::where('is_default', 1)->first()
        ]);
    }

    public function licenseItemStore(ItemRequest $request)
    {
        $this->repository->store($request);
        return redirect()->route('back.item.index')->withSuccess(__('New Product Added Successfully.'));
    }

    public function licenseItemEdit($id)
    {
        $item = Item::findOrFail($id);

        return view('back.item.license.edit', [
            'item' => $item,
            'curr' => Currency::where('is_default', 1)->first(),
            'social_icons' => json_decode($item->social_icons, true),
            'social_links' => json_decode($item->social_links, true),
            'specification_name' => json_decode($item->specification_name, true),
            'specification_description' => json_decode($item->specification_description, true),
            'license_name' => json_decode($item->license_name, true),
            'license_key' => json_decode($item->license_key, true),
        ]);
    }


    public function stockOut()
    {
        $datas = Item::where('item_type', 'normal')->where('stock', 0)->get();
        return view('back.item.stockout', compact('datas'));
    }
}
