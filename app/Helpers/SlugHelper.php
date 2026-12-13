<?php

namespace App\Helpers;

class SlugHelper
{
    /**
     * توليد Slug عربي SEO-friendly
     * يحول "لابتوب هواوي 15 بوصة" → "لابتوب-هواوي-15-بوصة"
     */
    public static function generateArabicSlug(string $text): string
    {
        $text = trim($text);

        // إزالة الحركات
        $text = preg_replace('/[\x{064B}-\x{065F}]/u', '', $text);

        // إزالة الأحرف الخاصة — الاحتفاظ بـ عربي + لاتيني + أرقام + مسافة
        $text = preg_replace('/[^\p{Arabic}\p{Latin}\p{N}\s\-]/u', '', $text);

        // استبدال أي مسافات أو شرطات متعددة بشرطة واحدة
        $text = preg_replace('/[\s\-]+/', '-', $text);

        // إزالة الشرطة من البداية والنهاية
        $text = trim($text, '-');

        return $text;
    }

    /**
     * التأكد من أن الـ slug فريد في قاعدة البيانات
     *
     * @param string $text   الاسم العربي
     * @param string $table  اسم الجدول كـ string (مثل 'items', 'categories')
     * @param int|null $ignoreId  تجاهل هذا الـ ID (للـ update)
     */
    public static function makeUniqueSlugAr(string $text, string $table, ?int $ignoreId = null): string
    {
        $slug = self::generateArabicSlug($text);

        if (empty($slug)) {
            // Fallback: استخدم timestamp
            return 'ar-' . time();
        }

        $original = $slug;
        $count    = 1;

        while (true) {
            $query = \Illuminate\Support\Facades\DB::table($table)
                ->where('slug_ar', $slug);

            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }

            if (!$query->exists()) {
                break;
            }

            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }

    /**
     * الحصول على URL المقابل للغة المطلوبة
     * يُستخدم لتوليد hreflang links بطريقة آمنة تحفظ الروابط وبقية المتغيرات
     */
    public static function getAlternateUrl(
        string  $targetLang,
        ?string $slug_en = null,
        ?string $slug_ar = null
    ): string {
        $route = request()->route();
        if (!$route) {
            return url('/' . $targetLang);
        }

        $routeName = $route->getName();
        if (!$routeName) {
            return url('/' . $targetLang);
        }

        $parameters = $route->parameters();
        $parameters['lang'] = $targetLang;

        // إذا كان هناك slug في الـ parameters الحالية، نقوم باستبداله
        if (isset($parameters['slug'])) {
            $slug = ($targetLang === 'ar') ? ($slug_ar ?: $slug_en) : ($slug_en ?: $slug_ar);
            if ($slug) {
                $parameters['slug'] = $slug;
            }
        }

        // الحفاظ على query string إن وجد
        $queryString = request()->getQueryString();
        $url = route($routeName, $parameters);

        return $queryString ? $url . '?' . $queryString : $url;
    }
}
