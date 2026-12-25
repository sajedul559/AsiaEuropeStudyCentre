
let rcMedia = $(".packages_module").length; // Declare rcMedia here to initialize it globally
let rcDownload = $(".download_module").length; // Declare rcMedia here to initialize it globally
let globalItemIndex = 0;
$(document).ready(function () {
    $('.toggle-checkbox').on('change', function () {
            let labelSelector = $(this).data('label');
            $(labelSelector).text($(this).is(':checked') ? 'Active' : 'Deactive');
        });
    // Triggered when a file is selected
    $(".image_pick").on("change", function (e) {
        var file = e.target.files[0];
        const targetPreview = $(this).attr("data-image-for");

        // Check if a file was selected
        if (file) {
            var reader = new FileReader();

            // Closure to capture the file information
            reader.onload = function (e) {
                // Set the image source to the uploaded file
                $(`#${targetPreview}`).attr("src", e.target.result);
            };

            // Read the file as a URL
            reader.readAsDataURL(file);
        }
    });
});
$(document).on('change', '#first_button_type', function () {
    const type = $(this).val();

    $('#first_button_link_group').toggleClass('d-none', type !== 'link');
    $('#first_button_pdf_group').toggleClass('d-none', type !== 'pdf');

    if (type === 'link') {
        $('#first_button_pdf').val(''); // clear PDF field
    } else if (type === 'pdf') {
        $('#first_button_link').val(''); // clear Link field
    }
});

$(document).on('change', '#second_button_type', function () {

    const type = $(this).val();

    $('#second_button_link_group').toggleClass('d-none', type !== 'link');
    $('#second_button_pdf_group').toggleClass('d-none', type !== 'pdf');

    if (type === 'link') {
        $('#second_button_pdf').val('');
    } else if (type === 'pdf') {
        $('#second_button_link').val('');
    }
});

// Trigger on page load to show the correct fields
$(document).ready(function () {
    $('#first_button_type').trigger('change');
    $('#second_button_type').trigger('change');
});


$(document).on('change', '.toggle-type', function () {
    let type = $(this).val();
    let counter = $(this).data('counter');
    let index = $(this).data('index');
    let container = $(this).closest('.position-relative');

    if (type === 'link') {
        $(`#link-input-${index}-${counter}`).removeClass('d-none');
        $(`#pdf-input-${index}-${counter}`).addClass('d-none');

        // Remove old PDF preview if switching to link
        container.find('.old-pdf-wrapper').remove();
    } else {
        $(`#link-input-${index}-${counter}`).addClass('d-none');
        $(`#pdf-input-${index}-${counter}`).removeClass('d-none');

        // Clear the link input so it doesn't get submitted
        container.find(`input[name$="[${index}][items][${counter}][link]"]`).val('');
    }
});


// $(document).on('change', '.type-selector', function () {
//     let selectedType = $(this).val();
//     let container = $(this).closest('.download-inner-item');

//     if (selectedType === 'pdf') {
//         container.find('.input-group-pdf').show();
//         container.find('.input-group-link').hide();
//         container.find('.dummy-link').prop('disabled', false); // include hidden link input
//         container.find('.dummy-pdf').prop('disabled', true);   // disable dummy for pdf
//     } else {
//         container.find('.input-group-pdf').hide();
//         container.find('.input-group-link').show();
//         container.find('.dummy-link').prop('disabled', true);  // disable dummy for link
//         container.find('.dummy-pdf').prop('disabled', false);  // include hidden pdf input
//     }
// });




function generateSlug(event) {
    const title = $(event).val();
    const slug = title
        .toLowerCase()
        .trim()
        .replace(/[\s\W-]+/g, "-") // Replace spaces and non-word characters with hyphens
        .replace(/^-+|-+$/g, "");

    const slugInput = $('input[name="slug"]');
    if (slugInput.prop("readonly")) {
        slugInput.val(slug);
    }
}
function addMediaItem() {
    let parentMediaSec = $('.media-sliders-sec');
    let sliderIndex = 0;
    let countModule = $(".packages_module").length + 1;

    if(parentMediaSec.length > 0) {
        // Get the highest existing slider index and increment by 1
        let maxIndex = -1;
        parentMediaSec.each(function() {
            let currentIndex = parseInt($(this).data('slider-index'));
            if (currentIndex > maxIndex) {
                maxIndex = currentIndex;
            }
        });
        sliderIndex = maxIndex + 1;
    }

    let data = `
        <div class="packages_module media-sliders-sec" data-slider-index="${sliderIndex}">
            <h3>Section ${countModule}</h3>
            <div class="row mb-3 form-group">
                <div class="image_module"></div>
                <div class="form-group col-sm-12 p-0 pull-left">
                    <button type="button" class="mx-3 btn btn-sm btn-success add_image" onclick="addImage(this)">
                        <i class="fa fa-plus-circle"></i> Add Media Item to this section
                    </button>
                </div>
            </div>
            <div class="row mb-3 form-group">
                <div class="col-sm-6 my-4">
                    <button type="button" class="btn btn-sm btn-danger remove_package"
                        onclick="if (confirm('Are You Sure ?')){ $(this).closest('.packages_module').remove(); reindexSections();}">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </div>
            <hr>
        </div>`;

    $("#packages_module_group").append(data);
}
function reindexSections() {

    $('.packages_module.media-sliders-sec').each(function(index) {
        $(this).find('h3').text('Section ' + (index + 1));
    });
}
function reindexSectionsForDownload() {
    $('.download_module.download-sliders-sec').each(function(index) {
        $(this).find('h3').text('Section ' + (index + 1));
    });
}

function addImage(element) {
    let parentModule = $(element).closest(".packages_module");
    let sliderIndex = parentModule.data('slider-index');
    let imageModule = parentModule.find(".image_module");

    // Find the highest existing item index in this section
    let maxItemIndex = -1;
    imageModule.find('.media-sliders-items').each(function() {
        let currentIndex = parseInt($(this).data('item-index'));
        if (currentIndex > maxItemIndex) {
            maxItemIndex = currentIndex;
        }
    });
    let itemIndex = maxItemIndex + 1;

    let data = `
        <div class="position-relative border p-3 rounded mb-3 media-sliders-items" data-item-index="${itemIndex}">
            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 remove_image"
                onclick="if (confirm('Are You Sure ?')){$(this).closest('.position-relative').remove();}">
                <i class="fa fa-trash"></i>
            </button>

             <div class="row mb-3 form-group">
                <div class="col-sm-8">
                    <label class="d-block">Image</label>
                    <input name="sections[media][sliders][${sliderIndex}][items][${itemIndex}][img]" class="image-upload-input" type="file" accept="image/*"  onchange="previewImage(this)">
                </div>
                <div class="col-sm-4">
                    <img width="64" height="64" class="image-preview mt-2" src="" alt="Preview" style="display: none;">
                </div>
            </div>

            <div class="row form-group mb-3">
                <div class="col-sm-12">
                    <label class="d-block">Type</label>
                    <select class="form-control toggle-type"
                        name="sections[media][sliders][${sliderIndex}][items][${itemIndex}][type]"
                        data-index="${sliderIndex}" data-counter="${itemIndex}">
                        <option value="link">Link</option>
                        <option value="pdf">PDF Upload</option>
                    </select>
                </div>
            </div>

            <div class="row form-group mb-3 link-input" id="link-input-${sliderIndex}-${itemIndex}">
                <div class="col-sm-12">
                    <label class="d-block">Link</label>
                    <input type="text" name="sections[media][sliders][${sliderIndex}][items][${itemIndex}][link]"
                        class="form-control" placeholder="Enter Link">
                </div>
            </div>

            <div class="row form-group mb-3 d-none pdf-input" id="pdf-input-${sliderIndex}-${itemIndex}">
                <div class="col-sm-12">
                    <label class="d-block">PDF Upload</label>
                    <input type="file" name="sections[media][sliders][${sliderIndex}][items][${itemIndex}][pdf]"
                        class="form-control" accept="application/pdf">
                </div>
            </div>

            <div class="row form-group mb-3">
                <div class="col-sm-12">
                    <label class="d-block">Title</label>
                    <input type="text" name="sections[media][sliders][${sliderIndex}][items][${itemIndex}][title]"
                        class="form-control" placeholder="Enter Title">
                </div>
            </div>

            <div class="row form-group mb-3">
                <div class="col-sm-12">
                    <label class="d-block">Sub Title</label>
                    <input type="text" name="sections[media][sliders][${sliderIndex}][items][${itemIndex}][sub_title]"
                        class="form-control" placeholder="Enter Sub Title">
                </div>
            </div>
        </div>`;

    imageModule.append(data);
}



// Function to preview images
function previewImage(input) {
    const previewElement = $(input).closest('.row').find('.image-preview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            previewElement.attr('src', e.target.result);
            previewElement.show();
        }

        reader.readAsDataURL(input.files[0]);
    } else {
        previewElement.hide();
    }
}


function addDownloadItem() {
    let parentMediaSec = $('.download-sliders-sec');
    let sliderIndex = 0;
    let countModule = $(".download_module").length + 1;

    if(parentMediaSec.length > 0) {
        // Get the highest existing slider index and increment by 1
        let maxIndex = -1;
        parentMediaSec.each(function() {
            let currentIndex = parseInt($(this).data('download-index'));
            if (currentIndex > maxIndex) {
                maxIndex = currentIndex;
            }
        });
        sliderIndex = maxIndex + 1;
    }



    let data = `
    <div class="download_module download-sliders-sec" data-download-index="${sliderIndex}">
        <h3>Section ${countModule}</h3>

        <div class="form-group pb-4">
            <label>Title <span class="error"></span></label>
            <input type="text" name="sections[download][sliders][${sliderIndex}][title]" class="form-control" placeholder="Title...">
        </div>
        <div class="form-group pb-2">
            <label>Image</label>
            <div class="row mb-3">
                <div class="col-lg-8 col-md-12 col p-0">
                    <div class="ic-form-group position-relative">
                        <input type="file" name="sections[download][sliders][${sliderIndex}][img]" accept="image/*" onchange="previewImage(this)">
                    </div>
                </div>
                <div class="col-sm-4">
                    <img width="64" height="64" class="image-preview mt-2" src="" alt="Preview" style="display: none;">
                 </div>

            </div>
        </div>
        <div class="row mb-3 form-group">
            <div class="pdf_module" data-inner-counter="0"></div>
            <div class="form-group col-sm-12 p-0 pull-left">
                <button type="button" class="mx-3 btn btn-sm btn-success add_image" onclick="addPdf(this)">
                    <i class="fa fa-plus-circle"></i> Add Item to this section
                </button>
            </div>
        </div>
        <div class="row mb-3 form-group">
            <div class="col-sm-6 my-4">
                <button type="button" class="btn btn-sm btn-danger remove_download" onclick="if (confirm('Are You Sure ?')){ $(this).closest('.download_module').remove();  reindexSectionsForDownload();}">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>
        <hr>
    </div>
    `;

    $("#download_module_group").append(data);
}





function addPdf(element) {
    let parentModule = $(element).closest(".download_module");
    let sliderIndex = parentModule.data('download-index');
    let pdfModule = parentModule.find(".pdf_module");

    // Find the highest existing item index in this section
    let maxItemIndex = -1;
    pdfModule.find('.download-sliders-items').each(function () {
        let currentIndex = parseInt($(this).data('item-index'));
        if (currentIndex > maxItemIndex) {
            maxItemIndex = currentIndex;
        }
    });
    let itemIndex = maxItemIndex + 1;

    let data = `
        <div class="col-sm-12 mb-3 position-relative border p-3 rounded download-sliders-items" data-item-index="${itemIndex}">
            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 remove_image"
                onclick="if (confirm('Are You Sure ?')){$(this).closest('.download-sliders-items').remove();}">
                <i class="fa fa-trash"></i>
            </button>

            <div class="row mb-3 form-group">
                <div class="col-sm-12">
                    <label>Sub Title</label>
                    <input type="text" name="sections[download][sliders][${sliderIndex}][items][${itemIndex}][sub_title]" class="form-control" placeholder="Enter Sub Title">
                </div>
            </div>

            <div class="row form-group mb-3">
                <div class="col-sm-12">
                    <label class="d-block">Type</label>
                    <select class="form-control toggle-type"
                        name="sections[download][sliders][${sliderIndex}][items][${itemIndex}][type]"
                        data-index="${sliderIndex}" data-counter="${itemIndex}">
                        <option value="link">Link</option>
                        <option value="pdf">PDF Upload</option>
                    </select>
                </div>
            </div>

            <div class="row form-group mb-3 link-input" id="link-input-${sliderIndex}-${itemIndex}">
                <div class="col-sm-12">
                    <label class="d-block">Link</label>
                    <input type="text" name="sections[download][sliders][${sliderIndex}][items][${itemIndex}][link]"
                        class="form-control" placeholder="Enter Link">
                </div>
            </div>

            <div class="row form-group mb-3 d-none pdf-input" id="pdf-input-${sliderIndex}-${itemIndex}">
                <div class="col-sm-12">
                    <label class="d-block">PDF Upload</label>
                    <input type="file" name="sections[download][sliders][${sliderIndex}][items][${itemIndex}][pdf]"
                        class="form-control" accept="application/pdf">
                </div>
            </div
    `;

    pdfModule.append(data);
}







// $(document).on('change', '#page_template_selector', function(e) {
//     axios.get(`/pages/template-data/${e.target.value}`)
//         .then(function(response) {
//             $('#templateContainer').empty();
//             $('#templateContainer').html(response.data);
//         })
//         .catch(function(error) {
//             console.log('error:', error);
//         });
// });
function getInTouch() {
    let recentCounter = $(".get_in_touch_module").length;

    let data = `
    <div class="get_in_touch_module">
        <div class="row mb-3 form-group">
            <div class="col-sm-8">
                <label class="d-block">Icon</label>
                <input name="sections[get_in_touch][items][${recentCounter}][img]" class="" type="file">
            </div>
        </div>

        <div class="col-sm-4">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeGetInTouch(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>
        <hr>
    </div>`;

    $("#get_in_touch_module_group").append(data);
}

function removeGetInTouch(element) {
    if (confirm("Are You Sure ?")) {
        $(element).closest(".get_in_touch_module").remove();
    }
}

function trustedBy() {
    let recentCounter = $(".trusted_by_module").length;
    let data = `
    <div class="trusted_by_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeTrustedBy(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- Image Upload -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Image</label>
                <input name="sections[trusted_by][items][${recentCounter}][img]" class="" type="file">
            </div>
        </div>
    </div>`;

    $("#trusted_by_module_group").append(data);
}
function removeTrustedBy(element) {
    if (confirm("Are You Sure ?")) {
        $(element).closest(".trusted_by_module").remove();
    }
}
function addClientItem() {
    let recentCounter = $(".client_module").length;
    let data = `
    <div class="client_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeClientBy(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- Image Upload -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Image</label>
                <input name="sections[client][items][${recentCounter}][img]" class="" type="file">
            </div>
        </div>
    </div>`;

    $("#client_module_group").append(data);
}
function removeClientBy(element) {
    if (confirm("Are You Sure ?")) {
        $(element).closest(".client_by_module").remove();
    }
}

function financialOverview() {
    let recentCounter = $(".financial_overview_module").length;
    let data = `
    <div class="financial_overview_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeFinancialOverview(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- User Image Field -->
        <div class="row mb-3 form-group">
            <div class="col-sm-8">
                <label class="d-block">User Image</label>
                <input name="sections[financial_overview][items][${recentCounter}][img]" class="" type="file">
            </div>
        </div>
    </div>`;

    $("#financial_overview_module_group").append(data);
}

function removeFinancialOverview(element) {
    if (confirm("Are You Sure ?")) {
        $(element).closest(".financial_overview_module").remove();
    }
}

function getStarted() {
    let recentCounter = $(".get_started_module").length;

    let data = `
    <div class="get_started_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeGetStarted(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- Icon Upload -->
        <div class="row mb-3 form-group">
            <div class="col-sm-8">
                <label class="d-block">Icon</label>
                <input name="sections[get_started][items][${recentCounter}][img]" class="" type="file">
            </div>
        </div>

        <!-- Background Color with Default Checkbox -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="w-100">Background Color
                    <span class="float-end">
                        <input type="checkbox" class="use-default-bg" data-target="bg_color_${recentCounter}"
                            name="sections[get_started][items][${recentCounter}][bg_color_default]" checked> Default
                    </span>
                </label>
                <input name="sections[get_started][items][${recentCounter}][bg_color]"
                    id="bg_color_${recentCounter}" class="form-control" type="color" value="">
            </div>
        </div>

        <!-- Name -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Name</label>
                <input type="text" name="sections[get_started][items][${recentCounter}][name]" class="form-control" placeholder="Enter Name">
            </div>
        </div>

        <!-- Description -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Description</label>
                <textarea name="sections[get_started][items][${recentCounter}][description]" class="form-control" rows="4" placeholder="Enter Description"></textarea>
            </div>
        </div>
    </div>`;

    $("#get_started_module_group").append(data);
}

function removeGetStarted(element) {
    if (confirm("Are You Sure ?")) {
        $(element).closest(".get_started_module").remove();
    }
}

function gatherFeature() {
    let recentCounter = $(".gather_features_module").length;
    let data = `
    <div class="gather_features_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeGatherFeature(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- Icon Upload -->
        <div class="row mb-3 form-group">
            <div class="col-sm-8">
                <label class="d-block">Icon</label>
                <input name="sections[gather_features][items][${recentCounter}][img]" class="" type="file">
            </div>
        </div>

        <!-- Name -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Name</label>
                <input type="text" name="sections[gather_features][items][${recentCounter}][name]" class="form-control" placeholder="Enter Name">
            </div>
        </div>

        <!-- Description -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Description</label>
                <textarea name="sections[gather_features][items][${recentCounter}][description]" class="form-control" rows="4" placeholder="Enter Description"></textarea>
            </div>
        </div>
    </div>`;

    $("#gather_features_module_group").append(data);
}

// Function to remove a feature module
function removeGatherFeature(element) {
    if (confirm("Are You Sure ?")) {
        $(element).closest(".gather_features_module").remove();
    }
}

function gatherData() {
    console.log("gather data you");
    let recentCounter = $(".gather_data_module").length;
    let data = `
    <div class="gather_data_module border rounded p-3 mb-3">
        <!-- Delete Button Top Right -->
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeGatherData(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <!-- Data -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Data</label>
                <input type="text" name="sections[gather_data][items][${recentCounter}][data]" class="form-control" placeholder="Enter Data">
            </div>
        </div>

        <!-- Name -->
        <div class="row mb-3 form-group">
            <div class="col-sm-12">
                <label class="d-block">Name</label>
                <input type="text" name="sections[gather_data][items][${recentCounter}][name]" class="form-control" placeholder="Enter Name">
            </div>
        </div>
    </div>`;

    $("#gather_data_module_group").append(data);
}

function removeGatherData(element) {
    if (confirm("Are You Sure ?")) {
        $(element).closest(".gather_data_module").remove();
    }
}
