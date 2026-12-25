{{-- Jquery sortable --}}
<script type="text/javascript" src="{{ asset('assets/admin/js/jquery-sortable.js') }}"></script>

<!--tinymce js-->
<script src="{{ URL::asset('backend/assets/libs/tinymce/tinymce.min.js') }}"></script>

<script>
    {{-- Load template --}}
    $('#template').on('change', function() {
        $('#create_page').show();
        $('#module_wrapper').empty();
        // console.log('hi');

        $.ajax({
            url: "/admin/page-template/" + this.value,
            cache: false,
            success: function(res) {
                //console.log(res);
                $("#module_wrapper").append(res);
            }
        });
    });

    {{-- Load page module --}}

    function loadPageModule(page) {
        $.ajax({
            url: "/api/page-module/" + page,
            cache: false,
            success: function(res) {
                $("#module_wrapper").append(res);
                $('#create_page').show();
            }
        });
    }

  //  Sort module
    var group = $("ol.sort_module").sortable({
        delay: 500
    });

    // Upload feature image
    $('#OpenImgUpload').click(function() {
        $('#imgupload').trigger('click');
    });

    // Preview
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#feature_image_preview').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]); // convert to base64 string
        }
    }

    $("#imgupload").change(function() {
        readURL(this);
    });
</script>
