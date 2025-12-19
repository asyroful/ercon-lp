<?php

namespace App\Constants;

class RichEditorToolbar
{
    public const DEFAULT = [
        'bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link',
        'h2', 'h3',
        'blockquote', 'bulletList', 'orderedList',
        'undo', 'redo',
    ];

    public const WITH_ATTACH_FILE = [
        'bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link',
        'h2', 'h3',
        'blockquote', 'bulletList', 'orderedList',
        'attachFiles',
        'undo', 'redo',
    ];
}
