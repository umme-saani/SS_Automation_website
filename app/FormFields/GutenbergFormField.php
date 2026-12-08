<?php

namespace App\FormFields;

use TCG\Voyager\FormFields\AbstractHandler;

class GutenbergFormField extends AbstractHandler
{
    protected $codename = 'Gutenberg textarea';

    public function createContent($row, $dataType, $dataTypeContent, $options)
    {
        return view('formfields.gutenberg-textarea', [
            'row' => $row,
            'options' => $options,
            'dataType' => $dataType,
            'dataTypeContent' => $dataTypeContent
        ]);
    }
}