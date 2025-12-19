<?php

namespace App\Services;

use App\Models\ProductBrand;
use Tiptap\Editor;
use Tiptap\Extensions\StarterKit;
use Tiptap\Marks\Link;
use Tiptap\Nodes\Image;
use Tiptap\Marks\Underline;
use Tiptap\Marks\TextStyle;
use Tiptap\Extensions\Color;
use Tiptap\Extensions\TextAlign;

class ProductBrandService
{
    public function getBrand(string $slug)
    {
        $brand = ProductBrand::query()
            ->where('slug', $slug)
            ->with([
                'solution:id,name,slug',
                'advantages:id,product_brand_id,title,description',
                'filters:id,product_brand_id,name,sub_filters',
                'medias:id,product_brand_id,type,path,url',
                'lines:id,product_brand_id,name',
                'sections:id,product_brand_id,type,content'
            ])
            ->firstOrFail();

        // Transform JSON to HTML for RichEditor fields
        $brand->tagline_desc = $this->convertJsonToHtml($brand->tagline_desc);

        $brand->sections->transform(function ($section) {
            $content = $section->content;

            // Type 1 & 2
            if (isset($content['description'])) {
                $content['description'] = $this->convertJsonToHtml($content['description']);
            }

            // Type 3
            if (isset($content['sections']) && is_array($content['sections'])) {
                foreach ($content['sections'] as &$subSection) {
                    if (isset($subSection['description'])) {
                        $subSection['description'] = $this->convertJsonToHtml($subSection['description']);
                    }
                }
            }

            // Type 4 & 5
            $listKeys = ['carousel', 'grid'];
            foreach ($listKeys as $key) {
                if (isset($content[$key]) && is_array($content[$key])) {
                    foreach ($content[$key] as &$item) {
                        if (isset($item['description'])) {
                            $item['description'] = $this->convertJsonToHtml($item['description']);
                        }
                    }
                }
            }

            $section->content = $content;
            return $section;
        });

        return $brand;
    }

    private function convertJsonToHtml($content)
    {
        if (is_string($content)) {
            $content = json_decode($content, true);
        }

        if (is_array($content)) {
            try {
                return (new Editor([
                        'extensions' => [
                            new StarterKit,
                            new Link,
                            new Image,
                            new Underline,
                            new TextStyle,
                            new Color,
                            new TextAlign,
                        ],
                    ]))
                    ->setContent($content)
                    ->getHTML();
            } catch (\Throwable $e) {
                return '';
            }
        }

        return $content ?? '';
    }
}
