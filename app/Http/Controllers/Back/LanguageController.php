<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LanguageController extends Controller
{
    /**
     * Constructor Method.
     *
     * Setting Authentication
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('adminlocalize');
    }

    public function index()
    {
        $datas = Language::get();
        return view('back.language.index', compact('datas'));
    }

    public function create()
    {
        $data = Language::first();
        $data_results = file_get_contents(resource_path() . '/lang/' . $data->file);
        $lang = json_decode($data_results, true);

        return view('back.language.create', compact('data', 'lang'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'language' => 'required|unique:languages,language',
        ]);
        $new = null;
        $input = $request->all();
        $data = new Language();

        $langName = strtolower($request->language);
        if ($langName == 'arabic' || $langName == 'العربية') {
            $data->name = 'ar';
        } elseif ($langName == 'english' || $langName == 'الإنجليزية') {
            $data->name = 'en';
        } else {
            $data->name = Str::slug($request->language);
        }
        
        $type = $request->type ?? "Website";
        if ($type == "Dashboard") {
            $data->name = 'admin-' . $data->name;
        }
        
        $data->language = $request->language;
        $data->file = $data->name . '.json';
        $data->type = $type;
        $data->save();

        $defaultLang = Language::where('is_default', 1)->first() ?? Language::first();
        $language = $defaultLang->file;
        $string = file_get_contents(resource_path() . '/lang/' . $language);
        $languages = json_decode($string, true);

        foreach ($languages as $key => $value) {
            $n = str_replace("_", " ", $key);
            $new[$n] = $value;
        }
        $mydata = json_encode($new);
        file_put_contents(resource_path() . '/lang/' . $data->file, $mydata);
        return redirect()->route('back.language.index')->withSuccess(__('Language Added Successfully.'));
    }

    public function edit($id)
    {
        $data = Language::findOrFail($id);
        
        if (!file_exists(resource_path() . '/lang/' . $data->file)) {
            return redirect()->route('back.language.index')->withError(__('Language file not found.'));
        }

        $data_results = file_get_contents(resource_path() . '/lang/' . $data->file);
        $lang = json_decode($data_results, true);
        return view('back.language.edit', compact('data', 'lang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        //--- Logic Section
        $new = [];
        $data = Language::findOrFail($id);
        
        $langName = strtolower($request->language);
        if ($langName == 'arabic' || $langName == 'العربية') {
            $data->name = 'ar';
        } elseif ($langName == 'english' || $langName == 'الإنجليزية') {
            $data->name = 'en';
        } else {
            $data->name = $data->name ?: Str::slug($request->language);
        }
        
        if ($data->type == 'Dashboard' && !str_starts_with($data->name, 'admin-')) {
            $data->name = 'admin-' . $data->name;
        }

        $data->language = $request->language;
        $data->file = $data->name . '.json';
        $data->update();

        $keys = $request->keys ?? [];
        $values = $request->values ?? [];
        
        if (count($keys) !== count($values)) {
            return redirect()->back()->withError(__('Warning: Data limit reached! Some words were dropped by the server. Please increase "max_input_vars" in your php.ini to 3000 or more to save successfully.'));
        }

        foreach ($keys as $index => $key) {
            $value = $values[$index] ?? '';
            $n = str_replace("_", " ", $key);
            $new[$n] = $value;
        }
        $mydata = json_encode($new, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        file_put_contents(resource_path() . '/lang/' . $data->file, $mydata);
        //--- Logic Section Ends

        return redirect()->back()->withSuccess(__('Language Updated Successfully.'));
    }

    public function status($id, $status)
    {
        $data = Language::findOrFail($id);
        $type = $data->type;
        $get = Language::whereType($type)->where('id', "!=", $id)->get();
        $data = Language::findOrFail($id);
        $data->is_default = $status;
        
        if ($status == 1) {
            foreach ($get as $lang) {
                $lang->is_default = 0;
                $lang->update();
            }
        }

        $data->update();
        return redirect()->route('back.language.index')->withSuccess(__('Language Updated Successfully.'));
    }

    public function destroy($id)
    {
        $data = Language::findOrFail($id);
        if($data->is_default == 1 || $data->id == 1){
            return redirect()->back()->withSuccess(__("You can't delete this language"));
        }
        
        if (file_exists(resource_path() . '/lang/' . $data->file)) {
            unlink(resource_path() . '/lang/' . $data->file);
        }
        $data->delete();
        return redirect()->back()->withSuccess(__('Language Delete Successfully.'));
    }

    public function sync($id)
    {
        $data = Language::findOrFail($id);
        
        // Find default or first language (usually English)
        $defaultLang = Language::where('is_default', 1)->first() ?? Language::first();
        if(!$defaultLang) {
            return redirect()->back()->withError(__('Default language not found for sync.'));
        }

        // Get default English strings
        $defaultResults = file_get_contents(resource_path() . '/lang/' . $defaultLang->file);
        $defaultArr = json_decode($defaultResults, true) ?: [];

        // Get target language strings
        $targetResults = file_get_contents(resource_path() . '/lang/' . $data->file);
        $targetArr = json_decode($targetResults, true) ?: [];

        // Merge them. Existing Arabic translations will overwrite English translations for matching keys.
        // Newly added English keys will be appended automatically.
        $syncedArr = array_merge($defaultArr, $targetArr);

        file_put_contents(resource_path() . '/lang/' . $data->file, json_encode($syncedArr));

        return redirect()->back()->withSuccess(__('Language synchronized successfully. Missing keys from English have been added.'));
    }

}
