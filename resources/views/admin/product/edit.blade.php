@extends('layouts.app')

@section('header-title', __('Edit Product'))

@section('content')
    <div class="page-title">
        <div class="d-flex gap-2 align-items-center justify-content-end">
            <a href="{{ route('admin.product.index') }}" class="btn btn-m btn-outline-primary">
                {{ __('Back to List') }}
            </a>
        </div>
    </div>
    <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card mt-3">
            <div class="card-body">

                <div class="">
                    <x-input label="Product Name" name="name" id="product_name" type="text" placeholder="Product Name"
                        required="true" value="{{ $product->name }}" />
                </div>

                <div class="mt-4">
                    <div>
                        <x-select label="Category" name="category_id" required="true">
                            <option value="">{{ __('Select Category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>
                </div>

                <!-- <label for="basic-url" class="form-label mt-2">Product Permalink/Slug</label>
                                                                                    <div class="input-group mb-3">
                                                                                        <span class="input-group-text" id="basic-addon3">{{ config('app.url') }}</span>
                                                                                        <input type="text" name="slug" placeholder="your-product-permalink" class="form-control"
                                                                                            id="basic-url" aria-describedby="basic-addon3" value="{{ $product->slug }}">
                                                                                    </div> -->

                @error('slug')
                    <p class="text text-danger m-0">{{ $message }}</p>
                @enderror

                <!--######## Content Information ##########-->
                <div class=" mt-4">
                    <div class="d-flex gap-2 border-bottom pb-2 justify-content-end ">
                        <!-- <div class="d-flex gap-2 align-items-center">
                                                                                                    <i class="fa-solid fa-file-lines"></i>
                                                                                                    <h5>{{ __('Product Content') }}</h5>
                                                                                                </div> -->
                        <button type="button" id="addContentBtn" class="btn btn-sm btn-primary">
                            + {{ __('Add Content') }}
                        </button>
                    </div>

                    <div id="contentWrapper" class="mt-4">
                        @error('content')
                            <p class="text-danger mb-2">{{ $message }}</p>
                        @enderror
                        @error('content.*')
                            <p class="text-danger mb-2">{{ $message }}</p>
                        @enderror
                        @php
                            $oldContent = old('content');
                            if ($errors->any()) {
                                $contentData = $oldContent ?? [];
                            } else {
                                $contentData = [];
                                foreach ($product->cropLanguages as $cl) {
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
                                    <input type="hidden" class="desc-input" name="content[{{ $langId }}]"
                                        value="{{ $contentValue }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!--######## Thumbnail Information ##########-->

                <div class="row mb-3">
                    <div class="col-md-5 col-xl-3">
                        <div class="card card-body h-100" style="display:inline-block">
                            <div class="mb-2">
                                <h5>
                                    {{ __('Thumbnail') }}
                                    <span class="text-primary">(Ratio 1280 x 960 px)</span>
                                </h5>
                                @error('thumbnail')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <x-image-picker name="thumbnail" :value="$product->product_thumbnail" />

                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 justify-content-end align-items-center my-3">
                <button type="reset" class="btn btn-lg btn-outline-secondary rounded py-2">
                    {{ __('Reset') }}
                </button>
                <button type="submit" class="btn btn-lg btn-primary rounded py-2 px-5">
                    {{ __('Update') }}
                </button>
            </div>

    </form>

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
                <input type="hidden" class="desc-input" name="content[]">
            </div>
        </div>
    </template>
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

        .categoryAttribute-tree {
            list-style: none;
            font-size: 16px;
            color: #5b6e88;
        }

        .categoryAttribute-tree li {
            line-height: 1.6;
        }

        .categoryAttribute-tree li input {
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
        document.addEventListener('DOMContentLoaded', function () {

            function updateLanguageOptions() {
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

            // Initialize existing editors
            document.querySelectorAll('#contentWrapper .lang-block').forEach(block => {
                const editorDiv = block.querySelector('.editor');
                const hiddenInput = block.querySelector('.desc-input');
                const removeBtn = block.querySelector('.remove-btn');
                const select = block.querySelector('.lang-select');

                const quill = new Quill(editorDiv, { theme: 'snow' });
                quill.on('text-change', () => { hiddenInput.value = quill.root.innerHTML; });

                removeBtn.addEventListener('click', () => {
                    block.remove();
                    updateLanguageOptions();
                });

                select.addEventListener('change', function () {
                    hiddenInput.name = `content[${this.value}]`;
                    updateLanguageOptions();
                });
            });

            // Initial call
            updateLanguageOptions();

            // Add new content
            const addBtn = document.getElementById('addContentBtn');
            if (addBtn) {
                addBtn.addEventListener('click', function () {
                    const template = document.getElementById('contentTemplate').content.cloneNode(true);
                    const block = template.querySelector('.lang-block');
                    const select = block.querySelector('.lang-select');
                    const editorDiv = block.querySelector('.editor');
                    const hiddenInput = block.querySelector('.desc-input');
                    const removeBtn = block.querySelector('.remove-btn');

                    document.getElementById('contentWrapper').appendChild(block); // Append first to ensure Quill works

                    const quill = new Quill(editorDiv, { theme: 'snow' });
                    quill.on('text-change', () => { hiddenInput.value = quill.root.innerHTML; });

                    select.addEventListener('change', function () {
                        hiddenInput.name = `content[${this.value}]`;
                        updateLanguageOptions();
                    });

                    removeBtn.addEventListener('click', () => {
                        block.remove();
                        updateLanguageOptions();
                    });

                    updateLanguageOptions();
                });
            }
        });
    </script>

    <script>
        function toggleFields() {
            // Hide all fields
            document.getElementById('fileUploadField').classList.add('d-none');
            document.getElementById('youtubeField').classList.add('d-none');
            document.getElementById('vimeoField').classList.add('d-none');
            document.getElementById('dailymotionField').classList.add('d-none');

            // Get selected type
            const selectedType = document.getElementById('uploadType').value;

            // Show relevant field
            if (selectedType === 'file') {
                document.getElementById('fileUploadField').classList.remove('d-none');
            } else if (selectedType === 'youtube') {
                document.getElementById('youtubeField').classList.remove('d-none');
            } else if (selectedType === 'vimeo') {
                document.getElementById('vimeoField').classList.remove('d-none');
            } else if (selectedType === 'dailymotion') {
                document.getElementById('dailymotionField').classList.remove('d-none');
            }
        }

        $(document).ready(function () {
            toggleFields();

            var productName = $('input[name="name"]').val();

            var replace = productName.replace(/&amp;/g, '&').replace(/&#039;/g, "'").replace(/&quot;/g, '"')
                .replace(/&lt;/g, '<').replace(/&gt;/g, '>');
            $('input[name="name"]').val(replace);


            $(".selectTags").select2({
                tags: true,
                placeholder: "{{ __('Write keywords and Press enter to add new one') }}"
            });

            $('#price').on('input', function () {
                var productPrice = $(this).val() ?? 0;
                var productDiscountPrice = $('#discount_price').val() ?? 0;
                var mainPrice = productDiscountPrice > 0 ? productDiscountPrice : productPrice;
                $('.mainProductPrice').text(mainPrice);
            });

            $('#discount_price').on('input', function () {
                var productPrice = $('#price').val() ?? 0;
                var productDiscountPrice = $(this).val() ?? 0;
                var mainPrice = productDiscountPrice > 0 ? productDiscountPrice : productPrice;
                $('.mainProductPrice').text(mainPrice);
            });



            // form submit loader
            $('form').on('submit', function (e) {
                var submitButton = $(this).find('button[type="submit"]');
                var isValid = true;

                // Clear dynamic errors
                $('.content-error-msg').remove();

                if ($('#contentWrapper .lang-block').length === 0) {
                    // e.preventDefault();
                    // return false;
                }

                $('#contentWrapper .lang-block').each(function () {
                    var descInput = $(this).find('.desc-input');
                    var editorDiv = $(this).find('.editor');
                    var content = descInput.val();
                    // Strip HTML tags to check for empty content
                    var items = content.replace(/<[^>]*>/g, '').trim();

                    if (!items) {
                        isValid = false;
                        editorDiv.after('<p class="text-danger content-error-msg mt-1 mb-0">{{ __("Please enter description") }}</p>');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    return false;
                }

                submitButton.prop('disabled', true);
                submitButton.removeClass('px-5');

                submitButton.html(`<div class="d-flex align-items-center gap-1">
                                                                                        <div class="spinner-border" role="status"></div>
                                                                                        <span>Updating...</span>
                                                                                    </div>`)
            });
        });

        const generateCode = () => {
            const code = document.getElementById('barcode');
            code.value = Math.floor(Math.random() * 900000) + 100000;
        }
    </script>

    <!-- additional thumbnail script -->

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const additionalContainer = document.getElementById("additionalElements");
            const pickerTemplate = document.getElementById("imagePickerTemplate");

            function initializeImagePicker(wrapper) {
                if (!wrapper) return;

                const removeBtn = wrapper.querySelector(".delete");
                const thumbnailPathInput = wrapper.querySelector(".thumbnailPath");
                const imageHolder = wrapper.querySelector(".mainThumbnail img");

                removeBtn?.addEventListener("click", () => removeThumbnail(wrapper));

                new MutationObserver(() => {
                    const newValue = thumbnailPathInput.value;
                    removeBtn.style.display = newValue ? "block" : "none";

                    const allWrappers = [...additionalContainer.querySelectorAll(".thumbnail-wrapper")];
                    if (newValue && allWrappers.at(-1) === wrapper) addThumbnail();
                }).observe(thumbnailPathInput, {
                    attributes: true,
                    attributeFilter: ["value"]
                });

                wrapper.setUrlCallback = function (items) {
                    if (!items?.length) return;

                    const imageUrl = items[0].url;
                    thumbnailPathInput.value = imageUrl.replace(window.location.origin + "/storage/", "");
                    imageHolder.src = imageUrl;

                    thumbnailPathInput.dispatchEvent(new Event("input", {
                        bubbles: true
                    }));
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

            function addThumbnail() {
                if (!pickerTemplate) return;

                const clone = pickerTemplate.content.cloneNode(true);
                const newWrapper = clone.querySelector(".thumbnail-wrapper");
                const container = newWrapper.querySelector(".image-container");

                container.dataset.containerId = `picker-${Date.now()}-${Math.floor(Math.random() * 1000)}`;

                additionalContainer.appendChild(clone);

                initializeImagePicker(additionalContainer.lastElementChild);
            }

            function removeThumbnail(wrapper) {
                const allWrappers = additionalContainer.querySelectorAll(".thumbnail-wrapper");
                if (allWrappers.length > 1) {
                    wrapper.remove();
                } else {
                    const img = wrapper.querySelector(".mainThumbnail img");
                    const input = wrapper.querySelector(".thumbnailPath");
                    img.src = input.dataset.defaultImage;
                    input.value = "";
                }
            }

            additionalContainer.querySelectorAll(".thumbnail-wrapper").forEach(initializeImagePicker);

            window.SetUrl = function (items) {
                const iframe = document.getElementById("lfmIframe");
                if (!iframe?.dataset.containerId) return;

                const container = document.querySelector(
                    `.image-container[data-container-id="${iframe.dataset.containerId}"]`);
                const wrapper = container?.closest(".thumbnail-wrapper");
                wrapper?.setUrlCallback?.(items);
            };
        });
    </script>


    <!-- color select2 script -->
    <script>
        function formatState(state) {
            if (!state.id) {
                return state.text;
            }
            var $state = $(
                '<span class="d-flex align-items-center"> <span style="background-color:' + state.element.dataset
                    .color +
                ';width:20px;height:20px;display:inline-block; border-radius:5px;margin-right:5px;"></span>' + state
                    .text + '</span>'
            );
            return $state;
        };

        $(document).ready(function () {
            $('.colorSelect').select2({
                templateResult: formatState
            });
        });
    </script>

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

        const quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: [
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
                    [{
                        'script': 'sub'
                    }, {
                        'script': 'super'
                    }],
                    [{
                        'indent': '-1'
                    }, {
                        'indent': '+1'
                    }],
                    [{
                        'direction': 'rtl'
                    }],
                    [{
                        'color': []
                    }, {
                        'background': []
                    }],
                    ['link', 'image', 'video', 'formula']
                ]
            }
        });

        quill.on('text-change', function (delta, oldDelta, source) {
            document.getElementById('description').value = correctULTagFromQuill(quill.root.innerHTML);
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const checkboxes = document.querySelectorAll('.category-checkbox');

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    if (this.checked) {
                        let parentLi = this.closest('li').parentElement.closest('li');
                        while (parentLi) {
                            let parentCheckbox = parentLi.querySelector('.category-checkbox');
                            if (parentCheckbox && !parentCheckbox.checked) {
                                parentCheckbox.checked = true;

                                $(parentCheckbox).trigger('change');
                            }
                            parentLi = parentLi.parentElement.closest('li');
                        }
                    } else {
                        const childCheckboxes = this.closest('li').querySelectorAll(
                            'ul .category-checkbox');
                        childCheckboxes.forEach(child => {
                            if (child.checked) {
                                child.checked = false;
                                $(child).trigger('change');
                            }
                        });

                        let parentLi = this.closest('li').parentElement.closest('li');
                        while (parentLi) {
                            let parentCheckbox = parentLi.querySelector('.category-checkbox');
                            if (parentCheckbox) {
                                const siblingsChecked = parentLi.querySelectorAll(
                                    'ul .category-checkbox:checked');
                                if (siblingsChecked.length > 0) {
                                    parentCheckbox.checked = true;
                                    $(parentCheckbox).trigger('change');
                                } else {
                                    parentCheckbox.checked = false;
                                    $(parentCheckbox).trigger('change');
                                }
                            }
                            parentLi = parentLi.parentElement.closest('li');
                        }
                    }
                });
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            $('input.category-checkbox').on('change', function () {
                handleCategoryCheckbox($(this));
            });

            $('input.category-checkbox:checked').each(function () {
                handleCategoryCheckbox($(this));
            });

            function handleCategoryCheckbox($checkbox) {
                var categoryId = $checkbox.val();
                var $attributeCategory = $('.attributeCategory-' + categoryId);
                var $tree = $('.categoryAttribute-tree-' + categoryId);

                if ($checkbox.is(':checked')) {
                    $attributeCategory.removeClass('d-none');
                    $tree.removeClass('d-none');
                    $tree.find('.attributeBox').removeAttr('disabled');
                    $tree.closest('li').find('.attributeCategoryBox').prop('checked', true);
                } else {
                    $attributeCategory.addClass('d-none');
                    $tree.addClass('d-none');
                    $tree.find('.attributeBox').prop('checked', false).attr('disabled', true);
                    $tree.closest('li').find('.attributeCategoryBox').prop('checked', false).attr('disabled', true);
                }
            }
        });
    </script>

@endpush