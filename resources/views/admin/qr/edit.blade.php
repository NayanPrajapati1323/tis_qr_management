@extends('layouts.app')

@section('header-title', __('Edit QR'))

@section('content')
    <form action="{{ route('admin.qr.update', $qr->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('POST')

        <div class="card">
            <div class="card rounded-12 border-0 shadow-md">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                    <h3 class="m-0">{{ __('QR Info') }}</h3>
                    <a href="{{ route('admin.qr.index') }}" class="btn btn-m btn-outline-primary">
                        {{ __('Back to List') }}
                    </a>
                </div>
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('User Name') }} <span class="text-danger">*</span></label>
                        @if(auth()->user()->role_id == 3)
                            <input type="text" class="form-control" value="{{ $qr->user->name }}" readonly>
                            <input type="hidden" name="user_id" id="user_id" value="{{ $qr->user->id }}">
                        @else
                            <select class="form-select" name="user_id" id="user_id" required>
                                <option value="">{{ __('Select User') }}</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ isset($qr) && $qr->user_id == $user->id ? 'selected' : '' }}
                                        data-company="{{ $user->company->name ?? '' }}"
                                        data-company-id="{{ $user->company->id ?? '' }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">{{ __('Company Name') }}</label>
                        <input type="text" class="form-control" id="company_name" placeholder="Company Name" readonly
                            value="{{ $qr->user->company->name ?? '' }}">
                        <input type="hidden" class="form-control" id="company_id" name="company_id"
                            value="{{ $qr->user->company->id ?? '' }}">
                    </div>

                    <div class="col-md-4 mt-3 mt-md-0">
                        <label class="form-label">{{ __('Category') }}</label>
                        <select class="form-select select2" name="category_id" id="category_id">
                            <option value="">{{ __('Select Category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ isset($qr) && $qr->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mt-3" id="productDropdownContainer">
                        <x-select label="Select Product" class="form-select" name="product_id" id="product_id">
                            <option value="">{{ __('Select Product') }}</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" {{ $qr->product_id == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                    <div class="col-md-4 mt-3">
                        <x-input label="Crop Name" name="name" id="name" type="text" placeholder="Enter Crop Name"
                            required="true" value="{{ $qr->name }}" />
                    </div>

                    {{-- <div class="col-md-4 mt-3">
                        <label class="form-label">{{ __('Category') }}</label>
                        <input type="text" class="form-control {{ $qr->category_id ? '' : 'd-none' }}"
                            id="categoryNameInput" readonly value="{{ $qr->category->name ?? '' }}">
                        <!-- Hidden input for populating category_id on Product Select -->
                        <input type="hidden" name="category_id" id="category_id" value="{{ $qr->category_id }}">
                        <div id="categoryTreeWrapper" class="{{ $qr->category_id ? 'd-none' : '' }}">
                            <!-- Tree is not actually rendered here in Edit mode usually if we have a category from product? -->
                            <!-- Wait, edit mode logic needs check. If manual category, tree might be needed. -->
                            <!-- Re-using logic: if we have category_id from product, show input. Else... -->
                            <!-- Since we don't have the tree HTML passed to edit view typically (wait, check controller), we rely on pre-filled Input -->
                        </div>
                    </div>--}}

                    <!-- @php
                            $roleId = Auth::user()->role_id;
                        @endphp
                        @if($roleId != 3)
                        <div class="col-md-4 mt-3">
                            <label class="form-check-label" for="is_old_qr">{{ __('Is Old Qr?') }}</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_old_qr" name="is_old_qr" {{ $qr->old_qr_number ? 'checked' : '' }}>
                            </div>
                        </div>

                        <div class="col-md-4 mt-3 {{ $qr->old_qr_number ? '' : 'd-none' }}" id="old_qr_section">
                            <x-input label="Old Qr Number" name="old_qr_number" id="old_qr_number" type="text"
                                value="{{ $qr->old_qr_number }}" />
                        </div>
                        @endif -->

                    <div class="col-12 mt-4">
                        <div class="d-flex gap-2 border-bottom pb-2 justify-content-end ">
                            <button type="button" id="addContentBtn" class="btn btn-sm btn-primary">
                                + {{ __('Add Content') }}
                            </button>
                        </div>

                        <div id="contentWrapper" class="mt-4">
                            @php
                                $oldContent = old('description');
                                $contentData = [];
                                if ($oldContent) {
                                    $contentData = $oldContent;
                                } elseif ($qr->cropQrLanguages->isNotEmpty()) {
                                    foreach ($qr->cropQrLanguages as $cl) {
                                        $contentData[$cl->language_id] = $cl->content;
                                    }
                                }
                            @endphp

                            @foreach($contentData as $langId => $contentValue)
                                <div class="card mb-3 lang-block">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <select class="form-control lang-select" style="width: auto;" required>
                                                <option value="" disabled>{{ __('Select Language') }}</option>
                                                @foreach($langauges as $lang)
                                                    <option value="{{ $lang->id }}" {{ $lang->id == $langId ? 'selected' : '' }}>
                                                        {{ $lang->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-danger btn-sm remove-btn">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                        <div class="editor" style="height: 200px;">{!! $contentValue !!}</div>
                                        <input type="hidden" class="desc-input" name="description[{{ $langId }}]"
                                            value="{{ $contentValue }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <template id="contentTemplate">
                        <div class="card mb-3 lang-block">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <select class="form-control lang-select" style="width: auto;" required>
                                        <option value="" disabled selected>{{ __('Select Language') }}</option>
                                        @foreach($langauges as $lang)
                                            <option value="{{ $lang->id }}">{{ ucfirst($lang->title) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-danger btn-sm remove-btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                                <div class="editor" style="height: 200px;"></div>
                                <input type="hidden" class="desc-input" name="description[]">
                            </div>
                        </div>
                    </template>
                </div>

                <!--######## Thumbnail Information ##########-->
                <div>
                    <div class="pb-2 fz-18 mt-4">
                        {{ __('Images') }}
                    </div>
                </div>
                <div class="row mb-3">
                    {{--
                    <div class="col-12">
                        <div class="card card-body h-100" style="display:inline-block">
                            <div class="mb-2">
                                <h5>
                                    {{ __('Thumbnail') }}
                                    <span class="text-primary">{{ __('(Ratio 1280 x 960 px)') }}</span>
                                </h5>
                                @error('thumbnail')
                                <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                            <x-image-picker name="thumbnail" :value="$qr->thumbnail" />
                        </div>
                    </div>
                    --}}

                    <div class="col-12 mt-3" id="additionalThumbnailSection">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="mb-2">
                                    <h5>
                                        {{ __('Additional Thumbnail') }}
                                        <span class="text-primary">{{ __('(Ratio 1280 x 960 px)') }}</span>
                                    </h5>
                                    @error('additionThumbnail')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="d-flex flex-wrap gap-2" id="additionalElements">
                                    <!-- Pre-filled via JS using $qr->medias -->
                                </div>

                                <template id="imagePickerTemplate">
                                    <div class="thumbnail-wrapper d-flex flex-column align-items-center gap-2 p-2"
                                        style="width: 200px; position: relative;">
                                        <button type="button" class="delete btn btn-sm btn-outline-danger circleIcon m-1"
                                            style="display:none; position: absolute; top: 5px; right: 5px; z-index: 10;">
                                            <img src="{{ asset('assets/icons-admin/trash.svg') }}" loading="lazy"
                                                alt="trash" />
                                        </button>
                                        <x-image-picker name="additionThumbnail[]" style="width: 100%; height: 150px;" />
                                        <input type="text" name="additionThumbnailNames[]"
                                            class="form-control image-name-input d-none" placeholder="Image Name">
                                    </div>
                                </template>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3 justify-content-end align-items-center my-3">
            <a href="{{ route('admin.qr.index') }}" class="btn btn-lg btn-outline-secondary rounded py-2">
                {{ __('Cancel') }}
            </a>
            <button type="submit" class="btn btn-lg btn-primary rounded py-2 px-5">
                {{ __('Update') }}
            </button>
        </div>

    </form>
@endsection
@push('css')
    <style>
        .category-tree {
            list-style: none;
            font-size: 16px;
            color: #5b6e88;
        }

        .category-tree li {
            line-height: 1.6;
        }

        .category-tree li input {
            margin-right: 5px;
        }

        .circleIcon {
            position: absolute;
        }

        .thumbnail-wrapper {
            border: 2px dashed var(--theme-color);
        }
    </style>
@endpush
@push('scripts')
    <script>
        correctULTagFromQuill = (str) => {
            if (str) {
                let re = /(<ol><li data-list="bullet">)(.*?)(<\/ol>)/;
                let strArr = str.split(re);

                while (
                    strArr.findIndex((ele) => ele === '<ol><li data-list="bullet">') !== -1
                ) {
                    let index = strArr.findIndex(
                        (ele) => ele === '<ol><li data-list="bullet">'
                    );
                    if (index) {
                        strArr[index] = '<ul><li data-list="bullet">';
                        let endTagIndex = strArr.findIndex((ele) => ele === "</ol>");
                        strArr[endTagIndex] = "</ul>";
                    }
                }
                return strArr.join("");
            }
            return str;
        };

        var toolbarOptions = [
            [{
                'header': [1, 2, 3, 4, 5, 6, false]
            }],
            [{
                'font': []
            }],
            ['bold', 'italic', 'underline', 'strike', 'blockquote'],
            [{
                'list': 'ordered'
            }, {
                'list': 'bullet'
            }],
            [{
                'align': []
            }],
            ['link', 'image', 'video'],
            [{
                'color': []
            }, {
                'background': []
            }],
        ];

        window.quillInstances = {};
        const existingDescriptions = @json($qr->cropQrLanguages->pluck('content', 'language_id'));

        $(document).ready(function () {
            $('.select2').select2({
                width: '100%'
            });
            $('.editor').each(function () {
                var editorId = $(this).attr('id');
                if (editorId) {
                    var inputId = editorId.replace('editor_', 'description_');
                    // Extract Lang ID
                    var langId = editorId.split('_')[1];

                    var quill = new Quill('#' + editorId, {
                        theme: 'snow',
                        modules: {
                            toolbar: toolbarOptions
                        }
                    });
                    window.quillInstances[editorId] = quill;

                    // Pre-fill content
                    if (existingDescriptions[langId]) {
                        quill.clipboard.dangerouslyPasteHTML(existingDescriptions[langId]);
                        document.getElementById(inputId).value = existingDescriptions[langId];
                        $('#desc_wrapper_' + langId).removeClass('d-none');
                    }

                    quill.on('text-change', function () {
                        document.getElementById(inputId).value = correctULTagFromQuill(quill.root.innerHTML);
                    });
                }
            });
        });
    </script>

    <script>
        $(document).ready(function () {

            const $additionalThumbnailSection = $('#additionalThumbnailSection');
            const $nameLabel = $('label[for="name"]');
            const $productDropdownContainer = $('#productDropdownContainer');
            const $productSelect = $('#product_id');
            const $categoryNameInput = $('#categoryNameInput');
            const $descriptionWrapper = $('.description-wrapper');

            const $isOldQr = $('#is_old_qr');
            const $oldQrSection = $('#old_qr_section');

            $isOldQr.on('change', function () {
                if ($(this).is(':checked')) {
                    $oldQrSection.removeClass('d-none');
                } else {
                    $oldQrSection.addClass('d-none');
                    $('#old_qr_number').val('');
                }
            });

            // Trigger once on load to sync state
            const oldQrVal = $('#old_qr_number').val();
            if ((oldQrVal && oldQrVal.trim() !== '') || $isOldQr.is(':checked')) {
                $isOldQr.prop('checked', true); // Ensure checked if value exists
                $oldQrSection.removeClass('d-none');
            } else {
                $oldQrSection.addClass('d-none');
            }

            // AJAX fetch for parent product details
            $productSelect.on('change', function () {
                var productId = $(this).val();
                if (productId) {
                    // Auto-fill Crop Name with Product Name
                    $('#name').val($(this).find('option:selected').text().trim());

                    var url = "{{ route('admin.qr.product.details', ':id') }}";
                    url = url.replace(':id', productId);

                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function (response) {
                            if (response.category_name) {
                                $categoryNameInput.removeClass('d-none').val(response.category_name);
                                $('#category_id').val(response.category_id);
                            } else {
                                $categoryNameInput.val('');
                                $('#category_id').val('');
                            }

                            // Check if we have existing descriptions loaded from DB
                            const hasDbDescriptions = Object.keys(existingDescriptions).length > 0;
                            const dbProductId = "{{ $qr->product_id ?? 'null' }}";
                            const isProgrammaticLoad = (dbProductId == productId) && hasDbDescriptions;

                            // Helper to decode HTML entities provided by server if incorrectly escaped
                            function decodeHtml(html) {
                                var txt = document.createElement("textarea");
                                txt.innerHTML = html;
                                return txt.value;
                            }

                            if (response.descriptions) {
                                // First hide ALL descriptions to be safe
                                $descriptionWrapper.addClass('d-none');

                                // Iterate over Product's supported languages (response.descriptions)
                                $.each(response.descriptions, function (langId, content) {
                                    var quill = window.quillInstances['editor_' + langId];
                                    if (quill) {
                                        // Decide Content:
                                        // 1. If Initial Load (isProgrammaticLoad) AND we have a saved value in existingDescriptions -> Use Saved Value
                                        // 2. Otherwise (Manual Change OR No Saved Value) -> Use Product Default (content)

                                        let finalContent = content; // Default to Product Master content

                                        if (isProgrammaticLoad && existingDescriptions[langId] !== undefined) {
                                            finalContent = existingDescriptions[langId];
                                        }

                                        // Decode if needed
                                        var decodedContent = finalContent;
                                        if (finalContent && typeof finalContent === 'string' && finalContent.includes('&lt;')) {
                                            decodedContent = decodeHtml(finalContent);
                                        }

                                        quill.clipboard.dangerouslyPasteHTML(decodedContent || '');
                                        $('#description_' + langId).val(decodedContent || '');

                                        // Check Visibility based on parsed content
                                        // Quill always adds a newline, so we replace it to check for real text
                                        var text = quill.getText().replace(/\n/g, '').trim();
                                        var hasMedia = quill.root.querySelectorAll('img, iframe, video').length > 0;

                                        if (text.length > 0 || hasMedia) {
                                            $('#desc_wrapper_' + langId).removeClass('d-none');
                                        } else {
                                            $('#desc_wrapper_' + langId).addClass('d-none');
                                        }
                                    }
                                });
                            }
                        }
                    });
                }
            });

            // Trigger product change on load to set initial state correctly
            if ($productSelect.val()) {
                $productSelect.trigger('change');
            }

            // User Select Change
            $('#user_id').on('change', function () {
                if ($(this).is('select')) {
                    var selectedOption = $(this).find('option:selected');
                    var companyName = selectedOption.data('company');
                    var companyId = selectedOption.data('company-id');
                    $('#company_name').val(companyName || '');
                    $('#company_id').val(companyId || '');
                }
            })
        });
    </script>

    <!-- additional thumbnail script -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const additionalContainer = document.getElementById("additionalElements");
            const pickerTemplate = document.getElementById("imagePickerTemplate");

            const existingMedia = @json($qr->medias);

            function initializeImagePicker(wrapper) {
                if (!wrapper) return;

                const removeBtn = wrapper.querySelector(".delete");
                const thumbnailPathInput = wrapper.querySelector(".thumbnailPath");
                const imageHolder = wrapper.querySelector(".mainThumbnail img");
                const nameInput = wrapper.querySelector(".image-name-input");

                if (thumbnailPathInput.value && nameInput) nameInput.classList.remove('d-none');

                removeBtn?.addEventListener("click", () => removeThumbnail(wrapper));

                new MutationObserver(() => {
                    const newValue = thumbnailPathInput.value;
                    removeBtn.style.display = newValue ? "block" : "none";
                    if (nameInput) {
                        if (newValue) nameInput.classList.remove('d-none');
                        else nameInput.classList.add('d-none');
                    }
                    const allWrappers = [...additionalContainer.querySelectorAll(".thumbnail-wrapper")];
                    if (newValue && allWrappers.at(-1) === wrapper) addThumbnail();
                }).observe(thumbnailPathInput, {
                    attributes: true,
                    attributeFilter: ["value"]
                });

                wrapper.setUrlCallback = function (items) {
                    if (!items?.length) return;
                    const firstItem = items[0];
                    const imageUrl = firstItem.url;
                    thumbnailPathInput.value = imageUrl.replace(window.location.origin + "/storage/", "");
                    imageHolder.src = imageUrl;

                    thumbnailPathInput.dispatchEvent(new Event("input", {
                        bubbles: true
                    }));

                    for (let i = 1; i < items.length; i++) {
                        addThumbnail({
                            url: items[i].url
                        });
                    }
                };
                initializeLfmForElement(wrapper);
            }

            function initializeLfmForElement(container) {
                container.querySelectorAll(".lfm").forEach(button => {
                    button.addEventListener("click", e => {
                        e.preventDefault();
                        const iframe = document.getElementById("lfmIframe");
                        iframe.dataset.containerId = button.dataset.containerId;
                        iframe.src = `${route_prefix}?type=file&callback=SetUrl`;
                        $("#lfmModal").modal("show");
                    });
                });
            }

            function addThumbnail(item = null) {
                if (!pickerTemplate) return;
                const clone = pickerTemplate.content.cloneNode(true);
                const newWrapper = clone.querySelector(".thumbnail-wrapper");
                const container = newWrapper.querySelector(".image-container");
                container.dataset.containerId = `picker-${Date.now()}-${Math.floor(Math.random() * 1000)}`;

                additionalContainer.appendChild(clone);
                const insertedWrapper = additionalContainer.lastElementChild;
                initializeImagePicker(insertedWrapper);

                if (item) {
                    const input = insertedWrapper.querySelector(".thumbnailPath");
                    const img = insertedWrapper.querySelector(".mainThumbnail img");
                    const nameInp = insertedWrapper.querySelector(".image-name-input");

                    let url = item.url || item.additional_thumbnail;
                    let name = item.name || '';

                    if (item.additional_thumbnail && !item.url) {
                        url = "{{ asset('storage') }}/" + item.additional_thumbnail;
                        input.value = item.additional_thumbnail;
                    } else {
                        input.value = url.replace(window.location.origin + "/storage/", "");
                    }

                    img.src = url;
                    if (nameInp) {
                        nameInp.value = name;
                        nameInp.classList.remove('d-none');
                    }

                    input.dispatchEvent(new Event("input", {
                        bubbles: true
                    }));

                    // Show delete button immediately for pre-filled items
                    const removeBtn = insertedWrapper.querySelector(".delete");
                    if (removeBtn) removeBtn.style.display = "block";
                }
            }

            function removeThumbnail(wrapper) {
                const allWrappers = additionalContainer.querySelectorAll(".thumbnail-wrapper");
                if (allWrappers.length > 1) {
                    wrapper.remove();
                } else {
                    const img = wrapper.querySelector(".mainThumbnail img");
                    const input = wrapper.querySelector(".thumbnailPath");
                    const nameInp = wrapper.querySelector(".image-name-input");
                    img.src = input.dataset.defaultImage;
                    input.value = "";
                    if (nameInp) {
                        nameInp.value = "";
                        nameInp.classList.add('d-none');
                    }
                }
            }

            // Initialize Existing
            if (existingMedia && existingMedia.length > 0) {
                existingMedia.forEach(media => {
                    addThumbnail(media);
                });
                addThumbnail(); // Add one empty at end
            } else {
                addThumbnail();
            }

            window.SetUrl = function (items) {
                const iframe = document.getElementById("lfmIframe");
                if (!iframe?.dataset.containerId) return;
                const container = document.querySelector(`.image-container[data-container-id="${iframe.dataset.containerId}"]`);
                const wrapper = container?.closest(".thumbnail-wrapper");
                wrapper?.setUrlCallback?.(items);
            };
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            window.updateLanguageOptions = function () {
                var selectedLanguages = [];
                document.querySelectorAll('#contentWrapper .lang-select').forEach(select => {
                    var val = select.value;
                    if (val) {
                        selectedLanguages.push(val);
                    }
                });

                document.querySelectorAll('#contentWrapper .lang-select').forEach(select => {
                    var currentVal = select.value;
                    Array.from(select.options).forEach(option => {
                        var optionVal = option.value;
                        if (optionVal) {
                            if (selectedLanguages.includes(optionVal) && optionVal != currentVal) {
                                option.disabled = true;
                            } else {
                                option.disabled = false;
                            }
                        }
                    });
                });
            }

            function initQuill(block) {
                const editorDiv = block.querySelector('.editor');
                const hiddenInput = block.querySelector('.desc-input');
                const removeBtn = block.querySelector('.remove-btn');
                const select = block.querySelector('.lang-select');

                // Check if already initialized
                if (editorDiv.classList.contains('ql-container')) return;

                const quill = new Quill(editorDiv, {
                    theme: 'snow',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                            ['link', 'image', 'video'],
                            [{ 'color': [] }, { 'background': [] }]
                        ]
                    }
                });

                // Sync hidden input on change
                quill.on('text-change', () => {
                    hiddenInput.value = correctULTagFromQuill ? correctULTagFromQuill(quill.root.innerHTML) : quill.root.innerHTML;
                });

                // Remove block
                removeBtn.addEventListener('click', () => {
                    block.remove();
                    window.updateLanguageOptions();
                });

                // Update input name on language selection
                select.addEventListener('change', function () {
                    hiddenInput.name = `description[${this.value}]`;
                    window.updateLanguageOptions();
                });
            }

            window.addContentBlock = function (langId = null, content = null) {
                const template = document.getElementById('contentTemplate').content.cloneNode(true);
                const block = template.querySelector('.lang-block');
                const select = block.querySelector('.lang-select');
                const hiddenInput = block.querySelector('.desc-input');
                const editorDiv = block.querySelector('.editor');

                if (langId) {
                    let optionExists = false;
                    Array.from(select.options).forEach(opt => {
                        if (opt.value == langId) optionExists = true;
                    });
                    if (optionExists) select.value = langId;

                    hiddenInput.name = `description[${langId}]`;
                }

                document.getElementById('contentWrapper').appendChild(block);

                initQuill(block);

                if (content) {
                    const quill = Quill.find(editorDiv);
                    if (quill) {
                        quill.clipboard.dangerouslyPasteHTML(content);
                        hiddenInput.value = content;
                    }
                }
                window.updateLanguageOptions();
            }

            // Initialize existing blocks
            document.querySelectorAll('#contentWrapper .lang-block').forEach(block => {
                initQuill(block);
            });

            window.updateLanguageOptions();

            // Add Content Button
            const addBtn = document.getElementById('addContentBtn');
            if (addBtn) {
                addBtn.addEventListener('click', function () {
                    window.addContentBlock();
                });
            }
        });

        // Override existing handlers
        $(document).ready(function () {
            const $productSelect = $('#product_id');
            const $categorySelect = $('#category_id');
            const $additionalThumbnailSection = $('#additionalThumbnailSection');
            const $nameLabel = $('label[for="name"]');
            const $productDropdownContainer = $('#productDropdownContainer');
            const $categoryNameInput = $('#categoryNameInput');

            // Unbind old handlers
            $productSelect.off('change');

            // Fetch products based on category
            $categorySelect.on('change', function () {
                var categoryId = $(this).val();
                $productSelect.empty().append('<option value="">{{ __("Select Product") }}</option>');
                $productSelect.trigger('change'); // refresh the empty state
                
                if (categoryId) {
                    var url = "{{ route('admin.qr.products.by.category', ':id') }}";
                    url = url.replace(':id', categoryId);

                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function (products) {
                            products.forEach(function (product) {
                                $productSelect.append('<option value="' + product.id + '">' + product.name + '</option>');
                            });
                            // Refresh Select2 wrapper
                            $productSelect.trigger('change');
                        },
                        error: function (err) {
                            console.error('Error fetching products by category', err);
                        }
                    });
                }
            });

            // New Product Select Handler
            $productSelect.on('change', function () {
                var productId = $(this).val();
                if (productId) {
                    $('#name').val($(this).find('option:selected').text().trim());

                    var url = "{{ route('admin.qr.product.details', ':id') }}";
                    url = url.replace(':id', productId);

                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function (response) {
                            if (response.category_name) {
                                // $categoryNameInput.removeClass('d-none').val(response.category_name);
                                $('#category_id').val(response.category_id);
                            } else {
                                // $categoryNameInput.val('');
                                $('#category_id').val('');
                            }

                            if (response.descriptions && window.addContentBlock) {
                                function decodeHtml(html) {
                                    var txt = document.createElement("textarea");
                                    txt.innerHTML = html;
                                    return txt.value;
                                }
                                $.each(response.descriptions, function (langId, content) {
                                    let exists = false;
                                    $('#contentWrapper .lang-select').each(function () {
                                        if ($(this).val() == langId) exists = true;
                                    });

                                    if (!exists && content) {
                                        var decodedContent = content;
                                        if (content && typeof content === 'string' && content.includes('&lt;')) {
                                            decodedContent = decodeHtml(content);
                                        }
                                        window.addContentBlock(langId, decodedContent);
                                    }
                                });
                            }
                        }
                    });
                }
            });
        });
    </script>
@endpush