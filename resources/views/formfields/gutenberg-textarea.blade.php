<textarea class="form-control gutenbergTextBox" name="{{ $row->field }}" id="gutenberg{{ $row->field }}">
    {{ old($row->field, $dataTypeContent->{$row->field} ?? '') }}
</textarea>


@push('javascript')
    <script>
        $(document).ready(function() {
            Laraberg.init('gutenberg{{ $row->field }}', { prefix: "{{config('app.url')}}/{{config('laraberg.prefix')}}", laravelFilemanager: false })
            /*var additionalConfig = {
                selector: 'textarea.gutenbergTextBox[name="{{ $row->field }}"]',
            }

            $.extend(additionalConfig, {!! json_encode($options->tinymceOptions ?? '{}') !!})

            tinymce.init(window.voyagerTinyMCE.getConfig(additionalConfig));*/
        });
    </script>
@endpush

