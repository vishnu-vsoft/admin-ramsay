@extends('layouts.app')

@section('page-title', __('Valuations'))
@section('page-heading', __('Create New Valuation'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('roles.index') }}">  {{ __('Properties') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Create') }}
    </li>
@stop

<style>
    #gallery {
        padding-top: 0px;
    }
    @media screen and (min-width: 991px) {
        #gallery {
            padding: 0px 30px 0 30px;
        }
    }
    .table-striped td{
        font-size: 13px;
    }
    .img-wrapper {
        position: relative;
        margin-top: 15px;
    }
    .img-wrapper img {
        width: 100%;
    }

    .img-overlay {
        background: rgba(0, 0, 0, 0.7);
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        display: -webkit-box;
        display: flex;
        -webkit-box-pack: center;
        justify-content: center;
        -webkit-box-align: center;
        align-items: center;
        opacity: 0;
        cursor: pointer;
    }
    .img-overlay i {
        color: #fff;
        font-size: 3em;
    }

    #overlay {
        background: rgba(0, 0, 0, 0.7);
        width: 100%;
        height: 100%;
        position: fixed;
        top: 0;
        left: 0;
        display: -webkit-box;
        display: flex;
        -webkit-box-pack: center;
        justify-content: center;
        -webkit-box-align: center;
        align-items: center;
        z-index: 999;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }
    #overlay img {
        margin: 0;
        width: 80%;
        height: auto;
        -o-object-fit: contain;
        object-fit: contain;
        padding: 5%;
    }
    @media screen and (min-width: 768px) {
        #overlay img {
            width: 60%;
        }
    }
    @media screen and (min-width: 1200px) {
        #overlay img {
            width: 50%;
        }
    }

    #nextButton {
        color: #fff;
        font-size: 2em;
        -webkit-transition: opacity 0.8s;
        transition: opacity 0.8s;
        cursor: pointer;
    }
    #nextButton:hover {
        opacity: 0.7;
        cursor: pointer;
    }
    @media screen and (min-width: 768px) {
        #nextButton {
            font-size: 3em;
        }
    }

    #prevButton {
        color: #fff;
        font-size: 2em;
        -webkit-transition: opacity 0.8s;
        transition: opacity 0.8s;
        cursor: pointer;
    }
    #prevButton:hover {
        opacity: 0.7;
        cursor: pointer;
    }
    @media screen and (min-width: 768px) {
        #prevButton {
            font-size: 3em;
        }
    }

    #exitButton {
        color: #fff;
        font-size: 2em;
        -webkit-transition: opacity 0.8s;
        transition: opacity 0.8s;
        position: absolute;
        top: 15px;
        right: 15px;
    }
    #exitButton:hover {
        opacity: 0.7;
    }
    #map {
        height: 250px;
    }

    html {
        scroll-behavior: smooth;
    }
    #comparables th{
        font-size:13px;
    }  .panel-default>.panel-heading {
           color: #333;
           background-color: #f5f5f5;
           border-color: #ddd;
       }
    .panel-heading {
        padding: 10px 15px;
        border-bottom: 1px solid transparent;
        border-top-left-radius: 3px;
        border-top-right-radius: 3px;
    }
    ul.itemColumns4 {
        list-style: none;
        padding: 0;
        margin: 0;
    }#sortable-pictures li {
         margin: 3px 3px 3px 0;
         padding: 1px;
         float: left;
         width: 150px;
         height: 80px;
         border: none;
         background: #FFFFFF;
     }.realestate ul.itemColumns4 li {
          display: inline-table;
          width: 24%;
      }.ui-state-default, .ui-widget-content .ui-state-default {
           border: 1px solid #ffffff;
           background: #f3f3f3;
           font-weight: normal;
           color: #555555;
           outline: none;
       }i.simple-icon-close {
            position: relative;
            margin:2px 4px;
            z-index: 1;
            color: #000;
            font-weight:900;
            display: inline-block;
        }img.bordered {
             padding: 2px;
             border: 1px solid #B4BCCA;
         }.ui-state-default a, .ui-state-default a:link, .ui-state-default a:visited {
              color: #555555;
              text-decoration: none;
              outline: none;
          }
    .picture-delete {
        position: absolute;
        margin: 5px 0 0 0px;
        width: 18px;
        height: 18px;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@section('content')
    <div class="row">
        <div class="col-md-6">
            <h1>Valuations</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('valuations') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>
    @include('partials.messages')
    <div class="card mb-4" id="valuations-attachments">
        {!! Form::open([ 'route'=>'save.valuations.attachments','method' => 'POST','class'=>'property-form','id'=>'form3','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row">
                <div class="form-group col-md-12">
                    <label>ADDITIONAL SALES
                    </label>
                    <hr>
                    <textarea name="additional_sales" id="editor1">{{@$valuation->additional_sales}}</textarea>
                </div>
                <div class="clearfix"></div>
                <div class="form-group col-md-12">
                    <label>EXTRA ORDINARY ITEMS ADDENDUM
                    </label>
                    <hr>

                    <textarea name="extra_ordinary_items_addendum" id="editor2" rows="5">{{@$valuation->extra_ordinary_items_addendum}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>NARRATIVE ADDENDUM

                    </label>
                    <hr>
                    <input type="hidden" value="{{$valuation->id}}" name="valuation_id">
                    <textarea name="narrative_addendum" id="editor3" rows="5">{{@$valuation->narrative_addendum}}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button>
        </div>

        {!! Form::close() !!}
    </div>
    <div class="card mb-4" id="valuation-plot-plan">
        {!! Form::open([ 'route'=> 'save-valuations-plotPlan','method' => 'POST','class'=>'property-form','id'=>'form1','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Plot Plan</b>
                        &nbsp
                    </h5>
                    <hr>
                </div>
                @if($valuation->plot_plan_image!='')
                <img src="{{$valuation->plot_plan_image}}" width="350" class="img-responsive">
                @endif
                <br>
                <div class="form-group col-md-3">
                    <div class="input-group mb-3">
                            <input type="file" name="file" class="form-control">
                            <input type="hidden" value="{{$valuation->id}}" name="valuation_id">
                        </div>
                    </div>
              </div>
            <button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button>
        </div>
        {!! Form::close() !!}
    </div>
    <div class="card mb-4" id="valuation-sketch-map">
        {!! Form::open([ 'route'=> 'save-valuations-sketch-map','method' => 'POST','class'=>'property-form','id'=>'form1','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Sketch Map</b>
                        &nbsp
                    </h5>
                    <hr>
                </div>
                @if($valuation->sketch_map!='')
                    <img src="{{$valuation->sketch_map}}" width="350" class="img-responsive">
                @endif
                <br>
                <div class="form-group col-md-3">
                    <div class="input-group mb-3">
                        <input type="file" name="sketch" class="form-control">
                        <input type="hidden" value="{{$valuation->id}}" name="valuation_id">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button>
        </div>
        {!! Form::close() !!}
    </div>
    <div class="card mb-4" id="valuation-media">
        {!! Form::open([ 'route'=>'save-valuations-images','method' => 'POST','class'=>'property-form','id'=>'form3','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Images</b></h5>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <hr>
                    <ul id="sortable-pictures" class="itemColumns4 ui-sortable">
                        @if($valuation->images !='')
                            @foreach(json_decode($valuation->images) as $image)
                                <li class="ui-state-default nowrap" data-id="{{$image->image}}">
                                    {{--<input type="checkbox" name="visible_to_outputs[2132]" value="1" checked="" tabindex="206">--}}
                                    <a href="javascript:;" data-id="{{$image->image}}" class="picture-delete">
                                        <i class="simple-icon-close"></i>
                                    </a>
                                    <a href="{{$image->image}}" class="big-image-link" target="_blank">
                                        <img src="{{$image->image}}" class="bordered lazy-img" data-id="{{$image->image}}" alt="" width="100%" height="100" style="display: inline;">
                                    </a>
                                    <select class="form-control" name="type[]" required style="margin-bottom: 50px">
                                        <option value="">-----</option>
                                        @foreach($features_subgrp as $feature)
                                            @if($feature->option_name=='Valuations Image Type' && $feature->type=='selectbox' && $feature->multiselect_integer==0)
                                                <option value="{{$feature->id}}" @if($image->title_id==$feature->id) selected @endif>{{$feature->name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="existing_pictures[]" value="{{$image->image}}" tabindex="207">
                                    <input type="hidden" name="existing_pictures_wo_watermark[2132]" value="" tabindex="208">
                                </li>
                            @endforeach
                        @endif
                    </ul>
                    <input type="hidden" value="{{$valuation->id}}" name="valuation_id" id="valuation_id">
                    <div class="clearfix"></div>
                    <div class="form-row" style="margin-top: 100px">
                        <div class="form-group col-md-12">
                            <input type="file" name="multiple_files[]" multiple   accept=".pdf,.png,.jpeg" ><br><br>
                            <span style="font-size: 12px;color:red">Allowed extensions(*.pdf *.png *.jpeg)</span>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button>
            </div>
        {!! Form::close() !!}
        <hr>
        {{--<section id="gallery">--}}
            {{--<div id="image-gallery">--}}
                {{--<div class="row">--}}
                    {{--@if($valuation->images!='')--}}
                        {{--@foreach(json_decode($valuation->images) as $image)--}}
                            {{--<div class="col-lg-2 col-md-6 col-sm-6 col-xs-12 image">--}}
                                {{--<div class="img-wrapper card">--}}
                                    {{--<a href="{{$image->image}}"><img src="{{$image->image}}" class="img-responsive" width="100" height="100"></a>--}}
                                    {{--<div class="img-overlay">--}}
                                        {{--<i class="fa fa-plus-circle" aria-hidden="true"></i>--}}
                                    {{--</div>--}}
                                {{--</div>--}}
                            {{--</div>--}}

                        {{--@endforeach--}}
                    {{--@endif--}}
                {{--</div><!-- End row -->--}}
            {{--</div><!-- End image gallery -->--}}
        {{--</section>--}}
        </div>
    <div class="card-body" >
        <div class="row">
            <div class="col-md-12">
                <h5 class="mb-4"><b>Files</b></h5>
                <hr>
                <label style="cursor: pointer" id="add-file">+ Add File <i class="fas iconsminds-folder-add--" style="font-size: 15px;color:blue"></i></label>
                <br>
                {!! Form::open([ 'route'=> 'save-valuations-files','method' => 'POST','class'=>'property-form','id'=>'form1','enctype'=>'multipart/form-data']) !!}
                <div class="form-row">
                    <div class="form-group col-md-4 dropzone1" id="dropzone1">
                        <input type="file" class="form-control" name="valuation_file">
                        <input type="hidden" class="form-control" name="valuation_id" value="{{$valuation->id}}">
                    </div>
                    <div class="form-group col-md-2 dropzone1">
                        <button type="submit" class="btn btn-square btn-warning save">Upload</button>
                    </div>
                    {!! Form::close() !!}
                    <table class="table table-borderless table-striped">
                        <thead>
                        <tr>
                            <th></th>
                            <th class="max-width-700"></th>
                            <th class="min-width-150"></th>
                            <th class="min-width-100"></th>
                            <th class="min-width-80"></th>
                            <th class="min-width-80"></th>
                            <th class="text-center min-width-150"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(isset($property_files))
                            @foreach($property_files as $files)
                                <tr>
                                    <td><label><i class="fas simple-icon-doc"></i>
                                            <a href="{{$files->file_name}}" target="_blank">{{$files->file_name}}</a></label></td>
                                    <td><label>{{$files->doc_name}}</label></td>
                                    <td><label>{{$files->created_at}}</label></td>
                                    <td> <a href="/valuations/files/{{$files->id}}/delete" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="You are about to delete a file. Are you sure?"  data-confirm-delete="Yes!"><i class="fas simple-icon-trash"></i></a></td>
                                </tr>
                            @endforeach
                        @endif

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <a href="/valuations/{{$valuation->id}}/modify/comparable" type="submit" class="btn btn-primary mt-5">
        {{ __( 'Previous') }}
    </a>
    <a href="/valuations/{{$valuation->id}}/modify/pdf/introduction" type="submit" class="btn btn-success mt-5">
        {{ __( 'Save & Next') }}
    </a>
    {!! Form::close() !!}

    <script id="room_medias_template" type="text/template">
        <div class="row valuation_size_row">
                <div class="col-md-3">
                    <div class="form-group">
                        <select class="form-control" name="type[]" required>
                            <option value="">-----</option>
                            @foreach($features_subgrp as $feature)
                                @if($feature->option_name=='Valuations Image Type' && $feature->type=='selectbox' && $feature->multiselect_integer==0)
                                    <option value="{{$feature->id}}">{{$feature->name}}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <input type="file" class="form-control" name="file[]">
                        <input type="hidden" class="form-control" name="old_file[]" >
                        <input type="hidden" value="{{$valuation->id}}" name="valuation_id">
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="mt-2">
                        <a class="remove-media"><i class="fas simple-icon-trash" style="color:red;"></i></a>
                    </div>
                </div>
            </div>
    </script>
@stop

@section('scripts')
    <script>
        $(".picture-delete").click(function(e) {
            e.preventDefault();
            // alert('hi');
            if(confirm("Are you sure you want to delete this Image?")){
                var valuation_id = $('#valuation_id').val();
                //alert(valuation_id)
                var name= $(this).attr("data-id");
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/valuations/image/delete",
                    type: "GET",
                    data: {img: name, id: valuation_id},
                    dataType: 'html',
                    success: function(data) {
                        console.log('hi')
                        toastr.success('Success', 'You have successfully Deleted this Image');
                        $('.ui-state-default').filter('[data-id="'+name+'"]').remove();

                    }
                });

            }
            else{
                return false;
            }

        });
        $( document ).ready(function() {
            $(".dropzone1").hide();
            $("#add-file").click(function () {
                $(".dropzone1").show();

            });
        });
        totalMediaRows =-1;

        $("body").on("click",".add-more",function(){
            totalMediaRows+=1;
            var template = $('#room_medias_template').html();
            template = template.replace(/{COUNTER}/g,totalMediaRows)
            $('.after-add-more').append(template);

        });
        $("body").on("click",".remove-media",function(){
            $(this).closest(".row").remove();
        });


        // Gallery image hover
        $( ".img-wrapper" ).hover(
            function() {
                $(this).find(".img-overlay").animate({opacity: 1}, 600);
            }, function() {
                $(this).find(".img-overlay").animate({opacity: 0}, 600);
            }
        );

        // Lightbox
        var $overlay = $('<div id="overlay"></div>');
        var $image = $("<img>");
        var $prevButton = $('<div id="prevButton"><i class="fas simple-icon-arrow-left"></i></div>');
        var $nextButton = $('<div id="nextButton"><i class="fas simple-icon-arrow-right"></i></div>');
        var $exitButton = $('<div id="exitButton"><i class="fas simple-icon-close"></i></div>');

        // Add overlay
        $overlay.append($image).prepend($prevButton).append($nextButton).append($exitButton);
        $("#gallery").append($overlay);

        // Hide overlay on default
        $overlay.hide();

        // When an image is clicked
        $(".img-overlay").click(function(event) {
            // Prevents default behavior
            event.preventDefault();
            // Adds href attribute to variable
            var imageLocation = $(this).prev().attr("href");
            // Add the image src to $image
            $image.attr("src", imageLocation);
            // Fade in the overlay
            $overlay.fadeIn("slow");
        });

        // When the overlay is clicked
        $overlay.click(function() {
            // Fade out the overlay
            $(this).fadeOut("slow");
        });

        // When next button is clicked
        $nextButton.click(function(event) {
            // Hide the current image
            $("#overlay img").hide();
            // Overlay image location
            var $currentImgSrc = $("#overlay img").attr("src");
            // Image with matching location of the overlay image
            var $currentImg = $('#image-gallery img[src="' + $currentImgSrc + '"]');
            // Finds the next image
            var $nextImg = $($currentImg.closest(".image").next().find("img"));
            // All of the images in the gallery
            var $images = $("#image-gallery img");
            // If there is a next image
            if ($nextImg.length > 0) {
                // Fade in the next image
                $("#overlay img").attr("src", $nextImg.attr("src")).fadeIn(800);
            } else {
                // Otherwise fade in the first image
                $("#overlay img").attr("src", $($images[0]).attr("src")).fadeIn(800);
            }
            // Prevents overlay from being hidden
            event.stopPropagation();
        });

        // When previous button is clicked
        $prevButton.click(function(event) {
            // Hide the current image
            $("#overlay img").hide();
            // Overlay image location
            var $currentImgSrc = $("#overlay img").attr("src");
            // Image with matching location of the overlay image
            var $currentImg = $('#image-gallery img[src="' + $currentImgSrc + '"]');
            // Finds the next image
            var $nextImg = $($currentImg.closest(".image").prev().find("img"));
            // Fade in the next image
            $("#overlay img").attr("src", $nextImg.attr("src")).fadeIn(800);
            // Prevents overlay from being hidden
            event.stopPropagation();
        });

        // When the exit button is clicked
        $exitButton.click(function() {
            // Fade out the overlay
            $("#overlay").fadeOut("slow");
        });

        $(document).mouseup(function(e) {
            var $target = $(e.target);
            // get any forms with changes that are not the current form or do not contain the clicked element
            var $otherFormsWithChanges = $('.pending').filter(function() {
                var $this=$(this);
                return $this.hasClass('pending') && (!$this.is($target) || $this.has($target).length !=0);
            });
            // if another form has a change, thow up a message
            // allow the user to go back to the form or ignore the changes
            if ($otherFormsWithChanges.length > 0 && $otherFormsWithChanges.has($target).length===0 ) {
                var c = confirm("You have unsaved changes.\n\n Click cancel to go back to the unsaved form or OK to ignore");
                c ? $otherFormsWithChanges.removeClass('pending') : $otherFormsWithChanges.find('input, select, textarea').focus();
            }
        });
        $('.property-form').on('keyup change', 'input, select, textarea', function() {
            $(this).closest('.property-form').addClass('pending');
        });

        $('.save').click(function() {
            // save data...
            $(this).closest('.property-form').removeClass('pending');
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>
        $('#editor1').summernote({height: 250});
        $('#editor2').summernote({height: 250});
        $('#editor3').summernote({height: 250});
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>
@stop
