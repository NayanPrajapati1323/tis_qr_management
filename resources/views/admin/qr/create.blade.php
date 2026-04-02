@extends('layouts.app')

@section('header-title', __('Add New QR'))

@section('content')
    <form action="{{ route('admin.qr.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="pb-2 fz-18 mt-3">
            {{ __('QR Info') }}
        </div>
        <div class="card">
            <div class="card-body">

                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('User Name') }} <span class="text-danger">*</span></label>
                        @if(auth()->user()->role_id == 3)
                            <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                            <input type="hidden" name="user_id" id="user_id" value="{{ auth()->user()->id }}">
                        @else
                            <select class="form-select" name="user_id" id="user_id" required>
                                <option value="">{{ __('Select User') }}</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" data-company="{{ $user->company->name ?? '' }}"
                                        data-company-id="{{ $user->company->id ?? '' }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">{{ __('Company Name') }}</label>
                        <input type="text" class="form-control" id="company_name" placeholder="Company Name" readonly
                            value="{{ auth()->user()->role_id == 3 ? (auth()->user()->company->name ?? '') : '' }}">
                        <input type="hidden" class="form-control" id="company_id" name="company_id"
                            value="{{ auth()->user()->role_id == 3 ? (auth()->user()->company->id ?? '') : '' }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">{{ __('Available QR') }}</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="available_qr" readonly placeholder="0">
                            <a href="{{ route('admin.payment_orders.create') }}" id="buy_plan_btn"
                                class="btn btn-danger d-none" style="z-index: 0;">{{ __('Buy QR Plan') }}</a>
                        </div>
                    </div>


                    <div class="col-md-4 mt-3">
                        <label class="form-label">{{ __('Category') }}</label>
                        <select class="form-select select2" name="category_id" id="category_id">
                            <option value="">{{ __('Select Category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mt-3" id="productDropdownContainer">
                        <x-select label="Select Product" class="form-select select2" name="product_id" id="product_id">
                            <option value="">{{ __('Select Product') }}</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <div class="col-md-4 mt-3">
                        <x-input label="Crop Name" name="name" id="name" type="text" placeholder="Enter Crop Name"
                            required="true" />
                    </div>

                    {{-- <div class="col-md-4 mt-3">
                        <label class="form-label">{{ __('Category') }}</label>
                        <input type="text" class="form-control d-none" id="categoryNameInput" readonly>
                        <!-- Hidden input for populating category_id on Product Select -->
                        <input type="hidden" name="category_id" id="category_id">
                    </div>--}}
                    <!-- 
                            @php
                                $roleId = Auth::user()->role_id;
                            @endphp
                            @if($roleId != 3)
                                <div class="col-md-4 mt-3">
                                    <label class="form-check-label" for="is_old_qr">{{ __('Is Old Qr?') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="is_old_qr" name="is_old_qr">
                                    </div>
                                </div>

                                <div class="col-md-4 mt-3 d-none" id="old_qr_section">
                                    <x-input label="Old Qr Number" name="old_qr_number" id="old_qr_number" type="text"
                                        placeholder="Enter Old Qr Number" />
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
                            <x-image-picker name="thumbnail" />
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
                                </div>

                                <template id="imagePickerTemplate">
                                    <div class="thumbnail-wrapper d-flex flex-column align-items-center gap-2 p-2"
                                        style="width: 200px; position: relative;">
                                        <button type="button" class="delete btn btn-sm btn-outline-danger circleIcon m-1"
                                            style="display:none; position: absolute; top: 5px; right: 5px; z-index: 10;">
                                            <img src="data:image/svg+xml;charset=utf-8,%3Csvg%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%0A%3Cpath%20d%3D%22M20%205.25H15.786C15.693%205.068%2015.621%204.862%2015.544%204.632L15.342%204.02499C15.138%203.41299%2014.565%203%2013.919%203H10.081C9.43499%203%208.862%203.41299%208.658%204.02499L8.45599%204.632C8.37899%204.862%208.307%205.068%208.214%205.25H4C3.586%205.25%203.25%205.586%203.25%206C3.25%206.414%203.586%206.75%204%206.75H20C20.414%206.75%2020.75%206.414%2020.75%206C20.75%205.586%2020.414%205.25%2020%205.25Z%22%20fill%3D%22%23ef4444%22%2F%3E%0A%3Cpath%20d%3D%22M14%2016.75C13.586%2016.75%2013.25%2016.414%2013.25%2016V11C13.25%2010.586%2013.586%2010.25%2014%2010.25C14.414%2010.25%2014.75%2010.586%2014.75%2011V16C14.75%2016.414%2014.414%2016.75%2014%2016.75Z%22%20fill%3D%22%23ef4444%22%2F%3E%0A%3Cpath%20d%3D%22M10%2016.75C9.586%2016.75%209.25%2016.414%209.25%2016V11C9.25%2010.586%209.586%2010.25%2010%2010.25C10.414%2010.25%2010.75%2010.586%2010.75%2011V16C10.75%2016.414%2010.414%2016.75%2010%2016.75Z%22%20fill%3D%22%23ef4444%22%2F%3E%0A%3Cpath%20opacity%3D%220.4%22%20d%3D%22M18.95%206.75L18.19%2018.2C18.08%2019.78%2017.25%2021%2015.19%2021H8.81004C6.75004%2021%205.92004%2019.78%205.81004%2018.2L5.05005%206.75H18.95Z%22%20fill%3D%22%23ef4444%22%2F%3E%0A%3C%2Fsvg%3E%0A"
                                                loading="lazy" alt="trash" />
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
            <button type="reset" class="btn btn-lg btn-outline-secondary rounded py-2">
                {{ __('Reset') }}
            </button>
            <button type="submit" class="btn btn-lg btn-primary rounded py-2 px-5">
                {{ __('Submit') }}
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
            $('.select2').select2({
                width: '100%'
            });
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
            $('form').on('submit', function () {
                var submitButton = $(this).find('button[type="submit"]');

                submitButton.prop('disabled', true);
                submitButton.removeClass('px-5');

                submitButton.html(`<div class="d-flex align-items-center gap-1">
                                                                                            <div class="spinner-border" role="status"></div>
                                                                                            <span>Submitting...</span>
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
                const nameInput = wrapper.querySelector(".image-name-input");

                // Initial check
                if (thumbnailPathInput.value && nameInput) nameInput.classList.remove('d-none');

                removeBtn?.addEventListener("click", () => removeThumbnail(wrapper));

                new MutationObserver(() => {
                    const newValue = thumbnailPathInput.value;
                    removeBtn.style.display = newValue ? "block" : "none";

                    // Toggle Name Input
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

                    // Handle first item for this wrapper
                    // If items has multiple, we iterate
                    const firstItem = items[0];
                    const imageUrl = firstItem.url;

                    thumbnailPathInput.value = imageUrl.replace(window.location.origin + "/storage/", "");
                    imageHolder.src = imageUrl;

                    // Trigger Input Event to wake observer
                    thumbnailPathInput.dispatchEvent(new Event("input", {
                        bubbles: true
                    }));

                    // Handle Multiple Selections (Add new slots)
                    for (let i = 1; i < items.length; i++) {
                        addThumbnail(items[i]);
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

                // Pre-fill if item provided
                if (item) {
                    const input = insertedWrapper.querySelector(".thumbnailPath");
                    const img = insertedWrapper.querySelector(".mainThumbnail img");
                    const nameInp = insertedWrapper.querySelector(".image-name-input");

                    const url = item.url;
                    input.value = url.replace(window.location.origin + "/storage/", "");
                    img.src = url;
                    if (nameInp) nameInp.classList.remove('d-none');

                    input.dispatchEvent(new Event("input", {
                        bubbles: true
                    }));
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
        ];

        window.quillInstances = {};
        $(document).ready(function () {
            $('.editor').each(function () {
                var editorId = $(this).attr('id');
                if (editorId) {
                    var inputId = editorId.replace('editor_', 'description_');

                    var quill = new Quill('#' + editorId, {
                        theme: 'snow',
                        modules: {
                            toolbar: toolbarOptions
                        }
                    });
                    window.quillInstances[editorId] = quill;

                    quill.on('text-change', function () {
                        document.getElementById(inputId).value = correctULTagFromQuill(quill.root.innerHTML);
                    });
                }
            });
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
    <script>
        $(document).ready(function () {
            const $productSelect = $('#product_id');
            const $categorySelect = $('#category_id');
            const $categoryTreeWrapper = $('#categoryTreeWrapper');
            const $categoryNameInput = $('#categoryNameInput');
            const $descriptionWrapper = $('.description-wrapper');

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

                            // 1. Update Categories
                            // Uncheck all first
                            $('.category-checkbox').prop('checked', false);

                            // If we have a category name, show it and hide the tree
                            if (response.category_name) {
                                $categoryTreeWrapper.addClass('d-none');
                                $categoryNameInput.removeClass('d-none').val(response.category_name);

                                // Set hidden category_id if available
                                $('#category_id').val(response.category_id);

                            } else {
                                // Fallback if no name
                                $categoryTreeWrapper.removeClass('d-none');
                                $categoryNameInput.addClass('d-none');
                                $('#category_id').val(''); // Clear if falling back to tree
                            }

                            // Check checkboxes anyway for form submission if needed (hidden tree still holds values)
                            if (response.categories && response.categories.length > 0) {
                                response.categories.forEach(function (catId) {
                                    $('input.category-checkbox[value="' + catId + '"]').prop('checked', true).trigger('change');
                                });
                            }
                            console.log('response');
                            console.log(response);

                            // 2. Update Descriptions
                            if (response.descriptions) {
                                // First hide ALL descriptions
                                $descriptionWrapper.addClass('d-none');

                                // Helper to decode HTML entities provided by server if incorrectly escaped
                                function decodeHtml(html) {
                                    var txt = document.createElement("textarea");
                                    txt.innerHTML = html;
                                    return txt.value;
                                }

                                $.each(response.descriptions, function (langId, content) {
                                    // Show ONLY this language wrapper
                                    $('#desc_wrapper_' + langId).removeClass('d-none');

                                    var quill = window.quillInstances['editor_' + langId];
                                    if (quill) {
                                        // Decode content if it appears to be escaped (contains &lt;)
                                        var decodedContent = content;
                                        if (content && typeof content === 'string' && content.includes('&lt;')) {
                                            decodedContent = decodeHtml(content);
                                        }

                                        quill.clipboard.dangerouslyPasteHTML(decodedContent || '');
                                        // Also update the hidden input immediately with the decoded content
                                        // Note: dangerousPasteHTML triggers text-change which also updates the input, but this safe-guards initial state
                                        $('#description_' + langId).val(decodedContent || '');
                                    }
                                });
                            }
                        },
                        error: function (err) {
                            console.error('Error fetching product details', err);
                        }
                    });
                } else {
                    $descriptionWrapper.addClass('d-none');
                }
            });

            // Fetch User Details Logic
            function fetchUserDetails(userId) {
                if (!userId) return;

                var url = "{{ route('admin.qr.user.details', ':id') }}";
                url = url.replace(':id', userId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function (res) {
                        $('#available_qr').val(res.available_qr);
                        if (res.available_qr <= 0) {
                            $('#buy_plan_btn').removeClass('d-none');
                            $('button[type="submit"]').prop('disabled', true);
                            if (typeof toastr !== 'undefined') {
                                toastr.error('No available QR limit for this user. Please buy a plan.');
                            }
                        } else {
                            $('#buy_plan_btn').addClass('d-none');
                            $('button[type="submit"]').prop('disabled', false);
                        }
                    },
                    error: function (err) {
                        console.error(err);
                    }
                });
            }

            // User Select Change - Show Company Name & Fetch Available QR
            $('#user_id').on('change', function () {
                // If it is a select element
                if ($(this).is('select')) {
                    var selectedOption = $(this).find('option:selected');
                    var companyName = selectedOption.data('company');
                    var companyId = selectedOption.data('company-id');

                    $('#company_name').val(companyName || '');
                    $('#company_id').val(companyId || '');
                }

                var userId = $(this).val();
                if (userId) {
                    fetchUserDetails(userId);
                } else {
                    $('#company_name').val('');
                    $('#company_id').val('');
                    $('#available_qr').val('');
                }
            });

            // Auto-trigger for Role 3 (Hidden Input) or Pre-selected value
            var initialUserId = $('#user_id').val();
            if (initialUserId) {
                // accessing logic for role 3 is implied if it's not a select or just has value
                fetchUserDetails(initialUserId);
            }

            @if($users->count() == 1 && auth()->user()->role_id != 3)
                var $userSelect = $('#user_id');
                if ($userSelect.is('select') && $userSelect.find('option').length > 1) {
                    // Select the second option (first is placeholder)
                    $userSelect.prop('selectedIndex', 1).trigger('change');
                }
            @endif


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
            const $additionalThumbnailSection = $('#additionalThumbnailSection');
            const $nameLabel = $('label[for="name"]');
            const $nameInput = $('#name');
            const $productDropdownContainer = $('#productDropdownContainer');
            const $categoryNameInput = $('#categoryNameInput');
            const $categoryTreeWrapper = $('#categoryTreeWrapper');

            // Unbind old handlers
            $productSelect.off('change');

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
                            // 1. Update Categories
                            $('.category-checkbox').prop('checked', false);
                            if (response.category_name) {
                                $categoryTreeWrapper.addClass('d-none');
                                $categoryNameInput.removeClass('d-none').val(response.category_name);
                                $('#category_id').val(response.category_id);
                            } else {
                                $categoryTreeWrapper.removeClass('d-none');
                                $categoryNameInput.addClass('d-none');
                                $('#category_id').val('');
                            }
                            if (response.categories && response.categories.length > 0) {
                                response.categories.forEach(function (catId) {
                                    $('input.category-checkbox[value="' + catId + '"]').prop('checked', true).trigger('change');
                                });
                            }

                            // 2. Update Descriptions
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
    <script>
        $(document).ready(function () {

            /* ---------- Select2 ---------- */
            $('#product_id').select2({ width: '100%' });

            /* ---------- PRODUCT CHANGE (ONLY ONE) ---------- */
            $('#product_id').on('change', function () {

                let productId = $(this).val();

                // CLEAR previous data (CRITICAL)
                $('#contentWrapper').empty();
                window.updateLanguageOptions();

                if (!productId) return;

                // Autofill crop name ONLY if empty
                if (!$('#name').val()) {
                    $('#name').val($(this).find('option:selected').text().trim());
                }

                let url = "{{ route('admin.qr.product.details', ':id') }}";
                url = url.replace(':id', productId);

                $('#contentWrapper').html('<p class="text-muted">Loading content...</p>');

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function (response) {

                        $('#contentWrapper').empty();

                        /* ---------- CATEGORY ---------- */
                        $('.category-checkbox').prop('checked', false);

                        if (response.category_name) {
                            $('#categoryTreeWrapper').addClass('d-none');
                            $('#categoryNameInput')
                                .removeClass('d-none')
                                .val(response.category_name);
                            $('#category_id').val(response.category_id);
                        } else {
                            $('#categoryTreeWrapper').removeClass('d-none');
                            $('#categoryNameInput').addClass('d-none');
                            $('#category_id').val('');
                        }

                        if (response.categories) {
                            response.categories.forEach(catId => {
                                $('input.category-checkbox[value="' + catId + '"]')
                                    .prop('checked', true)
                                    .trigger('change');
                            });
                        }

                        /* ---------- LANGUAGE CONTENT ---------- */
                        if (response.descriptions && window.addContentBlock) {

                            function decodeHtml(html) {
                                let txt = document.createElement("textarea");
                                txt.innerHTML = html;
                                return txt.value;
                            }

                            $.each(response.descriptions, function (langId, content) {
                                if (!content) return;

                                let decoded = content.includes('&lt;')
                                    ? decodeHtml(content)
                                    : content;

                                window.addContentBlock(langId, decoded);
                            });

                        } else {
                            $('#contentWrapper').html(
                                '<p class="text-muted">No language content found</p>'
                            );
                        }
                    },
                    error: function () {
                        $('#contentWrapper').html(
                            '<p class="text-danger">Failed to load product data</p>'
                        );
                    }
                });
            });

        });
    </script>

@endpush